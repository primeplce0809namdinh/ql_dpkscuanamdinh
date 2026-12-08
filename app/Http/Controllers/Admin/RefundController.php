<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\RefundRequest;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class RefundController extends Controller
{
    /**
     * Display refund requests and recent payment transactions in Admin PMS.
     */
    public function index(Request $request): View
    {
        RefundRequest::ensureTable();

        $statusFilter = trim((string) $request->input('status', ''));
        $search = trim((string) $request->input('search', ''));

        $query = RefundRequest::query()
            ->with(['user', 'reservation.guest', 'reservation.reservationRooms.room.roomType', 'processor'])
            ->latest();

        if ($statusFilter !== '') {
            $query->where('status', $statusFilter);
        }

        if ($search !== '') {
            $numeric = ltrim($search, '#');
            $query->where(function (Builder $q) use ($search, $numeric): void {
                if (is_numeric($numeric)) {
                    $q->orWhere('id', (int) $numeric)
                        ->orWhere('reservation_id', (int) $numeric);
                }
                $q->orWhere('bank_name', 'like', "%{$search}%")
                    ->orWhere('bank_account_number', 'like', "%{$search}%")
                    ->orWhere('bank_account_holder', 'like', "%{$search}%")
                    ->orWhereHas('user', function (Builder $u) use ($search): void {
                        $u->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $refundRequests = $query->paginate(15)->withQueryString();

        $summary = [
            'pending_count' => RefundRequest::where('status', RefundRequest::STATUS_PENDING)->count(),
            'approved_count' => RefundRequest::where('status', RefundRequest::STATUS_APPROVED)->count(),
            'completed_count' => RefundRequest::where('status', RefundRequest::STATUS_COMPLETED)->count(),
            'rejected_count' => RefundRequest::where('status', RefundRequest::STATUS_REJECTED)->count(),
            'total_refunded' => (float) RefundRequest::query()
                ->whereIn('status', [RefundRequest::STATUS_APPROVED, RefundRequest::STATUS_COMPLETED])
                ->selectRaw('COALESCE(SUM(COALESCE(approved_amount, requested_amount)), 0) as total')
                ->value('total'),
        ];

        $recentPayments = Schema::hasTable('payments')
            ? Payment::query()
                ->with(['invoice.reservation.guest', 'invoice.reservation.reservationRooms.room.roomType'])
                ->latest()
                ->take(10)
                ->get()
            : collect();

        return view('admin.pms.refunds', compact('refundRequests', 'summary', 'recentPayments', 'statusFilter', 'search'));
    }

    /**
     * Approve a pending refund request.
     */
    public function approve(Request $request, int $id): RedirectResponse
    {
        return $this->transitionRefundStatus(
            $request,
            $id,
            RefundRequest::STATUS_APPROVED,
            'Đã duyệt yêu cầu hoàn tiền #%d và cập nhật trạng thái đơn đặt phòng.'
        );
    }

    /**
     * Mark a refund request as completed (money transferred).
     */
    public function complete(Request $request, int $id): RedirectResponse
    {
        return $this->transitionRefundStatus(
            $request,
            $id,
            RefundRequest::STATUS_COMPLETED,
            'Đã xác nhận chuyển hoàn tiền thành công cho yêu cầu #%d.'
        );
    }

    /**
     * Reject a refund request with an optional admin note.
     */
    public function reject(Request $request, int $id): RedirectResponse
    {
        return $this->transitionRefundStatus(
            $request,
            $id,
            RefundRequest::STATUS_REJECTED,
            'Đã từ chối yêu cầu hoàn tiền #%d.'
        );
    }

    /**
     * Apply a status transition on a refund request and notify the owning customer.
     */
    private function transitionRefundStatus(
        Request $request,
        int $id,
        string $targetStatus,
        string $messageTemplate
    ): RedirectResponse {
        RefundRequest::ensureTable();

        $validated = $request->validate([
            'approved_amount' => ['nullable', 'numeric', 'min:0'],
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        $refund = RefundRequest::with('reservation')->findOrFail($id);

        $approvedAmount = $targetStatus === RefundRequest::STATUS_REJECTED
            ? 0.0
            : (isset($validated['approved_amount']) && $validated['approved_amount'] !== ''
                ? (float) $validated['approved_amount']
                : ($refund->approved_amount ?? $refund->requested_amount));

        $adminNote = trim((string) ($validated['admin_note'] ?? ''));

        $refund->update([
            'status' => $targetStatus,
            'approved_amount' => $approvedAmount,
            'admin_note' => $adminNote !== '' ? $adminNote : $refund->admin_note,
            'processed_by' => auth()->id(),
            'processed_at' => now(),
        ]);

        if (
            in_array($targetStatus, [RefundRequest::STATUS_APPROVED, RefundRequest::STATUS_COMPLETED], true)
            && $refund->reservation
            && in_array($refund->reservation->status, ['Pending', 'Confirmed'], true)
        ) {
            $refund->reservation->update([
                'status' => 'Canceled',
                'cancellation_reason' => 'Đã duyệt hủy & hoàn tiền theo yêu cầu #' . $refund->id,
            ]);
        }

        if ($refund->user_id && Schema::hasTable('notifications')) {
            try {
                [$notifTitle, $notifMsg] = match ($targetStatus) {
                    RefundRequest::STATUS_APPROVED => [
                        'YÊU CẦU HOÀN TIỀN ĐÃ ĐƯỢC DUYỆT!',
                        'Yêu cầu hoàn tiền #' . $refund->id . ' cho đơn #' . $refund->reservation_id . ' đã được duyệt với số tiền ' . number_format((float) $approvedAmount, 0, ',', '.') . 'đ.',
                    ],
                    RefundRequest::STATUS_COMPLETED => [
                        'ĐÃ CHUYỂN HOÀN TIỀN THÀNH CÔNG!',
                        'Khách sạn đã chuyển hoàn ' . number_format((float) $approvedAmount, 0, ',', '.') . 'đ cho yêu cầu #' . $refund->id . ' (Đơn #' . $refund->reservation_id . ') về ' . $refund->bank_name . '.',
                    ],
                    default => [
                        'CẬP NHẬT YÊU CẦU HOÀN TIỀN',
                        'Yêu cầu hoàn tiền #' . $refund->id . ' (Đơn #' . $refund->reservation_id . ') chưa được chấp nhận.' . ($adminNote !== '' ? ' Lý do: ' . $adminNote : ''),
                    ],
                };

                Notification::create([
                    'user_id' => $refund->user_id,
                    'reservation_id' => $refund->reservation_id,
                    'type' => $targetStatus === RefundRequest::STATUS_REJECTED ? 'warning' : 'success',
                    'title' => $notifTitle,
                    'message' => $notifMsg,
                    'action_url' => route('my.refunds'),
                    'is_read' => false,
                ]);
            } catch (\Throwable $e) {
                // Không chặn luồng admin nếu bảng notifications lỗi
            }
        }

        return back()->with('success', sprintf($messageTemplate, $refund->id));
    }
}
