<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\ReservationRoom;
use App\Models\Room;
use App\Models\ServiceUsage;
use App\Services\VietQrPaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReservationController extends Controller
{
    /**
     * Display a listing of reservations.
     */
    public function index(Request $request): View
    {
        $query = Reservation::with(['guest', 'reservationRooms.room.roomType', 'invoices.payments']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('id', $search)
                    ->orWhereHas('guest', function ($g) use ($search) {
                        $g->where('name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
            });
        }

        $reservations = $query->latest()->paginate(15);

        return view('admin.reservations.index', compact('reservations'));
    }

    /**
     * Display the specified reservation.
     */
    public function show(int $id): View
    {
        $reservation = Reservation::with(['guest', 'reservationRooms.room.roomType', 'invoices.payments'])->findOrFail($id);

        return view('admin.reservations.show', compact('reservation'));
    }

    /**
     * Confirm a reservation.
     */
    public function confirm(int $id): RedirectResponse
    {
        $reservation = Reservation::findOrFail($id);
        $reservation->update(['status' => 'Confirmed']);

        return back()->with('success', 'Đã xác nhận đơn đặt phòng #'.$reservation->id.' thành công!');
    }

    /**
     * Reconcile and record a real payment manually for a reservation.
     */
    public function confirmPayment(Request $request, int $id, VietQrPaymentService $paymentService): RedirectResponse
    {
        $reservation = Reservation::with(['invoices.payments'])->findOrFail($id);

        if ($reservation->status === 'Canceled') {
            return back()->with('error', 'Không thể ghi nhận thanh toán cho đơn #'.$reservation->id.' đã hủy.');
        }

        $invoice = $reservation->invoices->first();
        $grossTotal = (float) ($invoice?->gross_total ?? 0);
        $alreadyPaid = (float) ($invoice?->payments?->sum('amount') ?? 0);
        $remaining = max(0.0, $grossTotal - $alreadyPaid);

        if ($grossTotal > 0 && $remaining <= 0) {
            return back()->with('info', 'Đơn đặt phòng #'.$reservation->id.' đã được thanh toán đủ trước đó.');
        }

        $rawRequested = preg_replace('/[^0-9]/', '', (string) $request->input('amount', ''));
        $requestedAmount = $rawRequested !== '' ? (float) $rawRequested : 0.0;
        $amountToRecord = $requestedAmount > 0
            ? ($remaining > 0 ? min($requestedAmount, $remaining) : $requestedAmount)
            : ($remaining > 0 ? $remaining : (float) ($reservation->reservationRooms()->sum('price') ?: $reservation->deposit));

        if ($amountToRecord <= 0) {
            return back()->with('error', 'Số tiền xác nhận thanh toán phải lớn hơn 0đ.');
        }

        $referenceCode = 'ADMIN_'.$reservation->id.'_'.now()->format('YmdHis').'_'.strtoupper(substr(uniqid(), -4));
        $result = $paymentService->recordIncomingTransfer(
            $reservation->id,
            $amountToRecord,
            $referenceCode,
            'Admin đối soát chuyển khoản'
        );

        if (! $result['recorded']) {
            return back()->with('error', 'Không thể ghi nhận thanh toán cho đơn #'.$reservation->id.'.');
        }

        return back()->with(
            'success',
            'Đã xác nhận nhận '.number_format($amountToRecord, 0, ',', '.').'đ cho đơn #'.$reservation->id.' (Mã GD: '.$referenceCode.')!'
        );
    }

    /**
     * Cancel a reservation.
     */
    public function cancel(Request $request, int $id): RedirectResponse
    {
        $reservation = Reservation::findOrFail($id);
        $reservation->update([
            'status' => 'Canceled',
            'cancellation_reason' => $request->input('reason', 'Quản trị viên hủy đơn'),
        ]);

        return back()->with('success', 'Đã hủy đơn đặt phòng #'.$reservation->id.'!');
    }

    /**
     * Mark reservation as checked in.
     */
    public function checkIn(int $id): RedirectResponse
    {
        $reservation = Reservation::findOrFail($id);
        $reservation->update(['status' => 'Checked-in']);

        // Update room status
        foreach ($reservation->reservationRooms as $rr) {
            $rr->room?->update(['status' => 'Occupied']);
        }

        return back()->with('success', 'Đã chuyển đơn #'.$reservation->id.' sang trạng thái Nhận phòng (Checked-in)!');
    }

    /**
     * Mark reservation as checked out.
     */
    public function checkOut(int $id): RedirectResponse
    {
        $reservation = Reservation::findOrFail($id);
        $reservation->update(['status' => 'Checked-out']);

        // Update room status to dirty (needs cleaning)
        foreach ($reservation->reservationRooms as $rr) {
            $rr->room?->update(['status' => 'Dirty']);
        }

        return back()->with('success', 'Đã hoàn tất Trả phòng (Checked-out) cho đơn #'.$reservation->id.'!');
    }

    /**
     * Delete a reservation completely (Hard Delete).
     */
    public function destroy(Request $request, int|string $id): RedirectResponse
    {
        if ($id === 'delete-all') {
            return $this->deleteAll();
        }

        $reservation = Reservation::find($id);
        if (! $reservation) {
            return back()->with('info', 'Đơn đặt phòng này không tồn tại hoặc đã được xóa trước đó.');
        }

        DB::transaction(function () use ($reservation) {
            // Giải phóng phòng nếu đơn đang giữ phòng
            foreach ($reservation->reservationRooms as $rr) {
                if ($rr->room && in_array($reservation->status, ['Pending', 'Confirmed', 'Checked-in'])) {
                    $rr->room->update(['status' => 'Clean']);
                }
            }

            // Xóa dịch vụ đi kèm
            ServiceUsage::where('reservation_id', $reservation->id)->delete();

            // Xóa hóa đơn và giao dịch thanh toán
            foreach ($reservation->invoices as $inv) {
                $inv->payments()->delete();
            }
            $reservation->invoices()->delete();

            // Xóa phòng liên kết và đơn đặt phòng
            $reservation->reservationRooms()->delete();
            $reservation->delete();
        });

        // Nếu người dùng xóa từ trang chi tiết của đơn, quay về trang danh sách
        $referer = (string) $request->headers->get('referer');
        if (str_contains($referer, "/admin/reservations/{$id}")) {
            return redirect()->route('admin.reservations.index')->with('success', 'Đã xóa hoàn toàn đơn đặt phòng #'.$id.' khỏi hệ thống!');
        }

        return back()->with('success', 'Đã xóa hoàn toàn đơn đặt phòng #'.$id.' khỏi hệ thống!');
    }

    /**
     * Bulk delete selected reservations.
     */
    public function bulkDelete(Request $request): RedirectResponse
    {
        $ids = $request->input('ids', []);
        if (empty($ids) || ! is_array($ids)) {
            return back()->with('error', 'Vui lòng chọn ít nhất một đơn đặt phòng để xóa!');
        }

        $count = 0;
        DB::transaction(function () use ($ids, &$count) {
            $reservations = Reservation::whereIn('id', $ids)->get();
            foreach ($reservations as $reservation) {
                foreach ($reservation->reservationRooms as $rr) {
                    if ($rr->room && in_array($reservation->status, ['Pending', 'Confirmed', 'Checked-in'])) {
                        $rr->room->update(['status' => 'Clean']);
                    }
                }
                ServiceUsage::where('reservation_id', $reservation->id)->delete();
                foreach ($reservation->invoices as $inv) {
                    $inv->payments()->delete();
                }
                $reservation->invoices()->delete();
                $reservation->reservationRooms()->delete();
                $reservation->delete();
                $count++;
            }
        });

        return back()->with('success', "Đã xóa hoàn toàn {$count} đơn đặt phòng được chọn khỏi hệ thống!");
    }

    /**
     * Delete ALL reservations from the system.
     */
    public function deleteAll(): RedirectResponse
    {
        $count = 0;
        DB::transaction(function () use (&$count) {
            $count = Reservation::count();

            // Đưa tất cả các phòng đang có đơn giữ về trạng thái Clean (Sẵn sàng đón khách)
            Room::query()->update(['status' => 'Clean']);

            // Xóa toàn bộ dữ liệu phụ thuộc và đơn đặt phòng
            Payment::query()->delete();
            Invoice::query()->delete();
            ServiceUsage::query()->delete();
            ReservationRoom::query()->delete();
            Reservation::query()->delete();
        });

        return back()->with('success', "Đã xóa toàn bộ {$count} đơn đặt phòng khỏi hệ thống thành công!");
    }
}
