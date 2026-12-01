<x-admin-pms-layout title="Sơ Đồ Tình Trạng Phòng - Khách Sạn 3 Miền PMS" breadcrumb="Sơ Đồ Tình Trạng Phòng">
    <div class="pms-card p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-bold text-xl sm:text-2xl text-slate-900 dark:text-white flex items-center gap-2">
                <i data-lucide="grid-2x2" class="w-5 h-5 text-amber-500"></i>
                <span>Sơ Đồ Tình Trạng Phòng Khách Sạn</span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">Theo dõi trạng thái buồng phòng theo thời gian thực và cập nhật nhanh Clean / Occupied / Dirty / OOO</p>
        </div>
        <div class="flex items-center gap-2.5 flex-wrap">
            <a href="{{ route('admin.rooms.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Thêm phòng mới</span>
            </a>
            <a href="{{ route('admin.room-types.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-blue-900 hover:bg-blue-800 text-white text-xs font-bold transition">
                <i data-lucide="building-2" class="w-4 h-4"></i>
                <span>Quản lý hạng phòng</span>
            </a>
        </div>
    </div>

    @include('admin.dashboard.partials.room-status-grid')
</x-admin-pms-layout>
