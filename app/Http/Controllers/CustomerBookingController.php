<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class CustomerBookingController extends Controller
{
    /**
     * Display a listing of bookings made by the current user.
     */
    public function index(): View
    {
        $user = auth()->user();

        $reservations = Reservation::query()
            ->where(function ($q) use ($user) {
                if (Schema::hasColumn('reservations', 'user_id')) {
                    $q->where('user_id', $user->id);
                }
                $q->orWhereHas('guest', function ($g) use ($user) {
                    $g->where('email', $user->email);
                });
            })
            ->with(['guest', 'reservationRooms.room.roomType', 'invoices.payments'])
            ->latest()
            ->paginate(10);

        $notifications = [];
        try {
            if (Schema::hasTable('notifications')) {
                $notifications = \App\Models\Notification::where(function ($q) use ($user) {
                        $q->where('user_id', $user->id)
                          ->orWhereNull('user_id');
                    })
                    ->latest()
                    ->take(5)
                    ->get();
            }
        } catch (\Throwable $e) {
            //
        }

        return view('customer.bookings', compact('reservations', 'notifications'));
    }

    /**
     * Allow customer to cancel their pending booking.
     */
    public function cancel(Request $request, int $id): RedirectResponse
    {
        $user = auth()->user();

        $reservation = Reservation::where('id', $id)
            ->where(function ($q) use ($user) {
                if (Schema::hasColumn('reservations', 'user_id')) {
                    $q->where('user_id', $user->id);
                }
                $q->orWhereHas('guest', function ($g) use ($user) {
                    $g->where('email', $user->email);
                });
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

            \App\Models\Notification::create([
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
}
