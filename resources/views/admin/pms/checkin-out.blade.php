<x-admin-pms-layout title="Check-in & Check-out - Khách Sạn 3 Miền PMS" breadcrumb="Check-in & Check-out">
    <div class="pms-card p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-bold text-xl sm:text-2xl text-slate-900 dark:text-white flex items-center gap-2">
                <i data-lucide="arrow-left-right" class="w-5 h-5 text-sky-600 dark:text-amber-300"></i>
                <span>Quản Lý Check-in &amp; Check-out</span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">Theo dõi hàng đợi khách sắp nhận phòng, khách sắp trả phòng và xử lý nhanh tại quầy</p>
        </div>
        <div class="flex items-center gap-2.5 flex-wrap">
            <a href="{{ route('admin.reservations.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-blue-900 hover:bg-blue-800 text-white text-xs font-bold transition">
                <i data-lucide="calendar-check-2" class="w-4 h-4"></i>
                <span>Tất cả đơn đặt phòng</span>
            </a>
        </div>
    </div>

    @include('admin.dashboard.partials.checkin-checkout-queues')
</x-admin-pms-layout>
