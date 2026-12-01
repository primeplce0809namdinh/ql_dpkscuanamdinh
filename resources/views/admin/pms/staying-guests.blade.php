<x-admin-pms-layout title="Quản Lý Khách Lưu Trú - Khách Sạn 3 Miền PMS" breadcrumb="Quản Lý Khách Lưu Trú">
    <div class="pms-card p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <h1 class="font-bold text-xl sm:text-2xl text-slate-900 dark:text-white flex items-center gap-2">
                <i data-lucide="user-check" class="w-5 h-5 text-teal-600 dark:text-amber-300"></i>
                <span>Quản Lý Khách Lưu Trú Hiện Tại</span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">Theo dõi các đoàn khách đang ở (Checked-in), thông tin giấy tờ tùy thân, phòng lưu trú và lịch trả phòng</p>
        </div>
        <div class="flex items-center gap-2.5 flex-wrap">
            <a href="{{ route('admin.checkin-out.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 text-slate-700 dark:text-slate-200 text-xs font-bold transition">
                <i data-lucide="arrow-left-right" class="w-4 h-4"></i>
                <span>Check-in &amp; Check-out</span>
            </a>
            <a href="{{ route('admin.reservations.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-blue-900 hover:bg-blue-800 text-white text-xs font-bold transition">
                <i data-lucide="calendar-check-2" class="w-4 h-4"></i>
                <span>Tất cả đơn đặt phòng</span>
            </a>
        </div>
    </div>

    <!-- Thống kê nhanh khách đang lưu trú -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="pms-card p-4">
            <div class="text-xs font-semibold text-slate-500">Đoàn đang lưu trú</div>
            <div class="text-2xl font-extrabold text-teal-600 mt-1">{{ $summary['in_house_count'] }}</div>
        </div>
        <div class="pms-card p-4">
            <div class="text-xs font-semibold text-slate-500">Phòng đang có khách</div>
            <div class="text-2xl font-extrabold text-blue-700 dark:text-sky-400 mt-1">{{ $summary['occupied_rooms_count'] }}</div>
        </div>
        <div class="pms-card p-4">
            <div class="text-xs font-semibold text-slate-500">Dự kiến trả phòng hôm nay</div>
            <div class="text-2xl font-extrabold text-amber-600 mt-1">{{ $summary['due_out_today_count'] }}</div>
        </div>
        <div class="pms-card p-4">
            <div class="text-xs font-semibold text-slate-500">Chưa tất toán hóa đơn</div>
            <div class="text-2xl font-extrabold text-rose-600 mt-1">{{ $summary['unpaid_balance_count'] }}</div>
        </div>
    </div>

    <!-- Bộ lọc tìm kiếm & Danh sách khách đang lưu trú -->
    <div class="pms-card overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-sm sm:text-base font-extrabold text-slate-900 dark:text-white">Danh Sách Khách Đang Lưu Trú (In-house)</h2>
                <p class="text-[11px] text-slate-500">Sắp xếp ưu tiên theo thời gian dự kiến trả phòng gần nhất</p>
            </div>
            <form method="GET" action="{{ route('admin.staying-guests.index') }}" class="flex items-center gap-2">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Tên khách, SĐT, CCCD, số phòng..."
                       class="rounded-xl border border-slate-300 px-3 py-1.5 text-xs w-56 sm:w-64">
                <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-navy-900 text-white text-xs font-bold">Tìm kiếm</button>
                @if(request()->filled('search'))
                    <a href="{{ route('admin.staying-guests.index') }}" class="px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600">Đặt lại</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 dark:bg-slate-800 text-[11px] uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Mã đơn</th>
                        <th class="px-4 py-3">Khách lưu trú</th>
                        <th class="px-4 py-3">CCCD / Quốc tịch</th>
                        <th class="px-4 py-3">Phòng &amp; Hạng phòng</th>
                        <th class="px-4 py-3">Thời gian lưu trú</th>
                        <th class="px-4 py-3 text-right">Tổng tiền &amp; TT</th>
                        <th class="px-4 py-3 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($stayingGuests as $res)
                        @php
                            $rr = $res->reservationRooms->first();
                            $rm = $rr?->room;
                            $inv = $res->invoices->first();
                            $payStatus = $inv?->status ?? 'Unpaid';
                            $payBadge = $payStatus === 'Paid'
                                ? ['label' => 'Đã thanh toán', 'cls' => 'bg-emerald-100 text-emerald-800']
                                : ($payStatus === 'Partial'
                                    ? ['label' => 'Đã cọc một phần', 'cls' => 'bg-amber-100 text-amber-800']
                                    : ['label' => 'Chưa thanh toán', 'cls' => 'bg-rose-100 text-rose-800']);
                        @endphp
                        <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition">
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <a href="{{ route('admin.reservations.show', $res->id) }}" class="font-extrabold text-blue-800 dark:text-amber-300 hover:underline">#{{ $res->id }}</a>
                                <div class="text-[10px] text-slate-400">{{ $res->source ?? 'Website' }}</div>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="font-bold text-slate-900 dark:text-white">{{ $res->guest?->name ?? 'Khách hàng' }}</div>
                                <div class="text-[11px] text-slate-500">{{ $res->guest?->phone ?? 'Chưa có SĐT' }}</div>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="font-mono text-[11px] font-semibold text-slate-700 dark:text-slate-200">{{ $res->guest?->id_card ?: ($res->guest?->passport ?: 'Chưa cập nhật') }}</div>
                                <div class="text-[10.5px] text-slate-400">{{ $res->guest?->nationality ?? 'Việt Nam' }} &bull; {{ $res->guest?->loyalty_tier ?? 'Standard' }}</div>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="font-bold text-blue-700 dark:text-sky-400">{{ $rm ? 'Phòng ' . $rm->room_number : 'Chưa xếp phòng' }}</div>
                                <div class="text-[11px] text-slate-500">{{ $rm?->roomType?->name ?? 'N/A' }}</div>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-slate-600 dark:text-slate-300">
                                <div>Nhận: <strong>{{ $res->check_in_expected?->timezone('Asia/Ho_Chi_Minh')->format('H:i d/m/Y') }}</strong></div>
                                <div>Trả: <strong class="text-amber-700 dark:text-amber-300">{{ $res->check_out_expected?->timezone('Asia/Ho_Chi_Minh')->format('H:i d/m/Y') }}</strong></div>
                            </td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                <div class="font-extrabold text-slate-900 dark:text-white">{{ number_format((float) ($inv?->gross_total ?? ($rr?->price ?? 0)), 0, ',', '.') }}đ</div>
                                <span class="inline-block mt-1 px-2 py-0.5 rounded-full text-[10px] font-bold {{ $payBadge['cls'] }}">{{ $payBadge['label'] }}</span>
                            </td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('admin.reservations.show', $res->id) }}" class="px-2.5 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 text-slate-700 dark:text-slate-200 font-semibold">Hồ sơ đơn</a>
                                    <form method="POST" action="{{ route('admin.reservations.check-out', $res->id) }}">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-purple-600 hover:bg-purple-700 text-white font-bold">Check-out</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-slate-400">
                                Hiện tại không có khách nào đang ở trạng thái lưu trú (Checked-in).
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($stayingGuests->hasPages())
            <div class="px-5 py-3 border-t border-slate-100 dark:border-slate-800">{{ $stayingGuests->links() }}</div>
        @endif
    </div>
</x-admin-pms-layout>
