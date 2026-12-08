<x-admin-pms-layout
    title="Lịch Đặt Phòng (Gantt Calendar) - Khách Sạn 3 Miền PMS"
    breadcrumb="Lịch Đặt Phòng"
>
    @php
        $colWidth = $daysCount === 30 ? 58 : ($daysCount === 7 ? 110 : 76);
        $timelineWidth = $daysCount * $colWidth;
        $baseQuery = array_filter([
            'room_type_id' => $filters['room_type_id'],
            'floor' => $filters['floor'],
            'search' => $filters['search'],
            'days' => $filters['days'],
        ], static fn ($v): bool => $v !== null && $v !== '');
    @endphp

    <!-- Tiêu đề & Điều hướng thời gian -->
    <div class="pms-card p-5 flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <div>
            <h1 class="font-bold text-xl sm:text-2xl text-slate-900 dark:text-white flex items-center gap-2">
                <i data-lucide="calendar-range" class="w-5 h-5 text-violet-600 dark:text-amber-300"></i>
                <span>Lịch Đặt Phòng Theo Thời Gian (Gantt Calendar)</span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
                Kỳ hiển thị: <strong class="text-slate-800 dark:text-white">{{ $startDate->format('d/m/Y') }}</strong> &rarr; <strong class="text-slate-800 dark:text-white">{{ $endDate->format('d/m/Y') }}</strong> ({{ $daysCount }} ngày)
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.booking-calendar.index', array_merge($baseQuery, ['start_date' => $prevStartDate])) }}"
               class="inline-flex items-center gap-1 px-3 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 text-slate-700 dark:text-slate-200 text-xs font-bold transition">
                <i data-lucide="chevron-left" class="w-4 h-4"></i>
                <span>Kỳ trước</span>
            </a>

            <a href="{{ route('admin.booking-calendar.index', array_merge($baseQuery, ['start_date' => $todayDate])) }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-900 text-xs font-extrabold transition shadow-sm">
                <i data-lucide="calendar-check" class="w-3.5 h-3.5"></i>
                <span>Hôm nay</span>
            </a>

            <a href="{{ route('admin.booking-calendar.index', array_merge($baseQuery, ['start_date' => $nextStartDate])) }}"
               class="inline-flex items-center gap-1 px-3 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 text-slate-700 dark:text-slate-200 text-xs font-bold transition">
                <span>Kỳ sau</span>
                <i data-lucide="chevron-right" class="w-4 h-4"></i>
            </a>

            <div class="inline-flex rounded-xl bg-slate-100 dark:bg-slate-800 p-1">
                @foreach([7 => '7 ngày', 14 => '14 ngày', 30 => '30 ngày'] as $dVal => $dLabel)
                    <a href="{{ route('admin.booking-calendar.index', array_merge($baseQuery, ['start_date' => $filters['start_date'], 'days' => $dVal])) }}"
                       class="px-2.5 py-1 rounded-lg text-xs font-bold transition {{ $daysCount === $dVal ? 'bg-navy-900 text-white shadow-sm' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900' }}">
                        {{ $dLabel }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- KPI Tóm tắt kỳ lịch -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="pms-card p-4">
            <div class="text-xs font-semibold text-slate-500">Phòng theo bộ lọc</div>
            <div class="text-2xl font-extrabold text-slate-900 dark:text-white mt-1">{{ number_format($summary['total_filtered_rooms']) }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Phòng có lịch trong kỳ: {{ number_format($summary['booked_rooms_in_window']) }}</div>
        </div>
        <div class="pms-card p-4">
            <div class="text-xs font-semibold text-slate-500">Đơn đang chạy trong kỳ</div>
            <div class="text-2xl font-extrabold text-blue-700 dark:text-sky-300 mt-1">{{ number_format($summary['active_bookings_in_window']) }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Không tính đơn đã hủy / No-show</div>
        </div>
        <div class="pms-card p-4">
            <div class="text-xs font-semibold text-slate-500">Lượt Check-in trong kỳ</div>
            <div class="text-2xl font-extrabold text-emerald-600 mt-1">{{ number_format($summary['check_ins_in_window']) }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Theo ngày nhận phòng dự kiến</div>
        </div>
        <div class="pms-card p-4">
            <div class="text-xs font-semibold text-slate-500">Lượt Check-out trong kỳ</div>
            <div class="text-2xl font-extrabold text-amber-600 mt-1">{{ number_format($summary['check_outs_in_window']) }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Theo ngày trả phòng dự kiến</div>
        </div>
    </div>

    <!-- Bộ lọc phòng & Chú giải trạng thái -->
    <div class="pms-card p-4 space-y-3">
        <form method="GET" action="{{ route('admin.booking-calendar.index') }}" class="flex flex-wrap items-center gap-2.5 text-xs">
            <input type="hidden" name="days" value="{{ $daysCount }}">

            <div class="flex items-center gap-1.5">
                <label for="cal_start_date" class="font-bold text-slate-600 dark:text-slate-300">Từ ngày:</label>
                <input id="cal_start_date" type="date" name="start_date" value="{{ $filters['start_date'] }}" class="rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-800 px-3 py-1.5 text-xs font-semibold">
            </div>

            <select name="room_type_id" class="rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-800 px-3 py-1.5 text-xs max-w-[230px]">
                <option value="">Tất cả hạng phòng</option>
                @foreach($roomTypes as $rt)
                    <option value="{{ $rt->id }}" {{ (int) $filters['room_type_id'] === $rt->id ? 'selected' : '' }}>{{ $rt->name }}</option>
                @endforeach
            </select>

            <select name="floor" class="rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-800 px-3 py-1.5 text-xs">
                <option value="">Tất cả tầng</option>
                @foreach($floors as $fl)
                    <option value="{{ $fl }}" {{ $filters['floor'] === $fl ? 'selected' : '' }}>{{ $fl }}</option>
                @endforeach
            </select>

            <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Tìm số phòng, khách, SĐT, #mã đơn..." class="rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-800 px-3 py-1.5 text-xs w-56">

            <button type="submit" class="px-4 py-1.5 rounded-xl bg-navy-900 hover:bg-navy-800 text-white font-bold transition">Xem lịch</button>

            @if(!empty($filters['room_type_id']) || $filters['floor'] !== '' || $filters['search'] !== '')
                <a href="{{ route('admin.booking-calendar.index', ['start_date' => $filters['start_date'], 'days' => $daysCount]) }}" class="px-3 py-1.5 rounded-xl border border-slate-200 dark:border-slate-700 font-semibold text-slate-600 dark:text-slate-300">Đặt lại</a>
            @endif
        </form>

        <div class="flex flex-wrap items-center gap-4 pt-2 border-t border-slate-100 dark:border-slate-800 text-[11px] font-semibold text-slate-600 dark:text-slate-300">
            <span class="uppercase tracking-wider text-slate-400">Chú giải thanh lịch:</span>
            <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-amber-400 inline-block"></span> Chờ xác nhận (Pending)</span>
            <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-blue-600 inline-block"></span> Đã xác nhận (Confirmed)</span>
            <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-emerald-600 inline-block"></span> Đang lưu trú (Checked-in)</span>
            <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-slate-500 inline-block"></span> Đã trả phòng (Checked-out)</span>
        </div>
    </div>

    <!-- Bảng Lịch Gantt (Phòng x Ngày) -->
    <div class="pms-card overflow-hidden">
        <div class="overflow-x-auto">
            <div style="min-width: {{ 230 + $timelineWidth }}px;">
                <!-- Hàng tiêu đề Ngày -->
                <div class="flex border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/90 sticky top-0 z-20">
                    <div class="w-[230px] shrink-0 px-4 py-3 font-extrabold text-xs uppercase tracking-wider text-slate-600 dark:text-slate-300 border-r border-slate-200 dark:border-slate-700 sticky left-0 bg-slate-50 dark:bg-slate-800 z-30 flex items-center justify-between">
                        <span>Phòng / Hạng phòng</span>
                        <span class="text-[10px] font-semibold text-slate-400">{{ $roomsPaginator->firstItem() ?? 0 }}–{{ $roomsPaginator->lastItem() ?? 0 }}</span>
                    </div>

                    <div class="flex" style="width: {{ $timelineWidth }}px;">
                        @foreach($calendarDays as $day)
                            <div style="width: {{ $colWidth }}px;"
                                 class="shrink-0 py-2 text-center border-r border-slate-200/70 dark:border-slate-700/70 {{ $day['is_today'] ? 'bg-blue-600 text-white' : ($day['is_weekend'] ? 'bg-amber-50/70 dark:bg-slate-800/60 text-slate-700 dark:text-slate-200' : 'text-slate-600 dark:text-slate-300') }}">
                                <div class="text-[10px] font-bold uppercase opacity-85">{{ $day['weekday'] }}</div>
                                <div class="text-xs font-extrabold">{{ $day['day_num'] }}/{{ $day['month_num'] }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Các hàng Phòng -->
                @forelse($roomRows as $row)
                    @php
                        $rowHeight = max(54, ($row['lane_count'] * 34) + 14);
                        $dotClass = match ($row['status']) {
                            'Occupied' => 'bg-blue-500',
                            'Dirty' => 'bg-amber-500',
                            'OOO' => 'bg-rose-500',
                            default => 'bg-emerald-500',
                        };
                    @endphp
                    <div class="flex border-b border-slate-100 dark:border-slate-800 hover:bg-slate-50/60 dark:hover:bg-slate-800/30 transition" style="min-height: {{ $rowHeight }}px;">
                        <!-- Cột Phòng cố định bên trái -->
                        <div class="w-[230px] shrink-0 px-4 py-2.5 border-r border-slate-200 dark:border-slate-700 sticky left-0 bg-white dark:bg-slate-900 z-10 flex flex-col justify-center">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-extrabold text-xs text-slate-900 dark:text-white inline-flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full {{ $dotClass }}"></span>
                                    <span>Phòng {{ $row['room_number'] }}</span>
                                </span>
                                <span class="text-[10px] font-semibold text-slate-400">{{ $row['floor'] }}</span>
                            </div>
                            <div class="text-[11px] text-slate-500 dark:text-slate-400 truncate mt-0.5" title="{{ $row['room_type_name'] }}">
                                {{ $row['room_type_name'] }}
                            </div>
                        </div>

                        <!-- Vùng thanh Gantt -->
                        <div class="relative shrink-0" style="width: {{ $timelineWidth }}px; min-height: {{ $rowHeight }}px;">
                            <!-- Lưới nền theo ngày -->
                            <div class="absolute inset-0 flex pointer-events-none">
                                @foreach($calendarDays as $day)
                                    <div style="width: {{ $colWidth }}px;"
                                         class="h-full shrink-0 border-r border-slate-100 dark:border-slate-800 {{ $day['is_today'] ? 'bg-blue-50/50 dark:bg-blue-950/20' : ($day['is_weekend'] ? 'bg-slate-50/60 dark:bg-slate-800/20' : '') }}">
                                    </div>
                                @endforeach
                            </div>

                            <!-- Các thanh đơn đặt phòng -->
                            @foreach($row['bars'] as $bar)
                                @php
                                    $barStyle = match ($bar['status']) {
                                        'Pending' => 'bg-amber-400 hover:bg-amber-300 text-slate-900 border-amber-500',
                                        'Confirmed' => 'bg-blue-600 hover:bg-blue-500 text-white border-blue-700',
                                        'Checked-in' => 'bg-emerald-600 hover:bg-emerald-500 text-white border-emerald-700',
                                        default => 'bg-slate-500 hover:bg-slate-400 text-white border-slate-600',
                                    };
                                    $leftPx = ($bar['start_col'] * $colWidth) + 3;
                                    $widthPx = max(36, ($bar['span_cols'] * $colWidth) - 6);
                                    $topPx = 7 + ($bar['lane'] * 34);
                                @endphp
                                <a href="{{ $bar['url'] }}"
                                   style="left: {{ $leftPx }}px; width: {{ $widthPx }}px; top: {{ $topPx }}px; height: 28px;"
                                   title="#{{ $bar['reservation_id'] }} • {{ $bar['guest_name'] }} ({{ $bar['status'] }}) | Nhận: {{ $bar['check_in_label'] }} → Trả: {{ $bar['check_out_label'] }}"
                                   class="absolute rounded-lg border px-2 flex items-center gap-1 text-[11px] font-bold shadow-sm transition truncate z-10 {{ $barStyle }}">
                                    @if($bar['clipped_left'])
                                        <span class="opacity-80">&larr;</span>
                                    @endif
                                    <span class="truncate">#{{ $bar['reservation_id'] }} {{ $bar['guest_name'] }}</span>
                                    @if($bar['clipped_right'])
                                        <span class="ml-auto opacity-80">&rarr;</span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <div class="p-10 text-center text-sm text-slate-400">
                        Không tìm thấy phòng phù hợp với bộ lọc hiện tại.
                    </div>
                @endforelse
            </div>
        </div>

        @if($roomsPaginator->hasPages())
            <div class="px-5 py-4 border-t border-slate-100 dark:border-slate-800">
                {{ $roomsPaginator->links() }}
            </div>
        @endif
    </div>
</x-admin-pms-layout>
