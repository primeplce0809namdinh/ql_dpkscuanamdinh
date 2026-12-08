<x-admin-pms-layout
    title="Bảng Điều Khiển Quản Trị - Khách Sạn 3 Miền PMS"
    breadcrumb="Bảng Điều Khiển Quản Trị"
    :alerts="$alerts"
    :search-query="request('search', '')"
>
    <!-- TIÊU ĐỀ TỔNG QUAN & BỘ LỌC THỜI GIAN -->
    <section class="pms-card p-5 sm:p-6 bg-gradient-to-r from-[#09172e] via-[#10274c] to-[#173668] text-white border-0 shadow-lg">
        <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-5">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-400/15 border border-amber-400/30 text-amber-300 text-[11px] font-bold uppercase tracking-wider mb-2">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                    <span>Bảng Điều Khiển Quản Trị &bull; Hotel PMS</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight font-serif">
                    Xin chào, {{ Auth::user()->name }}!
                </h1>
                <p class="text-xs sm:text-sm text-blue-100/90 mt-1">
                    Chào mừng bạn đến với hệ thống quản lý Khách Sạn 3 Miền. Kỳ thống kê đang xem: <strong class="text-amber-300">{{ $range['label'] }}</strong>
                </p>
            </div>

            <!-- Bộ lọc thời gian + Xuất báo cáo -->
            <div class="flex flex-col gap-2.5 no-print">
                <div class="flex flex-wrap items-center gap-1.5 bg-white/10 p-1.5 rounded-2xl border border-white/15 backdrop-blur-sm">
                    @php
                        $periodPresets = [
                            'today' => 'Hôm nay',
                            '7d' => '7 ngày qua',
                            '30d' => '30 ngày qua',
                            'this_month' => 'Tháng này',
                            'last_month' => 'Tháng trước',
                        ];
                    @endphp
                    @foreach($periodPresets as $key => $label)
                        <a href="{{ route('admin.dashboard', array_merge(request()->only(['search', 'booking_status']), ['period' => $key])) }}"
                           onclick="showPmsSkeleton()"
                           class="px-3 py-1.5 rounded-xl text-xs font-semibold transition {{ $range['preset'] === $key ? 'bg-amber-400 text-slate-900 font-bold shadow' : 'text-blue-100 hover:bg-white/15' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                    <button type="button"
                            onclick="toggleCustomDateFilter()"
                            class="px-3 py-1.5 rounded-xl text-xs font-semibold transition {{ $range['preset'] === 'custom' ? 'bg-amber-400 text-slate-900 font-bold shadow' : 'text-blue-100 hover:bg-white/15' }}">
                        Tùy chỉnh ngày
                    </button>
                </div>

                <!-- Tùy chỉnh ngày (ẩn/hiện gọn) -->
                <form id="pms-custom-date-form" method="GET" action="{{ route('admin.dashboard') }}" class="{{ $range['preset'] === 'custom' ? 'flex' : 'hidden' }} flex-wrap items-center gap-2 bg-white/10 p-2 rounded-xl border border-white/15" onsubmit="showPmsSkeleton()">
                    <input type="hidden" name="period" value="custom">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="booking_status" value="{{ request('booking_status') }}">
                    <input type="date" name="start_date" value="{{ $range['start_input'] }}" class="px-2.5 py-1 rounded-lg bg-white text-slate-900 text-xs font-semibold">
                    <span class="text-xs text-blue-200">&rarr;</span>
                    <input type="date" name="end_date" value="{{ $range['end_input'] }}" class="px-2.5 py-1 rounded-lg bg-white text-slate-900 text-xs font-semibold">
                    <button type="submit" class="px-3 py-1 rounded-lg bg-amber-400 text-slate-900 text-xs font-bold">Áp dụng</button>
                </form>

                <div class="flex flex-wrap items-center justify-end gap-2">
                    <a href="{{ route('admin.dashboard.export', request()->only(['period', 'start_date', 'end_date', 'booking_status', 'search'])) }}"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-500/90 hover:bg-emerald-500 text-white text-xs font-bold transition shadow-sm">
                        <i data-lucide="file-spreadsheet" class="w-3.5 h-3.5"></i>
                        <span>Xuất Excel (CSV)</span>
                    </a>
                    <button type="button" onclick="window.print()"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/15 hover:bg-white/25 border border-white/25 text-white text-xs font-bold transition">
                        <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                        <span>In báo cáo PDF</span>
                    </button>
                    <button type="button" onclick="togglePmsAutoRefresh()" id="pms-autorefresh-btn"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-blue-100 text-xs font-semibold transition"
                            title="Tự động làm mới dữ liệu mỗi 60 giây">
                        <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
                        <span id="pms-autorefresh-text">Tự cập nhật: Tắt</span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- THAO TÁC NHANH (QUICK ACTIONS - CHỈ DẪN TỚI ROUTE THỰC TẾ) -->
    <section class="pms-card p-4 no-print">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="text-xs font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400 flex items-center gap-2">
                <i data-lucide="zap" class="w-4 h-4 text-amber-500"></i>
                <span>Thao tác nhanh</span>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('home') }}#rooms-section" target="_blank" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-blue-700 hover:bg-blue-800 text-white text-xs font-bold transition shadow-sm">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Tạo đặt phòng</span>
                </a>
                <a href="{{ route('admin.room-types.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-navy-900 hover:bg-navy-800 text-white text-xs font-bold transition shadow-sm">
                    <i data-lucide="building-2" class="w-3.5 h-3.5 text-amber-300"></i>
                    <span>+ Thêm loại phòng</span>
                </a>
                <a href="{{ route('admin.rooms.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-sm">
                    <i data-lucide="door-open" class="w-3.5 h-3.5"></i>
                    <span>+ Thêm phòng</span>
                </a>
                <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-100 text-xs font-bold transition">
                    <i data-lucide="users" class="w-3.5 h-3.5 text-indigo-600"></i>
                    <span>Khách hàng &amp; Tài khoản</span>
                </a>
                <a href="{{ route('admin.reservations.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-100 text-xs font-bold transition">
                    <i data-lucide="file-spreadsheet" class="w-3.5 h-3.5 text-amber-600"></i>
                    <span>Đơn đặt &amp; Hóa đơn</span>
                </a>
                <a href="{{ route('admin.refunds.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-100 text-xs font-bold transition">
                    <i data-lucide="rotate-ccw" class="w-3.5 h-3.5 text-rose-600"></i>
                    <span>Hoàn tiền &amp; Giao dịch</span>
                </a>
                <a href="{{ route('admin.database.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-amber-50 dark:bg-amber-500/20 border border-amber-200 dark:border-amber-500/30 hover:bg-amber-100 text-amber-900 dark:text-amber-200 text-xs font-bold transition">
                    <i data-lucide="database" class="w-3.5 h-3.5"></i>
                    <span>Quản trị Database</span>
                </a>
            </div>
        </div>
    </section>

    <!-- CẢNH BÁO VẬN HÀNH THỜI GIAN THỰC -->
    @if(!empty($alerts))
        <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3 no-print">
            @foreach($alerts as $alert)
                @php
                    $alColors = match ($alert['level']) {
                        'danger' => 'bg-rose-50 border-rose-200 text-rose-900 dark:bg-rose-950/40 dark:border-rose-800 dark:text-rose-200',
                        'warning' => 'bg-amber-50 border-amber-200 text-amber-900 dark:bg-amber-950/40 dark:border-amber-800 dark:text-amber-200',
                        'amber' => 'bg-orange-50 border-orange-200 text-orange-900 dark:bg-orange-950/40 dark:border-orange-800 dark:text-orange-200',
                        default => 'bg-blue-50 border-blue-200 text-blue-900 dark:bg-blue-950/40 dark:border-blue-800 dark:text-sky-200',
                    };
                @endphp
                <a href="{{ $alert['url'] }}" class="rounded-2xl border p-3.5 flex items-start gap-3 hover:shadow-md transition {{ $alColors }}">
                    <i data-lucide="{{ $alert['icon'] }}" class="w-4 h-4 mt-0.5 shrink-0"></i>
                    <div class="min-w-0">
                        <div class="text-xs font-extrabold">{{ $alert['title'] }}</div>
                        <div class="text-[11px] opacity-85 mt-0.5">{{ $alert['desc'] }}</div>
                    </div>
                </a>
            @endforeach
        </section>
    @endif

    <!-- SKELETON LOADING OVERLAY KHI LỌC DỮ LIỆU -->
    <div id="pms-skeleton-loader" class="hidden grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        @for($i = 0; $i < 5; $i++)
            <div class="pms-card p-5 space-y-3">
                <div class="h-3 w-24 rounded pms-skeleton"></div>
                <div class="h-8 w-16 rounded pms-skeleton"></div>
                <div class="h-2.5 w-32 rounded pms-skeleton"></div>
            </div>
        @endfor
    </div>

    <!-- NỘI DUNG CHÍNH CÁC MODULE -->
    <div id="pms-dashboard-modules" class="space-y-6">
        @include('admin.dashboard.partials.kpi-cards')
        @include('admin.dashboard.partials.charts')
        @include('admin.dashboard.partials.checkin-checkout-queues')
        @include('admin.dashboard.partials.room-status-grid')
        @include('admin.dashboard.partials.customer-portal-insights')
        @include('admin.dashboard.partials.recent-bookings-and-activities')
    </div>

    <script>
        function toggleCustomDateFilter() {
            const form = document.getElementById('pms-custom-date-form');
            if (!form) return;
            form.classList.toggle('hidden');
            form.classList.toggle('flex');
        }

        function showPmsSkeleton() {
            const loader = document.getElementById('pms-skeleton-loader');
            const modules = document.getElementById('pms-dashboard-modules');
            if (loader && modules) {
                loader.classList.remove('hidden');
                modules.style.opacity = '0.45';
            }
        }

        let pmsRefreshTimer = null;
        function syncAutoRefreshUi(enabled) {
            const textEl = document.getElementById('pms-autorefresh-text');
            const btn = document.getElementById('pms-autorefresh-btn');
            if (textEl) {
                textEl.textContent = enabled ? 'Tự cập nhật: Bật (60s)' : 'Tự cập nhật: Tắt';
            }
            if (btn) {
                btn.classList.toggle('bg-amber-400', enabled);
                btn.classList.toggle('text-slate-900', enabled);
            }
            if (pmsRefreshTimer) {
                clearInterval(pmsRefreshTimer);
                pmsRefreshTimer = null;
            }
            if (enabled) {
                pmsRefreshTimer = setInterval(() => window.location.reload(), 60000);
            }
        }

        function togglePmsAutoRefresh() {
            const next = localStorage.getItem('ks3m_pms_autorefresh') !== '1';
            localStorage.setItem('ks3m_pms_autorefresh', next ? '1' : '0');
            syncAutoRefreshUi(next);
        }

        document.addEventListener('DOMContentLoaded', function () {
            if (localStorage.getItem('ks3m_pms_autorefresh') === '1') {
                syncAutoRefreshUi(true);
            }
        });
    </script>
</x-admin-pms-layout>
