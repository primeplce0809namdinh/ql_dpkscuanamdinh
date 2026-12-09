<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\RefundRequest;
use App\Models\Reservation;
use App\Models\RoomType;
use App\Models\User;
use App\Services\VietQrPaymentService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CustomerBookingController extends Controller
{
    /**
     * Display a listing of bookings made by the current user.
     */
    public function index(): View
    {
        $user = auth()->user();
        $hasReservationUserId = Schema::hasColumn('reservations', 'user_id');

        $eagerLoads = ['guest', 'reservationRooms.room.roomType', 'invoices.payments'];
        if (Schema::hasTable('refund_requests')) {
            $eagerLoads[] = 'refundRequests';
        }

        $reservations = Reservation::query()
            ->where(function (Builder $query) use ($user, $hasReservationUserId): void {
                $this->applyReservationOwnerFilter($query, $user, $hasReservationUserId);
            })
            ->with($eagerLoads)
            ->latest()
            ->paginate(10);

        $notifications = collect();
        try {
            if (Schema::hasTable('notifications')) {
                $notifications = Notification::query()
                    ->where(function (Builder $query) use ($user, $hasReservationUserId): void {
                        $query->where('user_id', $user->id)
                            ->orWhere(function (Builder $unlinkedQuery) use ($user, $hasReservationUserId): void {
                                $unlinkedQuery->whereNull('user_id')
                                    ->whereHas('reservation', function (Builder $resQuery) use ($user, $hasReservationUserId): void {
                                        $this->applyReservationOwnerFilter($resQuery, $user, $hasReservationUserId);
                                    });
                            });
                    })
                    ->latest()
                    ->take(5)
                    ->get();
            }
        } catch (\Throwable $e) {
            // Bỏ qua nếu bảng notifications chưa sẵn sàng
        }

        return view('customer.bookings', compact('reservations', 'notifications'));
    }

    /**
     * Allow customer to cancel their pending booking.
     */
    public function cancel(Request $request, int $id): RedirectResponse
    {
        $user = auth()->user();
        $hasReservationUserId = Schema::hasColumn('reservations', 'user_id');

        $reservation = Reservation::where('id', $id)
            ->where(function (Builder $query) use ($user, $hasReservationUserId): void {
                $this->applyReservationOwnerFilter($query, $user, $hasReservationUserId);
            })
            ->firstOrFail();

        if ($reservation->status !== 'Pending') {
            return back()->with('error', 'Chỉ có thể hủy đơn đặt phòng đang ở trạng thái Chờ xử lý!');
        }

        $reservation->update([
            'status' => 'Canceled',
            'cancellation_reason' => $request->input('reason', 'Khách hàng tự hủy trên website'),
        ]);

        return back()->with('success', 'Bạn đã hủy đơn đặt phòng #'.$reservation->id.' thành công!');
    }

    /**
     * Ghi nhận thông báo kiểm tra / đối soát thanh toán chuyển khoản từ khách hàng.
     */
    public function confirmPaymentNotification(Request $request, VietQrPaymentService $paymentService): JsonResponse
    {
        $resId = (int) $request->input('reservation_id', 0);
        $user = auth()->user();
        $isPaid = false;

        if ($resId > 0) {
            $reservation = Reservation::with(['invoices.payments', 'guest'])->find($resId);
            if ($reservation && $user && ($user->isAdmin() || (int) $reservation->user_id === (int) $user->id || ($reservation->guest && strcasecmp((string) $reservation->guest->email, (string) $user->email) === 0))) {
                if (! $paymentService->isReservationPaid($reservation)) {
                    $paymentService->verifyWithSepayApiIfConfigured($reservation);
                    $reservation->refresh()->load('invoices.payments');
                }
                $isPaid = $paymentService->isReservationPaid($reservation);
            }
        }

        if ($isPaid) {
            return response()->json([
                'ok' => true,
                'paid' => true,
                'message' => '🎉 Giao dịch chuyển khoản của bạn (Mã đơn: #'.$resId.') đã được ngân hàng xác nhận thành công!',
            ]);
        }

        if (Schema::hasTable('notifications')) {
            $msg = '⏳ Khách hàng báo đã chuyển khoản cho đơn'.($resId > 0 ? ' #'.$resId : '').'. Hệ thống đang chờ ngân hàng / SePay hoặc lễ tân đối soát.';

            Notification::create([
                'user_id' => $user?->id,
                'reservation_id' => $resId > 0 ? $resId : null,
                'type' => 'info',
                'title' => 'ĐANG CHỜ ĐỐI SOÁT CHUYỂN KHOẢN',
                'message' => $msg,
                'action_url' => route('my.bookings'),
                'is_read' => false,
            ]);
        }

        return response()->json([
            'ok' => true,
            'paid' => false,
            'message' => '⏳ Đã gửi yêu cầu đối soát! Nếu bạn vừa chuyển đúng mã nội dung, hệ thống sẽ tự xác nhận ngay khi tiền vào TPBank.',
        ]);
    }

    /**
     * Display payment transactions and invoices belonging to the authenticated customer.
     */
    public function transactions(): View
    {
        $user = auth()->user();
        $hasReservationUserId = Schema::hasColumn('reservations', 'user_id');
        $loyalty = $user->getLoyaltyStats();

        $invoices = Invoice::query()
            ->whereHas('reservation', function (Builder $query) use ($user, $hasReservationUserId): void {
                $this->applyReservationOwnerFilter($query, $user, $hasReservationUserId);
            })
            ->with(['reservation.reservationRooms.room.roomType', 'payments'])
            ->latest()
            ->paginate(10, ['*'], 'invoices_page');

        $payments = Payment::query()
            ->whereHas('invoice.reservation', function (Builder $query) use ($user, $hasReservationUserId): void {
                $this->applyReservationOwnerFilter($query, $user, $hasReservationUserId);
            })
            ->with(['invoice.reservation.reservationRooms.room.roomType'])
            ->latest()
            ->paginate(10, ['*'], 'payments_page');

        $totalPaid = (float) Payment::query()
            ->whereHas('invoice.reservation', function (Builder $query) use ($user, $hasReservationUserId): void {
                $this->applyReservationOwnerFilter($query, $user, $hasReservationUserId);
            })
            ->sum('amount');

        $totalInvoiced = (float) Invoice::query()
            ->whereHas('reservation', function (Builder $query) use ($user, $hasReservationUserId): void {
                $this->applyReservationOwnerFilter($query, $user, $hasReservationUserId);
            })
            ->sum('gross_total');

        $summary = [
            'total_paid' => $totalPaid,
            'total_invoiced' => $totalInvoiced,
            'payment_count' => $payments->total(),
            'invoice_count' => $invoices->total(),
        ];

        return view('customer.transactions', compact('invoices', 'payments', 'summary', 'loyalty'));
    }

    /**
     * Display refund requests and cancellation options for the authenticated customer.
     */
    public function refunds(): View
    {
        RefundRequest::ensureTable();
        $user = auth()->user();
        $hasReservationUserId = Schema::hasColumn('reservations', 'user_id');
        $loyalty = $user->getLoyaltyStats();

        $refundRequests = RefundRequest::query()
            ->where(function (Builder $query) use ($user, $hasReservationUserId): void {
                $query->where('user_id', $user->id)
                    ->orWhereHas('reservation', function (Builder $resQuery) use ($user, $hasReservationUserId): void {
                        $this->applyReservationOwnerFilter($resQuery, $user, $hasReservationUserId);
                    });
            })
            ->with(['reservation.reservationRooms.room.roomType', 'invoice'])
            ->latest()
            ->paginate(10);

        $eligibleReservations = Reservation::query()
            ->where(function (Builder $query) use ($user, $hasReservationUserId): void {
                $this->applyReservationOwnerFilter($query, $user, $hasReservationUserId);
            })
            ->whereIn('status', ['Pending', 'Confirmed', 'Canceled'])
            ->whereDoesntHave('refundRequests', function (Builder $refundQuery): void {
                $refundQuery->whereIn('status', [
                    RefundRequest::STATUS_PENDING,
                    RefundRequest::STATUS_APPROVED,
                    RefundRequest::STATUS_COMPLETED,
                ]);
            })
            ->with(['reservationRooms.room.roomType', 'invoices.payments'])
            ->latest()
            ->get();

        $allUserRefunds = RefundRequest::query()
            ->where(function (Builder $query) use ($user, $hasReservationUserId): void {
                $query->where('user_id', $user->id)
                    ->orWhereHas('reservation', function (Builder $resQuery) use ($user, $hasReservationUserId): void {
                        $this->applyReservationOwnerFilter($resQuery, $user, $hasReservationUserId);
                    });
            })
            ->get(['status', 'approved_amount', 'requested_amount']);

        $summary = [
            'pending_count' => $allUserRefunds->where('status', RefundRequest::STATUS_PENDING)->count(),
            'completed_count' => $allUserRefunds->whereIn('status', [RefundRequest::STATUS_APPROVED, RefundRequest::STATUS_COMPLETED])->count(),
            'refunded_total' => (float) $allUserRefunds
                ->whereIn('status', [RefundRequest::STATUS_APPROVED, RefundRequest::STATUS_COMPLETED])
                ->sum(fn (RefundRequest $req): float => (float) ($req->approved_amount ?? $req->requested_amount)),
            'eligible_count' => $eligibleReservations->count(),
        ];

        return view('customer.refunds', compact('user', 'refundRequests', 'eligibleReservations', 'summary', 'loyalty'));
    }

    /**
     * Store a new customer refund & cancellation request.
     */
    public function storeRefund(Request $request): RedirectResponse
    {
        RefundRequest::ensureTable();
        $user = auth()->user();
        $hasReservationUserId = Schema::hasColumn('reservations', 'user_id');

        $validated = $request->validate([
            'reservation_id' => ['required', 'integer'],
            'refund_method' => ['required', Rule::in(['bank', 'card'])],
            'bank_name' => ['required', 'string', 'max:120'],
            'bank_account_number' => ['required', 'string', 'max:50'],
            'bank_account_holder' => ['required', 'string', 'max:120'],
            'reason' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'reservation_id.required' => 'Vui lòng chọn đơn đặt phòng cần hoàn tiền / hủy phòng.',
            'bank_name.required' => 'Vui lòng nhập tên ngân hàng hoặc loại thẻ nhận hoàn tiền.',
            'bank_account_number.required' => 'Vui lòng nhập số tài khoản hoặc số thẻ nhận tiền.',
            'bank_account_holder.required' => 'Vui lòng nhập tên chủ tài khoản.',
            'reason.required' => 'Vui lòng nhập lý do hủy phòng / hoàn tiền.',
            'reason.min' => 'Lý do hoàn tiền cần tối thiểu 5 ký tự.',
        ]);

        $reservation = Reservation::query()
            ->where('id', (int) $validated['reservation_id'])
            ->where(function (Builder $query) use ($user, $hasReservationUserId): void {
                $this->applyReservationOwnerFilter($query, $user, $hasReservationUserId);
            })
            ->with(['invoices.payments'])
            ->firstOrFail();

        if (! in_array($reservation->status, ['Pending', 'Confirmed', 'Canceled'], true)) {
            return back()->with('error', 'Đơn đặt phòng này đang lưu trú hoặc đã hoàn tất nên không thể tạo yêu cầu hoàn tiền tự động.');
        }

        $alreadyActive = RefundRequest::query()
            ->where('reservation_id', $reservation->id)
            ->whereIn('status', [
                RefundRequest::STATUS_PENDING,
                RefundRequest::STATUS_APPROVED,
                RefundRequest::STATUS_COMPLETED,
            ])
            ->exists();

        if ($alreadyActive) {
            return back()->with('error', 'Đơn #'.$reservation->id.' đã có yêu cầu hoàn tiền đang được xử lý.');
        }

        $invoice = $reservation->invoices->first();
        $paidAmount = $invoice ? (float) $invoice->payments->sum('amount') : 0.0;
        $requestedAmount = $paidAmount > 0 ? $paidAmount : (float) ($reservation->deposit ?? 0);

        $refund = RefundRequest::create([
            'user_id' => $user->id,
            'reservation_id' => $reservation->id,
            'invoice_id' => $invoice?->id,
            'requested_amount' => $requestedAmount,
            'refund_method' => $validated['refund_method'],
            'bank_name' => trim($validated['bank_name']),
            'bank_account_number' => trim($validated['bank_account_number']),
            'bank_account_holder' => mb_strtoupper(trim($validated['bank_account_holder']), 'UTF-8'),
            'reason' => trim($validated['reason']),
            'status' => RefundRequest::STATUS_PENDING,
        ]);

        if ($reservation->status === 'Pending') {
            $reservation->update([
                'status' => 'Canceled',
                'cancellation_reason' => 'Khách gửi yêu cầu hoàn tiền #'.$refund->id.': '.trim($validated['reason']),
            ]);
        }

        try {
            if (Schema::hasTable('notifications')) {
                Notification::create([
                    'user_id' => $user->id,
                    'reservation_id' => $reservation->id,
                    'type' => 'success',
                    'title' => 'ĐÃ TIẾP NHẬN YÊU CẦU HOÀN TIỀN!',
                    'message' => 'Yêu cầu hoàn tiền #'.$refund->id.' cho đơn #'.$reservation->id.' ('.number_format($requestedAmount, 0, ',', '.').'đ) đã được gửi tới bộ phận lễ tân / quản trị để duyệt.',
                    'action_url' => route('my.refunds'),
                    'is_read' => false,
                ]);
            }
        } catch (\Throwable $e) {
            // Bỏ qua nếu bảng notifications chưa sẵn sàng
        }

        return redirect()->route('my.refunds')
            ->with('success', 'Đã gửi yêu cầu hoàn tiền #'.$refund->id.' cho đơn #'.$reservation->id.'. Lễ tân sẽ kiểm tra và phản hồi sớm nhất!');
    }

    /**
     * Display the customer's available promo codes and eligible hotel rooms.
     */
    public function vouchers(): View
    {
        $user = auth()->user();
        $loyalty = $user->getLoyaltyStats();
        $roomTypes = RoomType::query()->orderBy('id')->get();

        $catalog = [
            [
                'code' => 'SUMMER20',
                'title' => 'Giảm 20% Toàn Bộ Kỳ Nghỉ Hè',
                'badge' => '20% OFF',
                'condition' => 'Áp dụng cho đơn từ 3 đêm lưu trú trở lên',
                'perks' => 'Miễn phí cocktail chào mừng & buffet sáng hằng ngày',
                'gradient' => 'from-blue-700 to-indigo-800',
                'soft_bg' => 'bg-blue-50 border-blue-200',
                'tag_cls' => 'bg-blue-100 text-blue-900',
                'badge_cls' => 'text-blue-700 border-blue-200',
            ],
            [
                'code' => 'EARLYBIRD',
                'title' => 'Đặt Sớm Tiết Kiệm 15%',
                'badge' => '15% OFF',
                'condition' => 'Áp dụng cho mọi hạng phòng liên kết đặt sớm',
                'perks' => 'Ưu tiên nhận phòng sớm & đưa đón sân bay tùy hạng',
                'gradient' => 'from-emerald-600 to-teal-700',
                'soft_bg' => 'bg-emerald-50 border-emerald-200',
                'tag_cls' => 'bg-emerald-100 text-emerald-900',
                'badge_cls' => 'text-emerald-700 border-emerald-200',
            ],
            [
                'code' => 'SWEETLOVE',
                'title' => 'Giảm 10% + Gói Lãng Mạn Cặp Đôi',
                'badge' => '10% + QUÀ',
                'condition' => 'Áp dụng tại các resort & hạng phòng cặp đôi',
                'perks' => 'Tặng set trà chiều, setup hoa hồng & rượu vang chào mừng',
                'gradient' => 'from-rose-600 to-pink-700',
                'soft_bg' => 'bg-pink-50 border-pink-200',
                'tag_cls' => 'bg-pink-100 text-pink-900',
                'badge_cls' => 'text-pink-700 border-pink-200',
            ],
        ];

        $vouchers = array_map(function (array $item) use ($roomTypes): array {
            $item['rooms'] = $roomTypes
                ->filter(fn (RoomType $roomType): bool => ($roomType->voucher['code'] ?? '') === $item['code'])
                ->take(4)
                ->values();

            return $item;
        }, $catalog);

        return view('customer.vouchers', compact('vouchers', 'loyalty'));
    }

    /**
     * Scope a reservation query to records owned by the given user or matching their guest email.
     */
    private function applyReservationOwnerFilter(Builder $query, User $user, bool $hasReservationUserId): void
    {
        if ($hasReservationUserId) {
            $query->where('user_id', $user->id)
                ->orWhereHas('guest', function (Builder $guestQuery) use ($user): void {
                    $guestQuery->where('email', $user->email);
                });

            return;
        }

        $query->whereHas('guest', function (Builder $guestQuery) use ($user): void {
            $guestQuery->where('email', $user->email);
        });
    }
}
