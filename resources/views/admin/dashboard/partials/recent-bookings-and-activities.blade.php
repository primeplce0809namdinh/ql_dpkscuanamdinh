<!-- BẢNG ĐẶT PHÒNG GẦN ĐÂY -->
<section id="recent-bookings-section" class="pms-card overflow-hidden scroll-mt-20">
    <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-800 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <div>
            <h2 class="text-base sm:text-lg font-extrabold text-slate-900 dark:text-white flex items-center gap-2">
                <i data-lucide="calendar-check-2" class="w-5 h-5 text-blue-700 dark:text-amber-300"></i>
                <span>Đơn Đặt Phòng Gần Đây</span>
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Tìm kiếm nhanh, lọc trạng thái và thao tác nghiệp vụ trực tiếp</p>
        </div>

        <form method="GET" action="{{ route('admin.dashboard') }}" class="flex flex-wrap items-center gap-2 no-print">
            <input type="hidden" name="period" value="{{ $range['preset'] }}">
            @if($range['preset'] === 'custom')
                <input type="hidden" name="start_date" value="{{ $range['start_input'] }}">
                <input type="hidden" name="end_date" value="{{ $range['end_input'] }}">
            @endif

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Mã đơn, tên, SĐT, phòng..."
                   class="px-3 py-1.5 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-800 dark:text-slate-100 w-44 sm:w-52">

            <select name="booking_status" class="px-3 py-1.5 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-800 dark:text-slate-100">
                <option value="">Tất cả trạng thái</option>
                <option value="Pending" {{ request('booking_status') === 'Pending' ? 'selected' : '' }}>Chờ xác nhận</option>
                <option value="Confirmed" {{ request('booking_status') === 'Confirmed' ? 'selected' : '' }}>Đã xác nhận</option>
                <option value="Checked-in" {{ request('booking_status') === 'Checked-in' ? 'selected' : '' }}>Đang lưu trú</option>
                <option value="Checked-out" {{ request('booking_status') === 'Checked-out' ? 'selected' : '' }}>Đã hoàn thành</option>
                <option value="Canceled" {{ request('booking_status') === 'Canceled' ? 'selected' : '' }}>Đã hủy</option>
            </select>

            <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-navy-900 hover:bg-navy-800 text-white text-xs font-bold transition">Lọc</button>
            @if(request()->hasAny(['search', 'booking_status']))
                <a href="{{ route('admin.dashboard', ['period' => $range['preset']]) }}" class="px-3 py-1.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs font-semibold text-slate-600 dark:text-slate-300">Đặt lại</a>
            @endif
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead class="bg-slate-50 dark:bg-slate-800/70 text-[11px] uppercase text-slate-500 dark:text-slate-400">
                <tr>
                    <th class="px-4 py-3 font-bold">Mã đặt phòng</th>
                    <th class="px-4 py-3 font-bold">Khách hàng &amp; SĐT</th>
                    <th class="px-4 py-3 font-bold">Loại phòng / Số phòng</th>
                    <th class="px-4 py-3 font-bold">Nhận phòng</th>
                    <th class="px-4 py-3 font-bold">Trả phòng</th>
                    <th class="px-4 py-3 font-bold text-center">Số khách</th>
                    <th class="px-4 py-3 font-bold text-right">Tổng tiền</th>
                    <th class="px-4 py-3 font-bold">Trạng thái</th>
                    <th class="px-4 py-3 font-bold text-right no-print">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse($recentBookings as $booking)
                    @php
                        $rr = $booking->reservationRooms->first();
                        $room = $rr?->room;
                        $roomType = $room?->roomType;
                        $invoice = $booking->invoices->first();
                        $totalPrice = (float) ($invoice?->gross_total ?? ($rr?->price ?? 0));
                        $statusMap = [
                            'Pending' => ['label' => 'Chờ xác nhận', 'cls' => 'bg-amber-100 text-amber-800'],
                            'Confirmed' => ['label' => 'Đã xác nhận', 'cls' => 'bg-blue-100 text-blue-800'],
                            'Checked-in' => ['label' => 'Đang lưu trú', 'cls' => 'bg-emerald-100 text-emerald-800'],
                            'Checked-out' => ['label' => 'Đã hoàn thành', 'cls' => 'bg-slate-200 text-slate-800'],
                            'Canceled' => ['label' => 'Đã hủy', 'cls' => 'bg-rose-100 text-rose-800'],
                            'No-show' => ['label' => 'Không đến', 'cls' => 'bg-rose-100 text-rose-800'],
                        ];
                        $stBadge = $statusMap[$booking->status] ?? ['label' => $booking->status, 'cls' => 'bg-slate-100 text-slate-700'];
                    @endphp
                    <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition">
                        <td class="px-4 py-3.5 whitespace-nowrap">
                            <a href="{{ route('admin.reservations.show', $booking->id) }}" class="font-extrabold text-blue-800 dark:text-amber-300 hover:underline">#{{ $booking->id }}</a>
                            <div class="text-[10px] text-slate-400">{{ $booking->source ?? 'Website' }}</div>
                        </td>
                        <td class="px-4 py-3.5">
                            <div class="font-bold text-slate-900 dark:text-white">{{ $booking->guest?->name ?? 'N/A' }}</div>
                            <div class="text-[11px] text-slate-500">{{ $booking->guest?->phone ?? 'Chưa có SĐT' }}</div>
                        </td>
                        <td class="px-4 py-3.5">
                            <div class="font-semibold text-slate-800 dark:text-slate-200">{{ $roomType?->name ?? 'N/A' }}</div>
                            <div class="text-[11px] text-blue-700 dark:text-sky-400 font-bold">{{ $room ? 'Phòng ' . $room->room_number : 'Chưa xếp phòng' }}</div>
                        </td>
                        <td class="px-4 py-3.5 whitespace-nowrap text-slate-600 dark:text-slate-300">
                            {{ $booking->check_in_expected?->timezone('Asia/Ho_Chi_Minh')->format('H:i d/m/Y') }}
                        </td>
                        <td class="px-4 py-3.5 whitespace-nowrap text-slate-600 dark:text-slate-300">
                            {{ $booking->check_out_expected?->timezone('Asia/Ho_Chi_Minh')->format('H:i d/m/Y') }}
                        </td>
                        <td class="px-4 py-3.5 text-center font-bold text-slate-700 dark:text-slate-200">
                            {{ $roomType?->capacity ?? 2 }}
                        </td>
                        <td class="px-4 py-3.5 text-right whitespace-nowrap">
                            <div class="font-extrabold text-slate-900 dark:text-white">{{ number_format($totalPrice, 0, ',', '.') }}đ</div>
                            @if($invoice && $invoice->discount > 0)
                                <div class="text-[10px] font-semibold text-emerald-600">-{{ number_format($invoice->discount, 0, ',', '.') }}đ</div>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 whitespace-nowrap">
                            <span class="px-2.5 py-1 rounded-full text-[10.5px] font-bold {{ $stBadge['cls'] }}">{{ $stBadge['label'] }}</span>
                        </td>
                        <td class="px-4 py-3.5 text-right whitespace-nowrap no-print">
                            <div class="inline-flex items-center gap-1">
                                <a href="{{ route('admin.reservations.show', $booking->id) }}" class="px-2 py-1 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 text-slate-700 dark:text-slate-200 font-semibold" title="Xem chi tiết & chỉnh sửa">Chi tiết</a>
                                @if($booking->status === 'Pending')
                                    <form method="POST" action="{{ route('admin.reservations.confirm', $booking->id) }}">
                                        @csrf
                                        <button type="submit" class="px-2 py-1 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-bold">Xác nhận</button>
                                    </form>
                                @elseif($booking->status === 'Confirmed')
                                    <form method="POST" action="{{ route('admin.reservations.check-in', $booking->id) }}">
                                        @csrf
                                        <button type="submit" class="px-2 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold">Check-in</button>
                                    </form>
                                @elseif($booking->status === 'Checked-in')
                                    <form method="POST" action="{{ route('admin.reservations.check-out', $booking->id) }}">
                                        @csrf
                                        <button type="submit" class="px-2 py-1 rounded-lg bg-purple-600 hover:bg-purple-700 text-white font-bold">Check-out</button>
                                    </form>
                                @endif
                                @if(in_array($booking->status, ['Pending', 'Confirmed']))
                                    <form method="POST" action="{{ route('admin.reservations.cancel', $booking->id) }}" onsubmit="return confirm('Xác nhận hủy đơn #{{ $booking->id }}?');">
                                        @csrf
                                        <button type="submit" class="px-2 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold">Hủy</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="px-6 py-10 text-center text-slate-400">
                            <i data-lucide="inbox" class="w-8 h-8 mx-auto mb-2 opacity-60"></i>
                            <div>Không tìm thấy đơn đặt phòng phù hợp trong dữ liệu.</div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($recentBookings->hasPages())
        <div class="px-5 py-3 border-t border-slate-100 dark:border-slate-800 no-print">
            {{ $recentBookings->links() }}
        </div>
    @endif
</section>

<!-- HOẠT ĐỘNG GẦN ĐÂY + CƠ SỞ DỮ LIỆU TRỰC TIẾP TRONG DASHBOARD -->
<section class="grid grid-cols-1 xl:grid-cols-12 gap-6">
    <!-- Nhật ký hoạt động -->
    <div id="recent-activities-section" class="pms-card p-5 xl:col-span-5 scroll-mt-20">
        <div class="flex items-center justify-between pb-3.5 mb-4 border-b border-slate-100 dark:border-slate-800">
            <div>
                <h3 class="text-sm font-extrabold text-slate-900 dark:text-white flex items-center gap-2">
                    <i data-lucide="history" class="w-4 h-4 text-purple-600 dark:text-amber-300"></i>
                    <span>Hoạt động gần đây</span>
                </h3>
                <p class="text-[11px] text-slate-500 dark:text-slate-400">Tổng hợp từ đơn đặt, thanh toán, dịch vụ &amp; đánh giá</p>
            </div>
        </div>

        <div class="space-y-3 max-h-[420px] overflow-y-auto pr-1">
            @forelse($activities as $act)
                <a href="{{ $act['url'] }}" class="flex items-start gap-3 p-3 rounded-xl bg-slate-50/80 dark:bg-slate-800/50 hover:bg-blue-50/70 dark:hover:bg-slate-800 transition">
                    <span class="w-2 h-2 rounded-full mt-1.5 shrink-0 bg-blue-600"></span>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[10.5px] font-bold uppercase tracking-wide text-blue-700 dark:text-amber-300">{{ $act['type'] }}</span>
                            <span class="text-[10px] text-slate-400 whitespace-nowrap">{{ $act['time']?->timezone('Asia/Ho_Chi_Minh')->locale('vi')->diffForHumans() }}</span>
                        </div>
                        <div class="text-xs font-semibold text-slate-800 dark:text-slate-100 mt-0.5">{{ $act['content'] }}</div>
                        <div class="text-[10.5px] text-slate-500 dark:text-slate-400 mt-0.5">Thực hiện: {{ $act['actor'] }} &bull; {{ $act['status'] }}</div>
                    </div>
                </a>
            @empty
                <div class="py-8 text-center text-xs text-slate-400">Chưa có hoạt động nào được ghi nhận.</div>
            @endforelse
        </div>
    </div>

    <!-- KẾT NỐI CƠ SỞ DỮ LIỆU TRỰC TIẾP TRONG DASHBOARD -->
    <div id="database-live-section" class="pms-card p-5 xl:col-span-7 scroll-mt-20">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3.5 mb-4 border-b border-slate-100 dark:border-slate-800">
            <div>
                <h3 class="text-sm font-extrabold text-slate-900 dark:text-white flex items-center gap-2">
                    <i data-lucide="database" class="w-4 h-4 text-emerald-600 dark:text-emerald-400"></i>
                    <span>Cơ sở dữ liệu trực tiếp (Live Database)</span>
                </h3>
                <p class="text-[11px] text-slate-500 dark:text-slate-400">
                    Driver: <strong>{{ strtoupper($database['driver']) }}</strong>
                    &bull; Nguồn: <span class="font-mono">{{ $database['database'] }}</span>
                    @if(!empty($database['file_size']))
                        ({{ $database['file_size'] }})
                    @endif
                    &bull; Tổng <strong>{{ number_format($database['total_rows']) }}</strong> bản ghi
                </p>
            </div>
            <a href="{{ route('admin.database.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-navy-900 hover:bg-navy-800 text-white text-xs font-bold shrink-0 no-print">
                <span>Mở trang Database</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            @foreach($database['tables'] as $tbl)
                <div class="p-3.5 rounded-xl border border-slate-200/80 dark:border-slate-700/80 bg-slate-50/70 dark:bg-slate-800/40 flex flex-col justify-between">
                    <div class="flex items-center justify-between gap-2">
                        <span class="inline-flex items-center gap-1.5 text-[11px] font-mono font-bold text-slate-700 dark:text-slate-200">
                            <i data-lucide="{{ $tbl['icon'] }}" class="w-3.5 h-3.5 text-blue-600 dark:text-amber-300"></i>
                            <span>{{ $tbl['name'] }}</span>
                        </span>
                        <span class="text-sm font-extrabold text-blue-900 dark:text-white">{{ number_format($tbl['count']) }}</span>
                    </div>
                    <div class="mt-2 flex items-center justify-between gap-2">
                        <span class="text-[11px] font-semibold text-slate-600 dark:text-slate-300 truncate">{{ $tbl['label'] }}</span>
                        @if($tbl['manage_route'])
                            <a href="{{ $tbl['manage_route'] }}" class="text-[10.5px] font-bold text-blue-700 dark:text-sky-400 hover:underline shrink-0">Quản lý &rarr;</a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
