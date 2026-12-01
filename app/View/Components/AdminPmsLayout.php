<?php

namespace App\View\Components;

use App\Models\Invoice;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\Component;
use Illuminate\View\View;

class AdminPmsLayout extends Component
{
    /**
     * Create the admin PMS layout component instance.
     *
     * @param  array<int, array<string, mixed>>  $alerts
     */
    public function __construct(
        public string $title = 'Bảng Điều Khiển Quản Trị - Khách Sạn 3 Miền PMS',
        public string $breadcrumb = 'Bảng Điều Khiển Quản Trị',
        public array $alerts = [],
        public string $searchQuery = '',
    ) {
        if (empty($this->alerts)) {
            $this->alerts = $this->loadDefaultAlerts();
        }
    }

    /**
     * Load lightweight live PMS alerts for any admin page using this layout.
     *
     * @return array<int, array<string, mixed>>
     */
    private function loadDefaultAlerts(): array
    {
        $alerts = [];

        try {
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

            $now = Carbon::now('Asia/Ho_Chi_Minh');
            $dueCheckOutCount = Reservation::where('status', 'Checked-in')
                ->where('check_out_expected', '<=', $now->copy()->addHours(4))
                ->count();
            if ($dueCheckOutCount > 0) {
                $alerts[] = [
                    'level' => 'amber',
                    'icon' => 'log-out',
                    'title' => "{$dueCheckOutCount} phòng sắp hoặc đã tới giờ check-out",
                    'desc' => 'Kiểm tra dịch vụ và làm thủ tục trả phòng.',
                    'url' => route('admin.checkin-out.index'),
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
                    'url' => route('admin.services-invoices.index', ['invoice_status' => 'Unpaid']),
                ];
            }
        } catch (\Throwable $e) {
            // Keep layout rendering safely if tables are not yet migrated
        }

        return $alerts;
    }

    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        return view('layouts.admin-pms');
    }
}
