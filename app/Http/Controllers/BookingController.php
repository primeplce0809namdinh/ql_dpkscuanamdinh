<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Invoice;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\ReservationRoom;
use App\Models\RoomType;
use App\Models\Service;
use App\Models\ServiceUsage;
use App\Services\PromoCodeService;
use App\Services\VietQrPaymentService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BookingController extends Controller
{
    /**
     * Normalize Vietnamese dd/mm/yyyy date inputs inside the request.
     */
    private function normalizeDateInputs(Request $request): void
    {
        if ($request->filled('start_date') && preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', trim((string) $request->start_date), $m)) {
            $request->merge(['start_date' => sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1])]);
        }
        if ($request->filled('end_date') && preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', trim((string) $request->end_date), $m)) {
            $request->merge(['end_date' => sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1])]);
        }
    }

    /**
     * Parse check-in/check-out datetimes, stay duration, and base room price.
     *
     * @return array{checkIn: Carbon, checkOut: Carbon, numberOfDays: int, roomPrice: float}
     */
    private function calculateStaySummary(
        RoomType $roomType,
        string $startDate,
        ?string $endDate,
        ?string $checkInTime,
        ?string $checkOutTime,
        string $rentType
    ): array {
        $inHour = 14;
        $inMinute = 0;
        if ($checkInTime && preg_match('/^(\d{1,2}):(\d{2})$/', trim($checkInTime), $mIn)) {
            $inHour = max(0, min(23, (int) $mIn[1]));
            $inMinute = max(0, min(59, (int) $mIn[2]));
        }

        $outHour = 12;
        $outMinute = 0;
        if ($checkOutTime && preg_match('/^(\d{1,2}):(\d{2})$/', trim($checkOutTime), $mOut)) {
            $outHour = max(0, min(23, (int) $mOut[1]));
            $outMinute = max(0, min(59, (int) $mOut[2]));
        }

        $checkIn = Carbon::parse($startDate)->setTime($inHour, $inMinute, 0);

        if ($endDate) {
            $parsedEnd = Carbon::parse($endDate)->setTime($outHour, $outMinute, 0);
            $checkOut = $parsedEnd->gt($checkIn)
                ? $parsedEnd
                : $checkIn->copy()->addDay()->setTime($outHour, $outMinute, 0);
        } elseif ($rentType === 'week') {
            $checkOut = $checkIn->copy()->addWeek()->setTime($outHour, $outMinute, 0);
        } elseif ($rentType === 'month') {
            $checkOut = $checkIn->copy()->addMonth()->setTime($outHour, $outMinute, 0);
        } else {
            $checkOut = $checkIn->copy()->addDay()->setTime($outHour, $outMinute, 0);
        }

        if ($checkOut->lte($checkIn)) {
            $checkOut = $checkIn->copy()->addDay()->setTime($outHour, $outMinute, 0);
        }

        $numberOfDays = max($checkIn->copy()->startOfDay()->diffInDays($checkOut->copy()->startOfDay()), 1);

        if ($rentType === 'week' && $roomType->price_per_week && $numberOfDays === 7) {
            $roomPrice = (float) $roomType->price_per_week;
        } elseif ($rentType === 'month' && $roomType->price_per_month && ($numberOfDays >= 28 && $numberOfDays <= 31)) {
            $roomPrice = (float) $roomType->price_per_month;
        } else {
            $roomPrice = (float) $roomType->price_per_day * $numberOfDays;
        }

        return [
            'checkIn' => $checkIn,
            'checkOut' => $checkOut,
            'numberOfDays' => $numberOfDays,
            'roomPrice' => $roomPrice,
        ];
    }

    /**
     * Validate a customer-entered promo code via AJAX and return the calculated discount.
     */
    public function validatePromoCode(Request $request, PromoCodeService $promoCodeService): JsonResponse
    {
        $this->normalizeDateInputs($request);

        $validated = $request->validate([
            'code' => 'nullable|string|max:255',
            'codes' => 'nullable|array',
            'codes.*' => 'string|max:50',
            'room_type_id' => 'required|integer|exists:room_types,id',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'check_in_time' => 'nullable|string|max:10',
            'check_out_time' => 'nullable|string|max:10',
            'rent_type' => 'nullable|in:day,week,month,custom',
        ]);

        $roomType = RoomType::findOrFail((int) $validated['room_type_id']);
        $startDate = $validated['start_date'] ?? Carbon::today()->format('Y-m-d');
        $endDate = $validated['end_date'] ?? null;
        $rentType = $validated['rent_type'] ?? 'day';

        $stay = $this->calculateStaySummary(
            $roomType,
            $startDate,
            $endDate,
            $validated['check_in_time'] ?? null,
            $validated['check_out_time'] ?? null,
            $rentType
        );

        $rawInput = ! empty($validated['codes']) ? $validated['codes'] : ($validated['code'] ?? '');
        $evaluation = $promoCodeService->evaluateMultiple(
            $rawInput,
            $stay['roomPrice'],
            $stay['numberOfDays']
        );

        return response()->json([
            'valid' => $evaluation['valid'],
            'code' => $evaluation['code'],
            'codes' => $evaluation['codes'],
            'items' => $evaluation['items'],
            'discount_amount' => $evaluation['discount_amount'],
            'room_price' => $stay['roomPrice'],
            'nights' => $stay['numberOfDays'],
            'message' => $evaluation['message'],
            'promo' => $evaluation['promo'],
        ]);
    }

    /**
     * Handle room booking submission.
     */
    public function store(Request $request, $id, PromoCodeService $promoCodeService, VietQrPaymentService $vietQrService)
    {
        $this->normalizeDateInputs($request);

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'check_in_time' => 'nullable|string|max:10',
            'check_out_time' => 'nullable|string|max:10',
            'room_id' => 'nullable|integer|exists:rooms,id',
            'rent_type' => 'required|in:day,week,month,custom',
            'applied_voucher' => 'nullable|string|max:255',
            'applied_vouchers' => 'nullable|array',
            'applied_vouchers.*' => 'string|max:50',
            'services' => 'nullable|array',
            'services.*' => 'exists:services,id',
            'payment_method' => 'nullable|string',
            'deposit_type' => 'nullable|string',
        ]);

        $roomType = RoomType::with('rooms')->findOrFail($id);

        // 1. Tính toán ngày & giờ Check-in, Check-out và tiền phòng gốc
        $stay = $this->calculateStaySummary(
            $roomType,
            (string) $request->start_date,
            $request->filled('end_date') ? (string) $request->end_date : null,
            $request->check_in_time,
            $request->check_out_time,
            (string) $request->rent_type
        );

        $checkIn = $stay['checkIn'];
        $checkOut = $stay['checkOut'];
        $numberOfDays = $stay['numberOfDays'];
        $roomPrice = $stay['roomPrice'];

        // 2. Kiểm tra mã giảm giá (hỗ trợ áp dụng 1 hoặc nhiều mã voucher cùng lúc)
        $discountAmount = 0.0;
        $appliedPromoCode = null;
        $appliedPromoTitle = null;
        $rawPromoInput = $request->filled('applied_vouchers')
            ? $request->input('applied_vouchers')
            : ($request->filled('applied_voucher') ? (string) $request->input('applied_voucher') : null);

        if ($rawPromoInput !== null) {
            $promoResult = $promoCodeService->evaluateMultiple(
                $rawPromoInput,
                $roomPrice,
                $numberOfDays
            );

            if (! $promoResult['valid']) {
                return back()->withInput()->with('error', $promoResult['message']);
            }

            $discountAmount = $promoResult['discount_amount'];
            $appliedPromoCode = $promoResult['code'];
            $appliedPromoTitle = count($promoResult['items']) > 1
                ? implode(' + ', array_column($promoResult['items'], 'code'))
                : ($promoResult['promo']['title'] ?? null);
        }

        // 3. RÀ SOÁT LOGIC TRÁNH ĐẶT TRÙNG PHÒNG TRONG CÙNG KHOẢNG THỜI GIAN
        $candidateRooms = $roomType->rooms->where('status', '!=', 'OOO');

        if ($candidateRooms->isEmpty()) {
            return back()->withInput()->with('error', 'Khách sạn chưa có phòng cụ thể nào cho hạng phòng này. Vui lòng liên hệ lễ tân!');
        }

        $busyRoomIds = ReservationRoom::whereIn('room_id', $candidateRooms->pluck('id'))
            ->whereHas('reservation', function ($q) {
                $q->whereIn('status', ['Pending', 'Confirmed', 'Checked-in']);
            })
            ->where(function ($q) use ($checkIn, $checkOut) {
                $q->where('check_in_date', '<', $checkOut)
                    ->where('check_out_date', '>', $checkIn);
            })
            ->pluck('room_id')
            ->toArray();

        $requestedRoomId = $request->filled('room_id') ? (int) $request->input('room_id') : null;
        if ($requestedRoomId) {
            $chosenRoom = $candidateRooms->firstWhere('id', $requestedRoomId);
            if (! $chosenRoom) {
                return back()->withInput()->with('error', 'Số phòng bạn chọn không hợp lệ hoặc đang bảo trì. Vui lòng chọn số phòng khác!');
            }
            if (in_array($chosenRoom->id, $busyRoomIds, true)) {
                return back()->withInput()->with('error', 'Phòng số '.$chosenRoom->room_number.' đã có khách đặt trong khung giờ này. Vui lòng chọn số phòng khác còn trống!');
            }
            $availableRoom = $chosenRoom;
        } else {
            $freeRooms = $candidateRooms->whereNotIn('id', $busyRoomIds)->values();
            $availableRoom = $freeRooms->isNotEmpty() ? $freeRooms->random() : null;
        }

        if (! $availableRoom) {
            return back()->withInput()->with('error', 'Rất tiếc! Tất cả các phòng của hạng '.$roomType->name.' đều đã có khách đặt từ '.$checkIn->format('H:i - d/m/Y').' đến '.$checkOut->format('H:i - d/m/Y').'. Vui lòng chọn ngày hoặc giờ khác!');
        }

        return DB::transaction(function () use (
            $request,
            $checkIn,
            $checkOut,
            $roomPrice,
            $discountAmount,
            $appliedPromoCode,
            $appliedPromoTitle,
            $availableRoom,
            $roomType,
            $vietQrService
        ) {
            // 4. Tạo hoặc tìm Khách hàng (tách biệt theo email/tên để không dính nhầm SĐT dùng chung khi test)
            $email = $request->email ?: (auth()->check() ? auth()->user()->email : null);
            $voucherNote = $appliedPromoCode
                ? '[Mã giảm giá: '.$appliedPromoCode.' (-'.number_format($discountAmount, 0, ',', '.').'đ)] '
                : '';
            $guestNotes = trim($voucherNote.($request->notes ?? ''));

            $guestCriteria = $email
                ? ['phone' => $request->phone, 'email' => $email]
                : ['phone' => $request->phone, 'name' => $request->name];

            $guest = Guest::firstOrCreate(
                $guestCriteria,
                [
                    'name' => $request->name,
                    'email' => $email,
                    'notes' => $guestNotes,
                ]
            );
            if (! $guest->wasRecentlyCreated) {
                $updates = ['name' => $request->name];
                if ($guestNotes !== '') {
                    $updates['notes'] = $guestNotes;
                }
                $guest->update($updates);
            }

            // 5. Tính phí Dịch vụ đi kèm
            $selectedServiceIds = $request->input('services', []);
            $services = Service::whereIn('id', $selectedServiceIds)->get();
            $serviceCharge = (float) $services->sum('price');

            // 6. Tính Tiền sau giảm giá & Tiền cọc
            $subtotal = $roomPrice + $serviceCharge;
            $totalAmount = max(0.0, $subtotal - $discountAmount);
            $expectedDeposit = 0.0;
            $paymentMethod = $request->input('payment_method', 'counter');
            $depositType = $request->input('deposit_type', 'none');

            if ($depositType === 'full') {
                $expectedDeposit = $totalAmount;
            } elseif ($depositType === 'deposit_20' || $paymentMethod !== 'counter') {
                $expectedDeposit = round($totalAmount * 0.2);
            }

            $isRealTransferPending = $paymentMethod === 'qr_online' && $expectedDeposit > 0;
            $recordedDeposit = $isRealTransferPending ? 0.0 : $expectedDeposit;

            // 7. Tạo Đơn đặt phòng (Reservation)
            $reservationData = [
                'guest_id' => $guest->id,
                'source' => 'Website',
                'status' => 'Pending',
                'check_in_expected' => $checkIn,
                'check_out_expected' => $checkOut,
                'deposit' => $recordedDeposit,
            ];

            if (Schema::hasColumn('reservations', 'user_id') && auth()->check()) {
                $reservationData['user_id'] = auth()->id();
            }

            $reservation = Reservation::create($reservationData);

            // 8. Gán phòng cụ thể (ReservationRoom)
            ReservationRoom::create([
                'reservation_id' => $reservation->id,
                'room_id' => $availableRoom->id,
                'check_in_date' => $checkIn,
                'check_out_date' => $checkOut,
                'price' => $roomPrice,
            ]);

            // 9. Lưu dịch vụ đi kèm vào ServiceUsage
            foreach ($services as $svc) {
                ServiceUsage::create([
                    'reservation_id' => $reservation->id,
                    'room_id' => $availableRoom->id,
                    'service_id' => $svc->id,
                    'quantity' => 1,
                    'price' => $svc->price,
                    'total' => $svc->price,
                    'note' => 'Khách đặt kèm qua website',
                ]);
            }

            // 10. Tạo Hóa đơn (Invoice)
            $invoiceStatus = 'Unpaid';
            if ($totalAmount <= 0 || ($recordedDeposit >= $totalAmount && $totalAmount > 0)) {
                $invoiceStatus = 'Paid';
            } elseif ($recordedDeposit > 0) {
                $invoiceStatus = 'Partial';
            }

            $invoice = Invoice::create([
                'reservation_id' => $reservation->id,
                'room_charge' => $roomPrice,
                'service_charge' => $serviceCharge,
                'discount' => $discountAmount,
                'net_total' => $totalAmount,
                'gross_total' => $totalAmount,
                'status' => $invoiceStatus,
            ]);

            // 11. Chỉ tạo Payment ngay với phương thức mock; chuyển khoản VietQR đợi tiền thật từ Webhook/SePay API
            if ($recordedDeposit > 0 && in_array($paymentMethod, ['credit_card_mock', 'vnpay_mock'], true)) {
                Payment::create([
                    'invoice_id' => $invoice->id,
                    'amount' => $recordedDeposit,
                    'payment_method' => 'Thẻ quốc tế',
                    'reference_code' => 'TXN_'.strtoupper(uniqid()),
                ]);
            }

            $payAmount = $expectedDeposit > 0 ? $expectedDeposit : $totalAmount;
            $transferCode = $vietQrService->buildTransferCode($reservation->id);
            $dynamicQrUrl = $vietQrService->buildQrImageUrl($reservation->id, $payAmount);

            $successMsg = "🎉 Đặt phòng thành công! Mã đơn: #{$reservation->id}. Khách sạn đã tự động giữ phòng số {$availableRoom->room_number} cho bạn từ {$checkIn->format('H:i - d/m/Y')} đến {$checkOut->format('H:i - d/m/Y')}.";

            if ($appliedPromoCode && $discountAmount > 0) {
                $successMsg .= " Đã áp dụng mã {$appliedPromoCode} (giảm ".number_format($discountAmount, 0, ',', '.').'đ).';
            }

            if ($isRealTransferPending) {
                $successMsg .= ' Vui lòng quét mã VietQR để chuyển khoản '.number_format($payAmount, 0, ',', '.').'đ — hệ thống sẽ tự xác nhận khi tiền về tài khoản.';
            } elseif ($recordedDeposit > 0) {
                $successMsg .= ' Đã ghi nhận đặt cọc '.number_format($recordedDeposit, 0, ',', '.').'đ thành công.';
            }

            try {
                if (Schema::hasTable('notifications')) {
                    Notification::create([
                        'user_id' => auth()->id() ?? (Schema::hasColumn('reservations', 'user_id') ? $reservation->user_id : null),
                        'reservation_id' => $reservation->id,
                        'type' => 'success',
                        'title' => 'ĐẶT PHÒNG THÀNH CÔNG!',
                        'message' => $successMsg,
                        'action_url' => route('my.bookings'),
                        'is_read' => false,
                    ]);
                }
            } catch (\Throwable $e) {
                // Không chặn quá trình đặt phòng nếu bảng chưa sẵn sàng
            }

            $bookingSuccessData = [
                'reservation_id' => $reservation->id,
                'room_number' => $availableRoom->room_number,
                'room_name' => $roomType->name,
                'check_in' => $checkIn->format('H:i - d/m/Y'),
                'check_out' => $checkOut->format('H:i - d/m/Y'),
                'guest_name' => $guest->name,
                'guest_phone' => $guest->phone,
                'subtotal' => $subtotal,
                'promo_code' => $appliedPromoCode,
                'promo_title' => $appliedPromoTitle,
                'discount_amount' => $discountAmount,
                'total_amount' => $totalAmount,
                'deposit' => $recordedDeposit,
                'pay_amount' => $payAmount,
                'is_paid' => $recordedDeposit > 0 && ! $isRealTransferPending,
                'payment_method' => $paymentMethod,
                'payment_method_label' => $paymentMethod === 'qr_online' ? 'Chuyển khoản QR ngân hàng (VietQR)' : ($paymentMethod === 'counter' ? 'Thanh toán tại quầy lễ tân' : 'Thẻ quốc tế'),
                'bank_name' => (string) config('services.sepay.bank_name', 'TPBank (Ngân hàng Tiên Phong)'),
                'account_number' => (string) config('services.sepay.account_number', '1000 2046 759'),
                'account_name' => (string) config('services.sepay.account_name', 'LE MINH TUNG'),
                'transfer_content' => $transferCode,
                'qr_image' => $dynamicQrUrl,
            ];

            if (auth()->check()) {
                return redirect()->route('my.bookings')
                    ->with('success', $successMsg)
                    ->with('booking_success_data', $bookingSuccessData);
            }

            return redirect()->route('rooms.show', $roomType->id)
                ->with('success', $successMsg.' Quý khách có thể đăng nhập hoặc đăng ký tài khoản bằng số điện thoại/email này để tra cứu toàn bộ lịch sử đặt phòng tại mục "Đặt chỗ của tôi"!')
                ->with('booking_success_data', $bookingSuccessData);
        });
    }
}
