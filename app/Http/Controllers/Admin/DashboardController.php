<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Services\AdminDashboardService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    /**
     * Display the Luxury Hotel PMS admin dashboard backed by live database data.
     */
    public function index(Request $request, AdminDashboardService $dashboardService): View
    {
        $dashboard = $dashboardService->buildDashboardData($request);

        return view('admin.dashboard', $dashboard);
    }

    /**
     * Dedicated Check-in & Check-out Operations page.
     */
    public function checkInOut(AdminDashboardService $dashboardService): View
    {
        $queues = $dashboardService->getCheckInOutQueuesData();

        return view('admin.pms.checkin-out', [
            'upcomingCheckIns' => $queues['check_ins'],
            'upcomingCheckOuts' => $queues['check_outs'],
        ]);
    }

    /**
     * Dedicated Visual 5-State Room Status Map page.
     */
    public function roomStatus(AdminDashboardService $dashboardService): View
    {
        $roomStates = $dashboardService->getRoomStatesData();

        return view('admin.pms.room-status', [
            'roomGrid' => $roomStates['rooms'],
            'roomStatusSummary' => $roomStates['counts'],
        ]);
    }

    /**
     * Dedicated Services Catalog & Invoices Ledger page.
     */
    public function servicesInvoices(Request $request, AdminDashboardService $dashboardService): View
    {
        $data = $dashboardService->getServicesAndInvoicesData($request);

        return view('admin.pms.services-invoices', $data);
    }

    /**
     * Store a new hotel service into the services table.
     */
    public function storeService(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'service_category_id' => 'nullable|integer|exists:service_categories,id',
        ]);

        $categoryId = $validated['service_category_id'] ?? null;
        if (! $categoryId) {
            $category = ServiceCategory::firstOrCreate(['name' => 'Dịch vụ khách sạn']);
            $categoryId = $category->id;
        }

        Service::create([
            'service_category_id' => $categoryId,
            'name' => trim($validated['name']),
            'price' => (float) $validated['price'],
        ]);

        return back()->with('success', 'Đã thêm dịch vụ "' . trim($validated['name']) . '" vào cơ sở dữ liệu!');
    }

    /**
     * Dedicated Staying Guests (Checked-in) Management page.
     */
    public function stayingGuests(Request $request, AdminDashboardService $dashboardService): View
    {
        $data = $dashboardService->getStayingGuestsData($request);

        return view('admin.pms.staying-guests', $data);
    }

    /**
     * Dedicated Recent Activities Timeline page.
     */
    public function activities(Request $request, AdminDashboardService $dashboardService): View
    {
        $typeFilter = $request->filled('type') ? (string) $request->input('type') : null;
        $activities = $dashboardService->getActivitiesData(50, $typeFilter);

        return view('admin.pms.activities', [
            'activities' => $activities,
            'typeFilter' => $typeFilter,
        ]);
    }

    /**
     * Dedicated Gantt-style Room Booking Calendar page.
     */
    public function bookingCalendar(Request $request, AdminDashboardService $dashboardService): View
    {
        $data = $dashboardService->getBookingCalendarData($request);

        return view('admin.pms.booking-calendar', $data);
    }

    /**
     * Export filtered bookings and financial summary as UTF-8 CSV for Excel.
     */
    public function exportCsv(Request $request, AdminDashboardService $dashboardService): StreamedResponse
    {
        $range = $dashboardService->resolveDateRange($request);
        $reservations = $dashboardService->buildBookingsFilterQuery($request, $range)->take(500)->get();

        $filename = 'bao-cao-ks3m-' . $range['start_input'] . '-den-' . $range['end_input'] . '.csv';

        return response()->streamDownload(function () use ($reservations): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            // UTF-8 BOM for clean Vietnamese characters in Microsoft Excel
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Mã đơn',
                'Khách hàng',
                'Số điện thoại',
                'Email',
                'Số phòng',
                'Loại phòng',
                'Nhận phòng dự kiến',
                'Trả phòng dự kiến',
                'Nguồn đặt',
                'Tổng tiền (VND)',
                'Đã đặt cọc (VND)',
                'Trạng thái',
                'Ngày tạo đơn',
            ]);

            foreach ($reservations as $res) {
                $roomRel = $res->reservationRooms->first();
                $room = $roomRel?->room;
                $invoice = $res->invoices->first();

                fputcsv($handle, [
                    '#' . $res->id,
                    $res->guest?->name ?? 'N/A',
                    $res->guest?->phone ?? '',
                    $res->guest?->email ?? '',
                    $room?->room_number ? 'Phòng ' . $room->room_number : 'Chưa xếp',
                    $room?->roomType?->name ?? 'N/A',
                    $res->check_in_expected?->timezone('Asia/Ho_Chi_Minh')->format('H:i d/m/Y') ?? '',
                    $res->check_out_expected?->timezone('Asia/Ho_Chi_Minh')->format('H:i d/m/Y') ?? '',
                    $res->source ?? 'Website',
                    (float) ($invoice?->gross_total ?? ($roomRel?->price ?? 0)),
                    (float) ($res->deposit ?? 0),
                    $res->status,
                    $res->created_at?->timezone('Asia/Ho_Chi_Minh')->format('H:i d/m/Y') ?? '',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
