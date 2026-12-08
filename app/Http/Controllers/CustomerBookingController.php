<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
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

        $reservations = Reservation::query()
            ->where(function (Builder $query) use ($user, $hasReservationUserId): void {
                $this->applyReservationOwnerFilter($query, $user, $hasReservationUserId);
            })
            ->with(['guest', 'reservationRooms.room.roomType', 'invoices.payments'])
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

        return back()->with('success', 'Bạn đã hủy đơn đặt phòng #' . $reservation->id . ' thành công!');
    }

    /**
     * Ghi nhận thông báo xác nhận thanh toán chuyển khoản từ khách hàng vào database.
     */
    public function confirmPaymentNotification(Request $request): \Illuminate\Http\JsonResponse
    {
        $resId = $request->input('reservation_id');
        $user = auth()->user();

        if (Schema::hasTable('notifications')) {
            $msg = '🎉 Cảm ơn quý khách! Lễ tân khách sạn đã ghi nhận giao dịch của bạn' . ($resId ? ' (Mã đơn: #' . $resId . ')' : '') . ' và đang tiến hành đối soát, phòng của bạn đã sẵn sàng.';

            Notification::create([
                'user_id' => $user?->id,
                'reservation_id' => $resId ? (int) $resId : null,
                'type' => 'success',
                'title' => 'XÁC NHẬN THANH TOÁN THÀNH CÔNG!',
                'message' => $msg,
                'action_url' => route('my.bookings'),
                'is_read' => false,
            ]);
        }

        return response()->json(['ok' => true]);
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
