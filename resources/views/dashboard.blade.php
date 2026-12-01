<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4 flex-wrap">
            <div>
                <h2 class="font-bold text-xl text-gray-800 leading-tight flex items-center gap-2">
                    <i class="fa-solid fa-hotel text-blue-800"></i>
                    <span>{{ __('Tổng Quan Tài Khoản Thành Viên') }}</span>
                </h2>
                <p class="text-xs text-gray-500 mt-0.5">Khách Sạn 3 Miền &bull; Quản lý đặt phòng &amp; hồ sơ lưu trú</p>
            </div>
            <a href="{{ route('home') }}" class="text-sm font-semibold text-blue-800 hover:underline inline-flex items-center gap-1.5">
                <i class="fa-solid fa-arrow-left text-xs"></i>
                <span>Về trang đặt phòng</span>
            </a>
        </div>
    </x-slot>

    @php
        $user = Auth::user();
        $myBookingsCount = 0;
        $activeBookingsCount = 0;
        try {
            $myQuery = \App\Models\Reservation::query()->where(function ($q) use ($user) {
                if (\Illuminate\Support\Facades\Schema::hasColumn('reservations', 'user_id')) {
                    $q->where('user_id', $user->id);
                }
                $q->orWhereHas('guest', function ($g) use ($user) {
                    $g->where('email', $user->email);
                });
            });
            $myBookingsCount = (clone $myQuery)->count();
            $activeBookingsCount = (clone $myQuery)->whereIn('status', ['Pending', 'Confirmed', 'Checked-in'])->count();
        } catch (\Throwable $e) {
            //
        }
    @endphp

    <div class="py-10 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="bg-gradient-to-r from-[#09172e] via-[#10274c] to-[#1d4ed8] text-white rounded-2xl p-6 sm:p-8 shadow-lg flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <span class="inline-flex items-center gap-1.5 bg-amber-400/20 text-amber-300 border border-amber-300/40 text-xs font-bold px-3 py-1 rounded-full mb-2">
                        <i class="fa-solid fa-crown"></i> Thành viên Khách Sạn 3 Miền
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold">Xin chào, {{ $user->name }}!</h1>
                    <p class="text-sm text-blue-100 mt-1">Chào mừng bạn quay trở lại hệ thống đặt phòng Khách Sạn 3 Miền.</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('home') }}#rooms-section" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-900 font-bold text-xs uppercase tracking-wider shadow transition">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <span>Tìm &amp; Đặt phòng mới</span>
                    </a>
                    <a href="{{ route('my.bookings') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 border border-white/30 text-white font-bold text-xs uppercase tracking-wider transition">
                        <i class="fa-solid fa-suitcase-rolling"></i>
                        <span>Đặt chỗ của tôi</span>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm flex items-center justify-between">
                    <div>
                        <div class="text-xs font-semibold text-slate-500">Tổng đơn đặt phòng</div>
                        <div class="text-3xl font-extrabold text-slate-900 mt-1">{{ $myBookingsCount }}</div>
                        <a href="{{ route('my.bookings') }}" class="text-xs font-bold text-blue-700 hover:underline mt-2 inline-block">Xem lịch sử &rarr;</a>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm flex items-center justify-between">
                    <div>
                        <div class="text-xs font-semibold text-slate-500">Đơn đang xử lý / lưu trú</div>
                        <div class="text-3xl font-extrabold text-emerald-700 mt-1">{{ $activeBookingsCount }}</div>
                        <span class="text-xs text-slate-400 mt-2 inline-block">Pending, Confirmed, Checked-in</span>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-bed"></i>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm flex items-center justify-between">
                    <div>
                        <div class="text-xs font-semibold text-slate-500">Hoàn thiện hồ sơ cá nhân</div>
                        <div class="text-3xl font-extrabold text-amber-600 mt-1">{{ $user->profile_completion }}%</div>
                        <a href="{{ route('profile.edit') }}" class="text-xs font-bold text-blue-700 hover:underline mt-2 inline-block">Cập nhật CCCD, Địa chỉ &amp; Thẻ &rarr;</a>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-user-gear"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
