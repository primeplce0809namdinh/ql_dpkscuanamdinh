<section id="overview-charts" class="space-y-5 scroll-mt-20">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-base sm:text-lg font-extrabold text-slate-900 dark:text-white flex items-center gap-2">
                <i data-lucide="bar-chart-3" class="w-5 h-5 text-blue-700 dark:text-amber-300"></i>
                <span>Phân tích Hoạt động &amp; Tài chính</span>
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Dữ liệu biểu đồ tổng hợp trực tiếp từ hóa đơn, phòng vật lý và đơn đặt phòng trong {{ $range['label'] }}</p>
        </div>

        <div class="inline-flex items-center bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl p-1 text-xs font-semibold shadow-sm no-print">
            <button type="button" id="rev-tab-daily" onclick="switchRevenueMode('daily')" class="rev-mode-btn px-3 py-1.5 rounded-lg bg-navy-900 text-white transition">Theo ngày</button>
            <button type="button" id="rev-tab-weekly" onclick="switchRevenueMode('weekly')" class="rev-mode-btn px-3 py-1.5 rounded-lg text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition">Theo tuần</button>
            <button type="button" id="rev-tab-monthly" onclick="switchRevenueMode('monthly')" class="rev-mode-btn px-3 py-1.5 rounded-lg text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition">Theo tháng</button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <!-- 1. BIỂU ĐỒ DOANH THU -->
        <div class="pms-card p-5 lg:col-span-7 flex flex-col justify-between">
            <div class="flex items-center justify-between gap-2 mb-3">
                <div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">1. Biểu đồ Doanh thu &amp; So sánh kỳ trước</h3>
                    <p id="rev-chart-subtitle" class="text-[11px] text-slate-500 dark:text-slate-400">So sánh từng ngày trong kỳ lọc với kỳ liền trước</p>
                </div>
                <span class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-amber-50 dark:bg-amber-500/20 text-amber-800 dark:text-amber-300 border border-amber-200 dark:border-amber-500/30">
                    Đơn vị: VNĐ
                </span>
            </div>
            <div class="relative h-64 sm:h-72 w-full">
                <canvas id="pmsRevenueChart"></canvas>
            </div>
        </div>

        <!-- 2. BIỂU ĐỒ TÌNH TRẠNG PHÒNG -->
        <div class="pms-card p-5 lg:col-span-5 flex flex-col justify-between">
            <div class="flex items-center justify-between gap-2 mb-3">
                <div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">2. Cơ cấu Tình trạng Phòng</h3>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">Tổng {{ $roomStatusSummary['total'] }} phòng vật lý đang quản lý</p>
                </div>
                <a href="#room-status-grid" class="text-xs font-bold text-blue-700 dark:text-sky-400 hover:underline">Xem sơ đồ &rarr;</a>
            </div>
            <div class="relative h-64 sm:h-72 w-full">
                <canvas id="pmsRoomStatusChart"></canvas>
            </div>
        </div>

        <!-- 3. BIỂU ĐỒ ĐẶT PHÒNG -->
        <div class="pms-card p-5 lg:col-span-6 flex flex-col justify-between">
            <div class="flex items-center justify-between gap-2 mb-3">
                <div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">3. Thống kê Trạng thái Đặt phòng</h3>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">Tổng lượt trong kỳ ({{ $range['label'] }}): <strong>{{ $charts['bookings']['total'] }}</strong> đơn</p>
                </div>
            </div>
            <div class="relative h-56 w-full">
                <canvas id="pmsBookingStatusChart"></canvas>
            </div>
        </div>

        <!-- 4. BIỂU ĐỒ NGUỒN ĐẶT PHÒNG -->
        <div class="pms-card p-5 lg:col-span-6 flex flex-col justify-between">
            <div class="flex items-center justify-between gap-2 mb-3">
                <div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">4. Cơ cấu Nguồn Đặt phòng</h3>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">Phân bổ từ Website, Đặt trực tiếp, Điện thoại và OTA</p>
                </div>
            </div>
            <div class="relative h-56 w-full">
                <canvas id="pmsBookingSourceChart"></canvas>
            </div>
        </div>
    </div>
</section>

<script>
    const pmsChartData = @json($charts);
    let pmsCharts = { revenue: null, roomStatus: null, bookings: null, sources: null };
    let currentRevenueMode = 'daily';

    function formatChartVnd(value) {
        return Number(value || 0).toLocaleString('vi-VN') + 'đ';
    }

    function getChartPalette() {
        const dark = document.documentElement.classList.contains('dark');
        return {
            text: dark ? '#cbd5e1' : '#475569',
            grid: dark ? 'rgba(148, 163, 184, 0.14)' : 'rgba(148, 163, 184, 0.22)',
        };
    }

    function buildRevenueChart(mode) {
        const ctx = document.getElementById('pmsRevenueChart');
        if (!ctx || typeof Chart === 'undefined') return;

        if (pmsCharts.revenue) {
            pmsCharts.revenue.destroy();
        }

        const palette = getChartPalette();
        const rev = pmsChartData.revenue[mode] || pmsChartData.revenue.daily;
        const datasets = [
            {
                label: 'Doanh thu kỳ này',
                data: rev.current || [],
                borderColor: '#1d4ed8',
                backgroundColor: 'rgba(37, 99, 235, 0.16)',
                borderWidth: 2.5,
                tension: 0.35,
                fill: true,
                pointRadius: 3.5,
                pointBackgroundColor: '#d4af37',
                pointBorderColor: '#1d4ed8',
            },
        ];

        if (Array.isArray(rev.previous)) {
            datasets.push({
                label: 'Kỳ trước (so sánh)',
                data: rev.previous,
                borderColor: '#d4af37',
                backgroundColor: 'transparent',
                borderDash: [5, 5],
                borderWidth: 2,
                tension: 0.35,
                pointRadius: 2.5,
            });
        }

        pmsCharts.revenue = new Chart(ctx, {
            type: 'line',
            data: {
                labels: rev.labels || [],
                datasets: datasets,
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { labels: { color: palette.text, font: { family: 'Montserrat', size: 11, weight: '600' } } },
                    tooltip: {
                        callbacks: {
                            label: (item) => `${item.dataset.label}: ${formatChartVnd(item.raw)}`,
                        },
                    },
                },
                scales: {
                    x: { ticks: { color: palette.text, font: { size: 11 } }, grid: { display: false } },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: palette.text,
                            font: { size: 11 },
                            callback: (val) => val >= 1000000 ? (val / 1000000).toFixed(1) + 'tr' : Number(val).toLocaleString('vi-VN'),
                        },
                        grid: { color: palette.grid },
                    },
                },
            },
        });
    }

    function buildSecondaryCharts() {
        if (typeof Chart === 'undefined') return;
        const palette = getChartPalette();

        const roomCtx = document.getElementById('pmsRoomStatusChart');
        if (roomCtx) {
            if (pmsCharts.roomStatus) pmsCharts.roomStatus.destroy();
            pmsCharts.roomStatus = new Chart(roomCtx, {
                type: 'doughnut',
                data: {
                    labels: pmsChartData.room_status.labels,
                    datasets: [{
                        data: pmsChartData.room_status.data,
                        backgroundColor: ['#10b981', '#2563eb', '#f97316', '#eab308', '#ef4444'],
                        borderWidth: 2,
                        borderColor: document.documentElement.classList.contains('dark') ? '#0f172a' : '#ffffff',
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '64%',
                    plugins: {
                        legend: { position: 'bottom', labels: { color: palette.text, boxWidth: 12, font: { family: 'Montserrat', size: 11, weight: '600' } } },
                    },
                },
            });
        }

        const bookingCtx = document.getElementById('pmsBookingStatusChart');
        if (bookingCtx) {
            if (pmsCharts.bookings) pmsCharts.bookings.destroy();
            pmsCharts.bookings = new Chart(bookingCtx, {
                type: 'bar',
                data: {
                    labels: pmsChartData.bookings.labels,
                    datasets: [{
                        label: 'Số đơn đặt phòng',
                        data: pmsChartData.bookings.data,
                        backgroundColor: ['#10b981', '#f59e0b', '#ef4444'],
                        borderRadius: 8,
                        barThickness: 36,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                    },
                    scales: {
                        x: { ticks: { color: palette.text, font: { size: 11, weight: '600' } }, grid: { display: false } },
                        y: { beginAtZero: true, ticks: { stepSize: 1, color: palette.text }, grid: { color: palette.grid } },
                    },
                },
            });
        }

        const sourceCtx = document.getElementById('pmsBookingSourceChart');
        if (sourceCtx) {
            if (pmsCharts.sources) pmsCharts.sources.destroy();
            pmsCharts.sources = new Chart(sourceCtx, {
                type: 'doughnut',
                data: {
                    labels: pmsChartData.sources.labels,
                    datasets: [{
                        data: pmsChartData.sources.data,
                        backgroundColor: ['#1d4ed8', '#d4af37', '#0ea5e9', '#8b5cf6'],
                        borderWidth: 2,
                        borderColor: document.documentElement.classList.contains('dark') ? '#0f172a' : '#ffffff',
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '58%',
                    plugins: {
                        legend: { position: 'right', labels: { color: palette.text, boxWidth: 12, font: { family: 'Montserrat', size: 11, weight: '600' } } },
                    },
                },
            });
        }
    }

    function switchRevenueMode(mode) {
        currentRevenueMode = mode;
        document.querySelectorAll('.rev-mode-btn').forEach(btn => {
            btn.classList.remove('bg-navy-900', 'text-white');
            btn.classList.add('text-slate-600', 'dark:text-slate-300');
        });
        const activeBtn = document.getElementById('rev-tab-' + mode);
        if (activeBtn) {
            activeBtn.classList.add('bg-navy-900', 'text-white');
            activeBtn.classList.remove('text-slate-600', 'dark:text-slate-300');
        }
        const subEl = document.getElementById('rev-chart-subtitle');
        if (subEl) {
            subEl.textContent = mode === 'daily'
                ? 'So sánh từng ngày trong kỳ lọc với kỳ liền trước'
                : (mode === 'weekly' ? 'Doanh thu thực tế 8 tuần gần nhất' : 'Doanh thu thực tế 6 tháng gần nhất');
        }
        buildRevenueChart(mode);
    }

    document.addEventListener('DOMContentLoaded', function () {
        buildRevenueChart('daily');
        buildSecondaryCharts();
    });

    window.addEventListener('pms-theme-changed', function () {
        buildRevenueChart(currentRevenueMode);
        buildSecondaryCharts();
    });
</script>
