<?php

namespace App\Services;

use App\Models\Guest;
use App\Models\Invoice;
use App\Models\MediaFile;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\RefundRequest;
use App\Models\Reservation;
use App\Models\ReservationRoom;
use App\Models\Review;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServiceUsage;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class AdminDashboardService
{
    /**
     * Resolve the active date window and its equivalent prior comparison window.
     *
     * @return array{
     *     preset: string,
     *     label: string,
     *     start: Carbon,
     *     end: Carbon,
     *     prev_start: Carbon,
     *     prev_end: Carbon,
     *     start_input: string,
     *     end_input: string
     * }
     */
    public function resolveDateRange(Request $request): array
    {
        $now = Carbon::now('Asia/Ho_Chi_Minh');
        $preset = (string) $request->input('period', 'this_month');

        switch ($preset) {
            case 'today':
                $start = $now->copy()->startOfDay();
                $end = $now->copy()->endOfDay();
                $label = 'Hôm nay (' . $now->format('d/m/Y') . ')';
                break;

            case '7d':
                $start = $now->copy()->subDays(6)->startOfDay();
                $end = $now->copy()->endOfDay();
                $label = '7 ngày qua';
                break;

            case '30d':
                $start = $now->copy()->subDays(29)->startOfDay();
                $end = $now->copy()->endOfDay();
                $label = '30 ngày qua';
                break;

            case 'last_month':
                $start = $now->copy()->subMonthNoOverflow()->startOfMonth();
                $end = $now->copy()->subMonthNoOverflow()->endOfMonth();
                $label = 'Tháng trước (' . $start->format('m/Y') . ')';
                break;

            case 'custom':
                try {
                    $start = $request->filled('start_date')
                        ? Carbon::parse((string) $request->input('start_date'), 'Asia/Ho_Chi_Minh')->startOfDay()
                        : $now->copy()->startOfMonth();
                    $end = $request->filled('end_date')
                        ? Carbon::parse((string) $request->input('end_date'), 'Asia/Ho_Chi_Minh')->endOfDay()
                        : $now->copy()->endOfDay();
                } catch (\Throwable $e) {
                    $start = $now->copy()->startOfMonth();
                    $end = $now->copy()->endOfDay();
                }
                if ($end->lt($start)) {
                    [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
                }
                $label = $start->format('d/m/Y') . ' – ' . $end->format('d/m/Y');
                break;

            case 'this_month':
            default:
                $preset = 'this_month';
                $start = $now->copy()->startOfMonth();
                $end = $now->copy()->endOfMonth();
                $label = 'Tháng này (' . $now->format('m/Y') . ')';
                break;
        }

        $spanDays = max(1, (int) $start->copy()->startOfDay()->diffInDays($end->copy()->startOfDay()) + 1);
        $prevEnd = $start->copy()->subSecond();
        $prevStart = $prevEnd->copy()->subDays($spanDays - 1)->startOfDay();

        return [
            'preset' => $preset,
            'label' => $label,
            'start' => $start,
            'end' => $end,
            'prev_start' => $prevStart,
            'prev_end' => $prevEnd,
            'start_input' => $start->format('Y-m-d'),
            'end_input' => $end->format('Y-m-d'),
        ];
    }

    /**
     * Build complete real-time data payload for the Admin PMS Dashboard.
     *
     * @return array<string, mixed>
     */
    public function buildDashboardData(Request $request): array
    {
        $range = $this->resolveDateRange($request);
        $now = Carbon::now('Asia/Ho_Chi_Minh');

        $roomStates = $this->computeRoomStates($now);
        $kpis = $this->buildKpis($range, $roomStates, $now);
        $charts = $this->buildCharts($range, $roomStates, $now);
        $queues = $this->buildCheckInOutQueues($now);
        $recentBookings = $this->buildRecentBookings($request, $range);
        $activities = $this->buildRecentActivities();
        $alerts = $this->buildAlerts($now, $queues);
        $database = $this->getDatabaseOverviewData();
        $customerPortal = $this->buildCustomerPortalData();

        return [
            'range' => $range,
            'kpis' => $kpis,
            'charts' => $charts,
            'roomGrid' => $roomStates['rooms'],
            'roomStatusSummary' => $roomStates['counts'],
            'upcomingCheckIns' => $queues['check_ins'],
            'upcomingCheckOuts' => $queues['check_outs'],
            'recentBookings' => $recentBookings,
            'activities' => $activities,
            'alerts' => $alerts,
            'database' => $database,
            'customerPortal' => $customerPortal,
            'roomTypesCount' => RoomType::count(),
            'servicesCount' => Schema::hasTable('services') ? Service::count() : 0,
            'reviewsSummary' => [
                'count' => Schema::hasTable('reviews') ? Review::count() : 0,
                'avg' => Schema::hasTable('reviews') && Review::count() > 0 ? round((float) Review::avg('rating'), 1) : 0.0,
            ],
        ];
    }

    /**
     * Compute real-time 5-category state for every physical room in the hotel.
     *
     * @return array{rooms: Collection<int, array<string, mixed>>, counts: array<string, int>}
     */
    private function computeRoomStates(Carbon $now): array
    {
        $rooms = Room::with(['roomType'])->orderBy('room_number')->get();

        $activeLinks = ReservationRoom::with(['reservation.guest', 'reservation.invoices'])
            ->whereHas('reservation', function (Builder $q) {
                $q->whereIn('status', ['Pending', 'Confirmed', 'Checked-in']);
            })
            ->where('check_out_date', '>=', $now->copy()->startOfDay())
            ->orderBy('check_in_date')
            ->get()
            ->groupBy('room_id');

        $counts = [
            'total' => $rooms->count(),
            'available' => 0,
            'occupied' => 0,
            'reserved' => 0,
            'dirty' => 0,
            'ooo' => 0,
        ];

        $mapped = $rooms->map(function (Room $room) use ($activeLinks, $now, &$counts): array {
            $roomLinks = $activeLinks->get($room->id, collect());
            $checkedInLink = $roomLinks->first(fn (ReservationRoom $rr) => $rr->reservation?->status === 'Checked-in');
            $upcomingLink = $roomLinks->first(function (ReservationRoom $rr) use ($now) {
                $res = $rr->reservation;
                if (! $res || ! in_array($res->status, ['Pending', 'Confirmed'], true)) {
                    return false;
                }
                return $rr->check_in_date && Carbon::parse($rr->check_in_date)->lte($now->copy()->endOfDay());
            });

            $stateKey = 'available';
            $stateLabel = 'Phòng trống';
            $colorClass = 'emerald';
            $activeReservation = null;

            if ($room->status === 'OOO') {
                $stateKey = 'ooo';
                $stateLabel = 'Bảo trì';
                $colorClass = 'rose';
            } elseif ($room->status === 'Occupied' || $checkedInLink !== null) {
                $stateKey = 'occupied';
                $stateLabel = 'Đang sử dụng';
                $colorClass = 'blue';
                $activeReservation = $checkedInLink?->reservation;
            } elseif ($room->status === 'Dirty') {
                $stateKey = 'dirty';
                $stateLabel = 'Đang vệ sinh';
                $colorClass = 'amber';
            } elseif ($upcomingLink !== null) {
                $stateKey = 'reserved';
                $stateLabel = 'Đã đặt';
                $colorClass = 'orange';
                $activeReservation = $upcomingLink->reservation;
            }

            $counts[$stateKey]++;

            $rt = $room->roomType;
            $invoice = $activeReservation?->invoices?->first();

            return [
                'id' => $room->id,
                'room_number' => $room->room_number,
                'floor' => $room->floor ?: 'Tầng 1',
                'raw_status' => $room->status,
                'state_key' => $stateKey,
                'state_label' => $stateLabel,
                'color_class' => $colorClass,
                'room_type_id' => $rt?->id,
                'room_type_name' => $rt?->name ?? 'Chưa phân loại',
                'category' => $rt?->category ?? 'Tiêu chuẩn',
                'price_per_day' => (float) ($rt?->price_per_day ?? 0),
                'image' => $rt?->display_image ?: ($rt?->image ?: ''),
                'active_reservation' => $activeReservation ? [
                    'id' => $activeReservation->id,
                    'guest_name' => $activeReservation->guest?->name ?? 'Khách lẻ',
                    'guest_phone' => $activeReservation->guest?->phone ?? '',
                    'status' => $activeReservation->status,
                    'check_in' => $activeReservation->check_in_expected?->timezone('Asia/Ho_Chi_Minh')->format('H:i d/m/Y'),
                    'check_out' => $activeReservation->check_out_expected?->timezone('Asia/Ho_Chi_Minh')->format('H:i d/m/Y'),
                    'invoice_status' => $invoice?->status ?? 'Unpaid',
                    'gross_total' => (float) ($invoice?->gross_total ?? 0),
                    'url' => route('admin.reservations.show', $activeReservation->id),
                ] : null,
            ];
        });

        return [
            'rooms' => $mapped,
            'counts' => $counts,
        ];
    }

    /**
     * Calculate the 10 core PMS KPI cards with real DB metrics & prior-period deltas.
     *
     * @param  array<string, mixed>  $range
     * @param  array<string, mixed>  $roomStates
     * @return array<int, array<string, mixed>>
     */
    private function buildKpis(array $range, array $roomStates, Carbon $now): array
    {
        $counts = $roomStates['counts'];
        $todayStart = $now->copy()->startOfDay();
        $todayEnd = $now->copy()->endOfDay();
        $yesterdayStart = $todayStart->copy()->subDay();
        $yesterdayEnd = $todayStart->copy()->subSecond();

        $bookingsToday = Reservation::whereBetween('created_at', [$todayStart, $todayEnd])->count();
        $bookingsYesterday = Reservation::whereBetween('created_at', [$yesterdayStart, $yesterdayEnd])->count();

        $stayingGuests = Reservation::where('status', 'Checked-in')->count();

        $arrivingSoon = Reservation::whereIn('status', ['Pending', 'Confirmed'])
            ->whereBetween('check_in_expected', [$todayStart, $now->copy()->addDay()->endOfDay()])
            ->count();

        $departingSoon = Reservation::where('status', 'Checked-in')
            ->where('check_out_expected', '<=', $now->copy()->addDay()->endOfDay())
            ->count();

        $currentRevenue = (float) Invoice::whereBetween('created_at', [$range['start'], $range['end']])->sum('gross_total');
        $prevRevenue = (float) Invoice::whereBetween('created_at', [$range['prev_start'], $range['prev_end']])->sum('gross_total');

        $totalRooms = max(1, $counts['total']);
        $occupancyPct = round(($counts['occupied'] / $totalRooms) * 100, 1);

        return [
            [
                'key' => 'total_rooms',
                'label' => 'Tổng số phòng',
                'value' => number_format($counts['total']),
                'raw_value' => $counts['total'],
                'sub' => RoomType::count() . ' hạng phòng',
                'delta' => null,
                'accent' => 'navy',
                'icon' => 'building-2',
                'tooltip' => 'Tổng số phòng vật lý đang quản lý trong bảng rooms.',
            ],
            [
                'key' => 'occupied_rooms',
                'label' => 'Phòng đang sử dụng',
                'value' => number_format($counts['occupied']),
                'raw_value' => $counts['occupied'],
                'sub' => 'Công suất hiện tại: ' . $occupancyPct . '%',
                'delta' => null,
                'accent' => 'blue',
                'icon' => 'bed-double',
                'tooltip' => 'Phòng đang có khách lưu trú (Occupied / Checked-in).',
            ],
            [
                'key' => 'available_rooms',
                'label' => 'Phòng trống',
                'value' => number_format($counts['available']),
                'raw_value' => $counts['available'],
                'sub' => 'Sẵn sàng đón khách ngay',
                'delta' => null,
                'accent' => 'emerald',
                'icon' => 'door-open',
                'tooltip' => 'Phòng sạch (Clean) chưa có đơn check-in hoặc giữ chỗ hôm nay.',
            ],
            [
                'key' => 'dirty_rooms',
                'label' => 'Phòng đang dọn dẹp',
                'value' => number_format($counts['dirty']),
                'raw_value' => $counts['dirty'],
                'sub' => 'Chờ bộ phận buồng phòng',
                'delta' => null,
                'accent' => 'amber',
                'icon' => 'sparkles',
                'tooltip' => 'Phòng ở trạng thái Dirty sau khi khách trả phòng.',
            ],
            [
                'key' => 'ooo_rooms',
                'label' => 'Phòng bảo trì',
                'value' => number_format($counts['ooo']),
                'raw_value' => $counts['ooo'],
                'sub' => 'Ngưng phục vụ (OOO)',
                'delta' => null,
                'accent' => 'rose',
                'icon' => 'wrench',
                'tooltip' => 'Phòng đang sửa chữa / bảo trì (Out Of Order).',
            ],
            [
                'key' => 'bookings_today',
                'label' => 'Đặt phòng hôm nay',
                'value' => number_format($bookingsToday),
                'raw_value' => $bookingsToday,
                'sub' => 'Hôm qua: ' . number_format($bookingsYesterday) . ' đơn',
                'delta' => $this->computeDeltaPercent($bookingsToday, $bookingsYesterday),
                'accent' => 'indigo',
                'icon' => 'calendar-plus',
                'tooltip' => 'Số đơn đặt phòng mới được tạo trong ngày hôm nay so với hôm qua.',
            ],
            [
                'key' => 'staying_guests',
                'label' => 'Khách đang lưu trú',
                'value' => number_format($stayingGuests),
                'raw_value' => $stayingGuests,
                'sub' => 'Đơn trạng thái Checked-in',
                'delta' => null,
                'accent' => 'sky',
                'icon' => 'user-check',
                'tooltip' => 'Số lượt/đoàn khách đang lưu trú thực tế tại khách sạn.',
            ],
            [
                'key' => 'arriving_soon',
                'label' => 'Khách sắp check-in',
                'value' => number_format($arrivingSoon),
                'raw_value' => $arrivingSoon,
                'sub' => 'Trong hôm nay & ngày mai',
                'delta' => null,
                'accent' => 'orange',
                'icon' => 'log-in',
                'tooltip' => 'Đơn Pending/Confirmed có lịch nhận phòng trong 48 giờ tới.',
            ],
            [
                'key' => 'departing_soon',
                'label' => 'Khách sắp check-out',
                'value' => number_format($departingSoon),
                'raw_value' => $departingSoon,
                'sub' => 'Cần chuẩn bị tất toán',
                'delta' => null,
                'accent' => 'purple',
                'icon' => 'log-out',
                'tooltip' => 'Khách đang ở dự kiến trả phòng từ nay đến hết ngày mai.',
            ],
            [
                'key' => 'total_revenue',
                'label' => 'Tổng doanh thu',
                'value' => number_format($currentRevenue, 0, ',', '.') . 'đ',
                'raw_value' => $currentRevenue,
                'sub' => 'Kỳ trước: ' . number_format($prevRevenue, 0, ',', '.') . 'đ',
                'delta' => $this->computeDeltaPercent($currentRevenue, $prevRevenue),
                'accent' => 'gold',
                'icon' => 'banknote',
                'tooltip' => 'Tổng giá trị hóa đơn (invoices.gross_total) phát sinh trong bộ lọc thời gian.',
            ],
        ];
    }

    /**
     * Build Chart.js datasets compatible with SQLite and MySQL.
     *
     * @param  array<string, mixed>  $range
     * @param  array<string, mixed>  $roomStates
     * @return array<string, mixed>
     */
    private function buildCharts(array $range, array $roomStates, Carbon $now): array
    {
        // 1. Revenue Daily within active period vs previous period
        $currentInvoices = Invoice::whereBetween('created_at', [$range['start'], $range['end']])->get(['gross_total', 'created_at']);
        $prevInvoices = Invoice::whereBetween('created_at', [$range['prev_start'], $range['prev_end']])->get(['gross_total', 'created_at']);

        $currentByDay = [];
        foreach ($currentInvoices as $inv) {
            $dKey = Carbon::parse($inv->created_at)->timezone('Asia/Ho_Chi_Minh')->format('Y-m-d');
            $currentByDay[$dKey] = ($currentByDay[$dKey] ?? 0) + (float) $inv->gross_total;
        }

        $prevByDay = [];
        foreach ($prevInvoices as $inv) {
            $dKey = Carbon::parse($inv->created_at)->timezone('Asia/Ho_Chi_Minh')->format('Y-m-d');
            $prevByDay[$dKey] = ($prevByDay[$dKey] ?? 0) + (float) $inv->gross_total;
        }

        $dailyLabels = [];
        $dailyCurrent = [];
        $dailyPrev = [];
        $period = CarbonPeriod::create($range['start']->copy()->startOfDay(), $range['end']->copy()->startOfDay());
        $offset = 0;
        foreach ($period as $date) {
            $dStr = $date->format('Y-m-d');
            $prevDateStr = $range['prev_start']->copy()->addDays($offset)->format('Y-m-d');
            $dailyLabels[] = $date->format('d/m');
            $dailyCurrent[] = round($currentByDay[$dStr] ?? 0);
            $dailyPrev[] = round($prevByDay[$prevDateStr] ?? 0);
            $offset++;
        }

        // Weekly revenue (last 8 weeks)
        $eightWeeksAgo = $now->copy()->subWeeks(7)->startOfWeek();
        $weekInvoices = Invoice::where('created_at', '>=', $eightWeeksAgo)->get(['gross_total', 'created_at']);
        $weeklyBuckets = [];
        for ($w = 7; $w >= 0; $w--) {
            $wStart = $now->copy()->subWeeks($w)->startOfWeek();
            $weeklyBuckets[$wStart->format('o-W')] = [
                'label' => 'T' . $wStart->weekOfYear . ' (' . $wStart->format('d/m') . ')',
                'total' => 0.0,
            ];
        }
        foreach ($weekInvoices as $inv) {
            $wk = Carbon::parse($inv->created_at)->timezone('Asia/Ho_Chi_Minh')->format('o-W');
            if (isset($weeklyBuckets[$wk])) {
                $weeklyBuckets[$wk]['total'] += (float) $inv->gross_total;
            }
        }

        // Monthly revenue (last 6 months)
        $sixMonthsAgo = $now->copy()->subMonthsNoOverflow(5)->startOfMonth();
        $monthInvoices = Invoice::where('created_at', '>=', $sixMonthsAgo)->get(['gross_total', 'created_at']);
        $monthlyBuckets = [];
        for ($m = 5; $m >= 0; $m--) {
            $mStart = $now->copy()->subMonthsNoOverflow($m)->startOfMonth();
            $monthlyBuckets[$mStart->format('Y-m')] = [
                'label' => 'Th' . $mStart->format('m/Y'),
                'total' => 0.0,
            ];
        }
        foreach ($monthInvoices as $inv) {
            $mk = Carbon::parse($inv->created_at)->timezone('Asia/Ho_Chi_Minh')->format('Y-m');
            if (isset($monthlyBuckets[$mk])) {
                $monthlyBuckets[$mk]['total'] += (float) $inv->gross_total;
            }
        }

        // 2. Room Status Distribution
        $roomCounts = $roomStates['counts'];

        // 3. Reservations Breakdown within selected period
        $periodReservations = Reservation::whereBetween('created_at', [$range['start'], $range['end']])->get(['status', 'source']);
        $bookingSuccess = $periodReservations->whereIn('status', ['Confirmed', 'Checked-in', 'Checked-out'])->count();
        $bookingPending = $periodReservations->where('status', 'Pending')->count();
        $bookingCanceled = $periodReservations->whereIn('status', ['Canceled', 'No-show'])->count();

        // 4. Booking Sources Breakdown within selected period (or all-time fallback if 0 in narrow filter? Keep exact period accuracy!)
        $sources = [
            'Website' => 0,
            'Direct' => 0,
            'Phone' => 0,
            'OTA' => 0,
        ];
        foreach ($periodReservations as $res) {
            $src = strtolower(trim((string) ($res->source ?? 'website')));
            if (str_contains($src, 'web') || str_contains($src, 'chat')) {
                $sources['Website']++;
            } elseif (str_contains($src, 'direct') || str_contains($src, 'quầy') || str_contains($src, 'trực tiếp')) {
                $sources['Direct']++;
            } elseif (str_contains($src, 'phone') || str_contains($src, 'điện thoại')) {
                $sources['Phone']++;
            } else {
                $sources['OTA']++;
            }
        }

        return [
            'revenue' => [
                'daily' => [
                    'labels' => $dailyLabels,
                    'current' => $dailyCurrent,
                    'previous' => $dailyPrev,
                ],
                'weekly' => [
                    'labels' => array_column($weeklyBuckets, 'label'),
                    'current' => array_map('round', array_column($weeklyBuckets, 'total')),
                ],
                'monthly' => [
                    'labels' => array_column($monthlyBuckets, 'label'),
                    'current' => array_map('round', array_column($monthlyBuckets, 'total')),
                ],
            ],
            'room_status' => [
                'labels' => ['Phòng trống', 'Đang sử dụng', 'Đã đặt', 'Đang vệ sinh', 'Bảo trì'],
                'data' => [
                    $roomCounts['available'],
                    $roomCounts['occupied'],
                    $roomCounts['reserved'],
                    $roomCounts['dirty'],
                    $roomCounts['ooo'],
                ],
            ],
            'bookings' => [
                'total' => $periodReservations->count(),
                'labels' => ['Thành công', 'Chờ xác nhận', 'Đã hủy'],
                'data' => [$bookingSuccess, $bookingPending, $bookingCanceled],
            ],
            'sources' => [
                'labels' => ['Website', 'Đặt trực tiếp', 'Điện thoại', 'Nền tảng OTA'],
                'data' => array_values($sources),
            ],
        ];
    }

    /**
     * Upcoming check-ins and check-outs queues with invoice/confirmation status.
     *
     * @return array{check_ins: Collection<int, Reservation>, check_outs: Collection<int, Reservation>}
     */
    private function buildCheckInOutQueues(Carbon $now): array
    {
        $checkIns = Reservation::with(['guest', 'reservationRooms.room.roomType', 'invoices'])
            ->whereIn('status', ['Pending', 'Confirmed'])
            ->where('check_in_expected', '>=', $now->copy()->startOfDay()->subDay())
            ->orderBy('check_in_expected')
            ->take(8)
            ->get();

        $checkOuts = Reservation::with(['guest', 'reservationRooms.room.roomType', 'invoices'])
            ->where('status', 'Checked-in')
            ->orderBy('check_out_expected')
            ->take(8)
            ->get();

        return [
            'check_ins' => $checkIns,
            'check_outs' => $checkOuts,
        ];
    }

    /**
     * Paginated recent bookings filtered by search keyword, status, and date range.
     *
     * @param  array<string, mixed>  $range
     */
    private function buildRecentBookings(Request $request, array $range): LengthAwarePaginator
    {
        return $this->buildBookingsFilterQuery($request, $range)
            ->paginate(8)
            ->withQueryString();
    }

    /**
     * Reusable query for dashboard booking list and CSV export.
     *
     * @param  array<string, mixed>  $range
     */
    public function buildBookingsFilterQuery(Request $request, array $range): Builder
    {
        $query = Reservation::with(['guest', 'reservationRooms.room.roomType', 'invoices']);

        if ($request->boolean('filter_by_period', false)) {
            $query->whereBetween('created_at', [$range['start'], $range['end']]);
        }

        if ($request->filled('booking_status')) {
            $query->where('status', (string) $request->input('booking_status'));
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $numericId = preg_replace('/[^0-9]/', '', $search);
            $query->where(function (Builder $q) use ($search, $numericId) {
                if ($numericId !== '') {
                    $q->where('id', (int) $numericId);
                }
                $q->orWhereHas('guest', function (Builder $g) use ($search) {
                    $g->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                })->orWhereHas('reservationRooms.room', function (Builder $r) use ($search) {
                    $r->where('room_number', 'like', "%{$search}%");
                });
            });
        }

        return $query->latest('id');
    }

    /**
     * Public accessor for standalone Room Status Grid page.
     *
     * @return array{rooms: Collection<int, array<string, mixed>>, counts: array<string, int>}
     */
    public function getRoomStatesData(): array
    {
        return $this->computeRoomStates(Carbon::now('Asia/Ho_Chi_Minh'));
    }

    /**
     * Public accessor for standalone Check-in / Check-out page.
     *
     * @return array{check_ins: Collection<int, Reservation>, check_outs: Collection<int, Reservation>}
     */
    public function getCheckInOutQueuesData(): array
    {
        return $this->buildCheckInOutQueues(Carbon::now('Asia/Ho_Chi_Minh'));
    }

    /**
     * Public accessor for standalone Recent Activities log page.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function getActivitiesData(int $limit = 40, ?string $typeFilter = null): Collection
    {
        return $this->buildRecentActivities($limit, $typeFilter);
    }

    /**
     * Compile services catalog, categories, invoices, and payments for the standalone Services & Invoices page.
     *
     * @return array<string, mixed>
     */
    public function getServicesAndInvoicesData(Request $request): array
    {
        $services = Schema::hasTable('services')
            ? Service::with('serviceCategory')->orderBy('id')->get()
            : collect();
        $categories = Schema::hasTable('service_categories')
            ? ServiceCategory::orderBy('name')->get()
            : collect();

        $invoiceQuery = Invoice::with(['reservation.guest', 'reservation.reservationRooms.room', 'payments'])->latest('id');
        if ($request->filled('invoice_status')) {
            $invoiceQuery->where('status', (string) $request->input('invoice_status'));
        }
        $invoices = $invoiceQuery->paginate(12)->withQueryString();

        $recentPayments = Schema::hasTable('payments')
            ? Payment::with(['invoice.reservation.guest'])->latest('id')->take(10)->get()
            : collect();

        $totalGross = (float) Invoice::sum('gross_total');
        $totalDiscount = (float) Invoice::sum('discount');
        $totalPayments = Schema::hasTable('payments') ? (float) Payment::sum('amount') : 0.0;
        $unpaidCount = Invoice::whereIn('status', ['Unpaid', 'Partial'])->count();

        return [
            'services' => $services,
            'categories' => $categories,
            'invoices' => $invoices,
            'recentPayments' => $recentPayments,
            'summary' => [
                'total_gross' => $totalGross,
                'total_discount' => $totalDiscount,
                'total_payments' => $totalPayments,
                'unpaid_count' => $unpaidCount,
                'services_count' => $services->count(),
            ],
        ];
    }

    /**
     * Compile active in-house (Checked-in) guests and rooms for the Staying Guests PMS page.
     *
     * @return array<string, mixed>
     */
    public function getStayingGuestsData(Request $request): array
    {
        $now = Carbon::now('Asia/Ho_Chi_Minh');

        $baseQuery = Reservation::with(['guest', 'reservationRooms.room.roomType', 'invoices'])
            ->where('status', 'Checked-in');

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $numericId = preg_replace('/[^0-9]/', '', $search);
            $baseQuery->where(function (Builder $q) use ($search, $numericId) {
                if ($numericId !== '') {
                    $q->where('id', (int) $numericId);
                }
                $q->orWhereHas('guest', function (Builder $g) use ($search) {
                    $g->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('id_card', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                })->orWhereHas('reservationRooms.room', function (Builder $r) use ($search) {
                    $r->where('room_number', 'like', "%{$search}%");
                });
            });
        }

        $stayingGuests = $baseQuery->orderBy('check_out_expected')->paginate(12)->withQueryString();

        $allStaying = Reservation::with(['reservationRooms', 'invoices'])
            ->where('status', 'Checked-in')
            ->get();

        $dueOutToday = $allStaying->filter(function (Reservation $res) use ($now) {
            return $res->check_out_expected && $res->check_out_expected->lte($now->copy()->endOfDay());
        })->count();

        $unpaidBalance = $allStaying->filter(function (Reservation $res) {
            $inv = $res->invoices->first();

            return ! $inv || in_array($inv->status, ['Unpaid', 'Partial'], true);
        })->count();

        $occupiedRoomsCount = $allStaying->sum(fn (Reservation $res) => $res->reservationRooms->count());

        return [
            'stayingGuests' => $stayingGuests,
            'summary' => [
                'in_house_count' => $allStaying->count(),
                'occupied_rooms_count' => $occupiedRoomsCount,
                'due_out_today_count' => $dueOutToday,
                'unpaid_balance_count' => $unpaidBalance,
            ],
        ];
    }

    /**
     * Compile chronological recent hotel activities from actual database tables.
     *
     * @return Collection<int, array<string, mixed>>
     */
    private function buildRecentActivities(int $limit = 10, ?string $typeFilter = null): Collection
    {
        $items = collect();
        $perSourceLimit = $limit > 10 ? 25 : 6;

        $reservations = Reservation::with(['guest', 'reservationRooms.room'])->latest('updated_at')->take($perSourceLimit)->get();
        foreach ($reservations as $res) {
            $roomNum = $res->reservationRooms->first()?->room?->room_number;
            $roomLabel = $roomNum ? "Phòng {$roomNum}" : 'Chưa xếp phòng';
            $guestName = $res->guest?->name ?? 'Khách hàng';

            $type = 'Tạo đặt phòng';
            $badge = 'blue';
            $statusLabel = 'Mới tạo';
            $message = "{$guestName} đặt #{$res->id} ({$roomLabel})";

            if ($res->status === 'Checked-in') {
                $type = 'Check-in';
                $badge = 'emerald';
                $statusLabel = 'Đang lưu trú';
                $message = "{$guestName} đã nhận {$roomLabel} (#{$res->id})";
            } elseif ($res->status === 'Checked-out') {
                $type = 'Check-out';
                $badge = 'purple';
                $statusLabel = 'Hoàn tất';
                $message = "{$guestName} đã trả {$roomLabel} (#{$res->id})";
            } elseif ($res->status === 'Canceled') {
                $type = 'Hủy đơn';
                $badge = 'rose';
                $statusLabel = 'Đã hủy';
                $message = "Đơn #{$res->id} ({$guestName}) đã bị hủy";
            } elseif ($res->status === 'Confirmed') {
                $type = 'Xác nhận đơn';
                $badge = 'sky';
                $statusLabel = 'Đã xác nhận';
                $message = "Đã xác nhận đơn #{$res->id} cho {$guestName}";
            }

            $items->push([
                'actor' => $guestName,
                'content' => $message,
                'time' => $res->updated_at ?? $res->created_at,
                'type' => $type,
                'status' => $statusLabel,
                'badge' => $badge,
                'url' => route('admin.reservations.show', $res->id),
            ]);
        }

        if (Schema::hasTable('payments')) {
            $payments = Payment::with(['invoice.reservation.guest'])->latest('created_at')->take($perSourceLimit)->get();
            foreach ($payments as $pmt) {
                $res = $pmt->invoice?->reservation;
                $guestName = $res?->guest?->name ?? 'Khách hàng';
                $items->push([
                    'actor' => $guestName,
                    'content' => 'Thanh toán ' . number_format((float) $pmt->amount, 0, ',', '.') . 'đ qua ' . $pmt->payment_method . ($res ? " (Đơn #{$res->id})" : ''),
                    'time' => $pmt->created_at,
                    'type' => 'Thanh toán',
                    'status' => 'Thành công',
                    'badge' => 'gold',
                    'url' => $res ? route('admin.reservations.show', $res->id) : route('admin.reservations.index'),
                ]);
            }
        }

        if (Schema::hasTable('service_usages')) {
            $usages = ServiceUsage::with(['service', 'reservation.guest', 'room'])->latest('created_at')->take($perSourceLimit)->get();
            foreach ($usages as $usage) {
                $guestName = $usage->reservation?->guest?->name ?? 'Khách hàng';
                $svcName = $usage->service?->name ?? 'Dịch vụ';
                $items->push([
                    'actor' => $guestName,
                    'content' => "Thêm dịch vụ {$svcName} (" . number_format((float) $usage->total, 0, ',', '.') . 'đ)',
                    'time' => $usage->created_at,
                    'type' => 'Dịch vụ',
                    'status' => 'Ghi nhận',
                    'badge' => 'indigo',
                    'url' => $usage->reservation_id ? route('admin.reservations.show', $usage->reservation_id) : route('admin.reservations.index'),
                ]);
            }
        }

        if (Schema::hasTable('reviews')) {
            $reviews = Review::with('roomType')->latest('created_at')->take($perSourceLimit)->get();
            foreach ($reviews as $rev) {
                $items->push([
                    'actor' => $rev->guest_name,
                    'content' => "Đánh giá {$rev->rating}★ cho " . ($rev->roomType?->name ?? 'phòng khách sạn'),
                    'time' => $rev->created_at,
                    'type' => 'Đánh giá',
                    'status' => 'Đã duyệt',
                    'badge' => 'amber',
                    'url' => route('admin.reviews.index'),
                ]);
            }
        }

        $sorted = $items
            ->filter(fn (array $item) => $item['time'] !== null)
            ->sortByDesc(fn (array $item) => $item['time']->getTimestamp())
            ->values();

        if ($typeFilter !== null && $typeFilter !== '') {
            $sorted = $sorted->filter(fn (array $item) => $item['type'] === $typeFilter)->values();
        }

        return $sorted->take($limit);
    }

    /**
     * Build real-time operational warnings for topbar notifications and alert strip.
     *
     * @param  array{check_ins: Collection<int, Reservation>, check_outs: Collection<int, Reservation>}  $queues
     * @return array<int, array<string, mixed>>
     */
    private function buildAlerts(Carbon $now, array $queues): array
    {
        $alerts = [];

        $pendingCount = Reservation::where('status', 'Pending')->count();
        if ($pendingCount > 0) {
            $alerts[] = [
                'level' => 'warning',
                'icon' => 'clock-alert',
                'title' => "{$pendingCount} đơn đặt phòng đang chờ xác nhận",
                'desc' => 'Cần kiểm tra lịch phòng và xác nhận cho khách.',
                'url' => route('admin.reservations.index', ['status' => 'Pending']),
            ];
        }

        $dueCheckInCount = $queues['check_ins']->filter(function (Reservation $r) use ($now) {
            return $r->check_in_expected && $r->check_in_expected->lte($now->copy()->addHours(6));
        })->count();
        if ($dueCheckInCount > 0) {
            $alerts[] = [
                'level' => 'info',
                'icon' => 'log-in',
                'title' => "{$dueCheckInCount} khách sắp tới giờ check-in",
                'desc' => 'Trong vòng 6 giờ tới. Hãy đảm bảo phòng đã sạch sẽ.',
                'url' => '#checkin-checkout-section',
            ];
        }

        $dueCheckOutCount = $queues['check_outs']->filter(function (Reservation $r) use ($now) {
            return $r->check_out_expected && $r->check_out_expected->lte($now->copy()->addHours(4));
        })->count();
        if ($dueCheckOutCount > 0) {
            $alerts[] = [
                'level' => 'amber',
                'icon' => 'log-out',
                'title' => "{$dueCheckOutCount} phòng sắp hoặc đã tới giờ check-out",
                'desc' => 'Kiểm tra minibar/dịch vụ và làm thủ tục trả phòng.',
                'url' => '#checkin-checkout-section',
            ];
        }

        $unpaidInvoices = Invoice::whereIn('status', ['Unpaid', 'Partial'])
            ->whereHas('reservation', fn (Builder $q) => $q->whereNotIn('status', ['Canceled', 'No-show']))
            ->count();
        if ($unpaidInvoices > 0) {
            $alerts[] = [
                'level' => 'danger',
                'icon' => 'receipt',
                'title' => "{$unpaidInvoices} hóa đơn chưa thanh toán đủ",
                'desc' => 'Bao gồm các hóa đơn Unpaid hoặc đặt cọc một phần.',
                'url' => route('admin.reservations.index'),
            ];
        }

        if (Schema::hasTable('refund_requests')) {
            $pendingRefunds = RefundRequest::where('status', RefundRequest::STATUS_PENDING)->count();
            if ($pendingRefunds > 0) {
                $alerts[] = [
                    'level' => 'warning',
                    'icon' => 'rotate-ccw',
                    'title' => "{$pendingRefunds} yêu cầu hoàn tiền chờ duyệt",
                    'desc' => 'Khách hàng đang chờ xét duyệt hoàn tiền / hủy phòng.',
                    'url' => route('admin.refunds.index', ['status' => 'Pending']),
                ];
            }
        }

        return $alerts;
    }

    /**
     * Build aggregated customer portal metrics (payments, refund requests, and loyalty tiers).
     *
     * @return array<string, mixed>
     */
    private function buildCustomerPortalData(): array
    {
        RefundRequest::ensureTable();

        $pendingRefundsCount = Schema::hasTable('refund_requests')
            ? RefundRequest::where('status', RefundRequest::STATUS_PENDING)->count()
            : 0;
        $totalRefundedAmount = Schema::hasTable('refund_requests')
            ? (float) RefundRequest::query()
                ->whereIn('status', [RefundRequest::STATUS_APPROVED, RefundRequest::STATUS_COMPLETED])
                ->selectRaw('COALESCE(SUM(COALESCE(approved_amount, requested_amount)), 0) as total')
                ->value('total')
            : 0.0;

        $recentRefunds = Schema::hasTable('refund_requests')
            ? RefundRequest::with(['user', 'reservation.guest'])->latest()->take(5)->get()
            : collect();

        $paymentsCount = Schema::hasTable('payments') ? Payment::count() : 0;
        $totalPaidAmount = Schema::hasTable('payments') ? (float) Payment::sum('amount') : 0.0;
        $recentPayments = Schema::hasTable('payments')
            ? Payment::with(['invoice.reservation.guest'])->latest()->take(5)->get()
            : collect();

        $members = User::query()
            ->where('role', '!=', User::ROLE_ADMIN)
            ->latest()
            ->take(12)
            ->get()
            ->map(function (User $member): array {
                $loyalty = $member->getLoyaltyStats();

                return [
                    'id' => $member->id,
                    'name' => $member->name,
                    'email' => $member->email,
                    'phone' => $member->phone,
                    'bookings' => $loyalty['bookings'],
                    'points' => $loyalty['points'],
                    'wallet_balance' => (float) ($member->wallet_balance ?? 0),
                    'tier_name' => $loyalty['tier_name'],
                    'priority_label' => $loyalty['priority_label'],
                    'has_bank' => ! empty($member->bank_name) && ! empty($member->bank_account_number),
                    'bank_summary' => $member->bank_name && $member->masked_bank_account
                        ? $member->bank_name . ' (' . $member->masked_bank_account . ')'
                        : null,
                ];
            })
            ->sortByDesc('points')
            ->take(5)
            ->values();

        return [
            'pending_refunds_count' => $pendingRefundsCount,
            'total_refunded_amount' => $totalRefundedAmount,
            'recent_refunds' => $recentRefunds,
            'payments_count' => $paymentsCount,
            'total_paid_amount' => $totalPaidAmount,
            'recent_payments' => $recentPayments,
            'members_count' => User::where('role', '!=', User::ROLE_ADMIN)->count(),
            'linked_bank_count' => Schema::hasColumn('users', 'bank_account_number')
                ? User::where('role', '!=', User::ROLE_ADMIN)->whereNotNull('bank_account_number')->count()
                : 0,
            'top_members' => $members,
        ];
    }

    /**
     * Retrieve accurate connection metadata & table counts for active SQLite/MySQL DB.
     *
     * @return array<string, mixed>
     */
    public function getDatabaseOverviewData(): array
    {
        $driver = (string) config('database.default', 'sqlite');
        $connConfig = config("database.connections.{$driver}", []);

        $dbPathOrName = (string) ($connConfig['database'] ?? 'database.sqlite');
        $fileSizeText = null;
        if ($driver === 'sqlite' && file_exists($dbPathOrName)) {
            $bytes = (int) filesize($dbPathOrName);
            $fileSizeText = $bytes >= 1048576
                ? number_format($bytes / 1048576, 2) . ' MB'
                : number_format($bytes / 1024, 1) . ' KB';
        }

        $tables = [
            [
                'name' => 'users',
                'label' => 'Tài khoản người dùng',
                'icon' => 'users',
                'count' => User::count(),
                'manage_route' => route('admin.users.index'),
                'description' => 'Tài khoản Quản trị viên và Khách hàng đăng ký trên website.',
            ],
            [
                'name' => 'room_types',
                'label' => 'Hạng / Loại phòng',
                'icon' => 'building-2',
                'count' => RoomType::count(),
                'manage_route' => route('admin.room-types.index'),
                'description' => 'Thông tin loại phòng, giá ngày/tuần/tháng, tiện nghi và ảnh.',
            ],
            [
                'name' => 'rooms',
                'label' => 'Phòng vật lý',
                'icon' => 'door-open',
                'count' => Room::count(),
                'manage_route' => route('admin.rooms.index'),
                'description' => 'Số phòng cụ thể, tầng lầu và trạng thái Clean/Dirty/Occupied/OOO.',
            ],
            [
                'name' => 'guests',
                'label' => 'Hồ sơ khách hàng',
                'icon' => 'contact-round',
                'count' => Guest::count(),
                'manage_route' => route('admin.reservations.index'),
                'description' => 'Họ tên, SĐT, email, ghi chú của khách đặt phòng.',
            ],
            [
                'name' => 'reservations',
                'label' => 'Đơn đặt phòng',
                'icon' => 'calendar-check-2',
                'count' => Reservation::count(),
                'manage_route' => route('admin.reservations.index'),
                'description' => 'Toàn bộ đơn đặt, ngày giờ nhận/trả dự kiến và trạng thái.',
            ],
            [
                'name' => 'invoices',
                'label' => 'Hóa đơn thanh toán',
                'icon' => 'file-spreadsheet',
                'count' => Invoice::count(),
                'manage_route' => route('admin.reservations.index'),
                'description' => 'Tiền phòng, dịch vụ, giảm giá mã ưu đãi và tổng hóa đơn.',
            ],
            [
                'name' => 'payments',
                'label' => 'Giao dịch thanh toán',
                'icon' => 'credit-card',
                'count' => Payment::count(),
                'manage_route' => route('admin.refunds.index'),
                'description' => 'Lịch sử chuyển khoản VietQR, thẻ quốc tế và tiền cọc.',
            ],
            [
                'name' => 'refund_requests',
                'label' => 'Yêu cầu hoàn tiền',
                'icon' => 'rotate-ccw',
                'count' => Schema::hasTable('refund_requests') ? RefundRequest::count() : 0,
                'manage_route' => route('admin.refunds.index'),
                'description' => 'Danh sách yêu cầu hủy phòng & hoàn tiền từ khách hàng.',
            ],
            [
                'name' => 'services',
                'label' => 'Dịch vụ gia tăng',
                'icon' => 'concierge-bell',
                'count' => Schema::hasTable('services') ? Service::count() : 0,
                'manage_route' => null,
                'description' => 'Danh mục dịch vụ buffet, spa, đưa đón và đơn giá.',
            ],
            [
                'name' => 'service_usages',
                'label' => 'Đơn dùng dịch vụ',
                'icon' => 'shopping-bag',
                'count' => Schema::hasTable('service_usages') ? ServiceUsage::count() : 0,
                'manage_route' => route('admin.reservations.index'),
                'description' => 'Chi tiết dịch vụ khách chọn kèm theo từng đơn đặt phòng.',
            ],
            [
                'name' => 'reviews',
                'label' => 'Đánh giá & Bình luận',
                'icon' => 'star',
                'count' => Schema::hasTable('reviews') ? Review::count() : 0,
                'manage_route' => route('admin.reviews.index'),
                'description' => 'Số sao và nhận xét thực tế của khách về từng hạng phòng.',
            ],
            [
                'name' => 'media_files',
                'label' => 'Thư viện hình ảnh',
                'icon' => 'images',
                'count' => Schema::hasTable('media_files') ? MediaFile::count() : 0,
                'manage_route' => route('admin.media.index'),
                'description' => 'Kho ảnh phòng khách sạn, banner và media tải lên.',
            ],
            [
                'name' => 'notifications',
                'label' => 'Thông báo hệ thống',
                'icon' => 'bell',
                'count' => Schema::hasTable('notifications') ? Notification::count() : 0,
                'manage_route' => null,
                'description' => 'Thông báo đặt phòng và xác nhận thanh toán gửi tới người dùng.',
            ],
        ];

        $totalRows = array_sum(array_column($tables, 'count'));

        return [
            'driver' => $driver,
            'database' => $driver === 'sqlite' ? basename($dbPathOrName) : $dbPathOrName,
            'full_path' => $driver === 'sqlite' ? $dbPathOrName : null,
            'file_size' => $fileSizeText,
            'host' => (string) ($connConfig['host'] ?? ($driver === 'sqlite' ? 'Local File' : '127.0.0.1')),
            'port' => (string) ($connConfig['port'] ?? ($driver === 'sqlite' ? '-' : '3306')),
            'tables' => $tables,
            'table_count' => count($tables),
            'total_rows' => $totalRows,
        ];
    }

    /**
     * Build Gantt-style booking calendar data (rooms x dates) from live DB records.
     *
     * @return array<string, mixed>
     */
    public function getBookingCalendarData(Request $request): array
    {
        $tz = 'Asia/Ho_Chi_Minh';
        $today = Carbon::now($tz)->startOfDay();

        $daysCount = (int) $request->input('days', 14);
        if (! in_array($daysCount, [7, 14, 30], true)) {
            $daysCount = 14;
        }

        try {
            $startDate = $request->filled('start_date')
                ? Carbon::parse((string) $request->input('start_date'), $tz)->startOfDay()
                : $today->copy();
        } catch (\Throwable $e) {
            $startDate = $today->copy();
        }

        $endDate = $startDate->copy()->addDays($daysCount - 1)->endOfDay();

        $weekdayLabels = [
            0 => 'CN',
            1 => 'T2',
            2 => 'T3',
            3 => 'T4',
            4 => 'T5',
            5 => 'T6',
            6 => 'T7',
        ];

        $calendarDays = [];
        for ($i = 0; $i < $daysCount; $i++) {
            $day = $startDate->copy()->addDays($i);
            $calendarDays[] = [
                'date' => $day->format('Y-m-d'),
                'day_num' => $day->format('d'),
                'month_num' => $day->format('m'),
                'weekday' => $weekdayLabels[$day->dayOfWeek] ?? '',
                'is_today' => $day->isSameDay($today),
                'is_weekend' => $day->isWeekend(),
            ];
        }

        $roomTypeId = $request->filled('room_type_id') ? (int) $request->input('room_type_id') : null;
        $floorFilter = trim((string) $request->input('floor', ''));
        $search = trim((string) $request->input('search', ''));

        $roomsQuery = Room::with(['roomType'])->orderBy('room_number');

        if ($roomTypeId) {
            $roomsQuery->where('room_type_id', $roomTypeId);
        }

        if ($floorFilter !== '') {
            $roomsQuery->where('floor', $floorFilter);
        }

        if ($search !== '') {
            $numeric = ltrim($search, '#');
            $roomsQuery->where(function (Builder $q) use ($search, $numeric, $startDate, $endDate): void {
                $q->where('room_number', 'like', "%{$search}%")
                    ->orWhereHas('roomType', fn (Builder $rt) => $rt->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('reservationRooms', function (Builder $rr) use ($search, $numeric, $startDate, $endDate): void {
                        $rr->where('check_in_date', '<=', $endDate)
                            ->where('check_out_date', '>=', $startDate)
                            ->whereHas('reservation', function (Builder $res) use ($search, $numeric): void {
                                $res->whereNotIn('status', ['Canceled', 'No-show'])
                                    ->where(function (Builder $inner) use ($search, $numeric): void {
                                        if (is_numeric($numeric)) {
                                            $inner->orWhere('id', (int) $numeric);
                                        }
                                        $inner->orWhereHas('guest', function (Builder $g) use ($search): void {
                                            $g->where('name', 'like', "%{$search}%")
                                                ->orWhere('phone', 'like', "%{$search}%");
                                        });
                                    });
                            });
                    });
            });
        }

        $roomsPaginator = $roomsQuery->paginate(25)->withQueryString();
        $pageRoomIds = $roomsPaginator->getCollection()->pluck('id')->all();

        $linksByRoom = empty($pageRoomIds)
            ? collect()
            : ReservationRoom::with(['reservation.guest', 'reservation.invoices'])
                ->whereIn('room_id', $pageRoomIds)
                ->whereHas('reservation', fn (Builder $q) => $q->whereNotIn('status', ['Canceled', 'No-show']))
                ->where('check_in_date', '<=', $endDate)
                ->where('check_out_date', '>=', $startDate)
                ->orderBy('check_in_date')
                ->get()
                ->groupBy('room_id');

        $roomRows = $roomsPaginator->getCollection()->map(function (Room $room) use ($linksByRoom, $startDate, $daysCount, $tz): array {
            $links = $linksByRoom->get($room->id, collect());
            $laneEnds = [];
            $bars = [];

            foreach ($links as $link) {
                $res = $link->reservation;
                if (! $res || ! $link->check_in_date || ! $link->check_out_date) {
                    continue;
                }

                $inDay = Carbon::parse($link->check_in_date)->timezone($tz)->startOfDay();
                $outDay = Carbon::parse($link->check_out_date)->timezone($tz)->startOfDay();

                $rawStartCol = (int) $startDate->diffInDays($inDay, false);
                $rawEndColExclusive = (int) $startDate->diffInDays($outDay, false);

                if ($rawEndColExclusive <= $rawStartCol) {
                    $rawEndColExclusive = $rawStartCol + 1;
                }

                $clampedStart = max(0, $rawStartCol);
                $clampedEnd = min($daysCount, $rawEndColExclusive);
                $spanCols = max(1, $clampedEnd - $clampedStart);

                if ($clampedStart >= $daysCount) {
                    continue;
                }

                $assignedLane = 0;
                while (isset($laneEnds[$assignedLane]) && $laneEnds[$assignedLane] > $clampedStart) {
                    $assignedLane++;
                }
                $laneEnds[$assignedLane] = $clampedStart + $spanCols;

                $bars[] = [
                    'reservation_id' => $res->id,
                    'guest_name' => $res->guest?->name ?? 'Khách lẻ',
                    'guest_phone' => $res->guest?->phone ?? '',
                    'status' => $res->status,
                    'start_col' => $clampedStart,
                    'span_cols' => $spanCols,
                    'lane' => $assignedLane,
                    'clipped_left' => $rawStartCol < 0,
                    'clipped_right' => $rawEndColExclusive > $daysCount,
                    'check_in_label' => Carbon::parse($link->check_in_date)->timezone($tz)->format('H:i d/m'),
                    'check_out_label' => Carbon::parse($link->check_out_date)->timezone($tz)->format('H:i d/m'),
                    'url' => route('admin.reservations.show', $res->id),
                ];
            }

            $laneCount = max(1, count($laneEnds));

            return [
                'id' => $room->id,
                'room_number' => $room->room_number,
                'floor' => $room->floor ?: 'Tầng 1',
                'status' => $room->status,
                'room_type_name' => $room->roomType?->name ?? 'Chưa phân loại',
                'bars' => $bars,
                'lane_count' => $laneCount,
            ];
        });

        $overlappingLinksQuery = ReservationRoom::query()
            ->whereHas('reservation', fn (Builder $q) => $q->whereNotIn('status', ['Canceled', 'No-show']))
            ->where('check_in_date', '<=', $endDate)
            ->where('check_out_date', '>=', $startDate);

        $summary = [
            'total_filtered_rooms' => $roomsPaginator->total(),
            'booked_rooms_in_window' => (clone $overlappingLinksQuery)->distinct('room_id')->count('room_id'),
            'active_bookings_in_window' => (clone $overlappingLinksQuery)->distinct('reservation_id')->count('reservation_id'),
            'check_ins_in_window' => Reservation::whereNotIn('status', ['Canceled', 'No-show'])
                ->whereBetween('check_in_expected', [$startDate, $endDate])
                ->count(),
            'check_outs_in_window' => Reservation::whereNotIn('status', ['Canceled', 'No-show'])
                ->whereBetween('check_out_expected', [$startDate, $endDate])
                ->count(),
        ];

        $roomTypes = RoomType::orderBy('name')->get(['id', 'name']);
        $floors = Room::query()->whereNotNull('floor')->distinct()->orderBy('floor')->pluck('floor');

        return [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'daysCount' => $daysCount,
            'calendarDays' => $calendarDays,
            'roomsPaginator' => $roomsPaginator,
            'roomRows' => $roomRows,
            'summary' => $summary,
            'roomTypes' => $roomTypes,
            'floors' => $floors,
            'filters' => [
                'room_type_id' => $roomTypeId,
                'floor' => $floorFilter,
                'search' => $search,
                'start_date' => $startDate->format('Y-m-d'),
                'days' => $daysCount,
            ],
            'prevStartDate' => $startDate->copy()->subDays($daysCount)->format('Y-m-d'),
            'nextStartDate' => $startDate->copy()->addDays($daysCount)->format('Y-m-d'),
            'todayDate' => $today->format('Y-m-d'),
        ];
    }

    /**
     * Compute percentage change vs previous period.
     */
    private function computeDeltaPercent(float|int $current, float|int $previous): ?float
    {
        if ((float) $previous <= 0.0) {
            return (float) $current > 0.0 ? 100.0 : null;
        }

        return round((((float) $current - (float) $previous) / (float) $previous) * 100, 1);
    }
}
