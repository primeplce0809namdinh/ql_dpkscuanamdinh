<section id="checkin-checkout-section" class="grid grid-cols-1 lg:grid-cols-2 gap-6 scroll-mt-20">
    <!-- KHÁCH SẮP NHẬN PHÒNG -->
    <div class="pms-card overflow-hidden flex flex-col">
        <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 flex items-center justify-center">
                    <i data-lucide="log-in" class="w-4 h-4"></i>
                </span>
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">Khách sắp nhận phòng (Check-in)</h3>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">Các đơn Pending / Confirmed chuẩn bị nhận phòng</p>
                </div>
            </div>
            <span class="text-xs font-extrabold px-2.5 py-1 rounded-full bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300">
                {{ $upcomingCheckIns->count() }} đơn
            </span>
        </div>

        <div class="divide-y divide-slate-100 dark:divide-slate-800 flex-1">
            @forelse($upcomingCheckIns as $ci)
                @php
                    $ciRoom = $ci->reservationRooms->first()?->room;
                @endphp
                <div class="px-5 py-3.5 flex items-center justify-between gap-3 hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="font-bold text-xs text-slate-900 dark:text-white">{{ $ci->guest?->name ?? 'Khách hàng' }}</span>
                            <a href="{{ route('admin.reservations.show', $ci->id) }}" class="text-[11px] font-mono font-bold text-blue-700 dark:text-sky-400 hover:underline">#{{ $ci->id }}</a>
                            <span class="text-[10.5px] font-bold px-2 py-0.5 rounded-full {{ $ci->status === 'Confirmed' ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $ci->status === 'Confirmed' ? 'Đã xác nhận' : 'Chờ xác nhận' }}
                            </span>
                        </div>
                        <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-1 flex items-center gap-3 flex-wrap">
                            <span>Phòng: <strong class="text-slate-700 dark:text-slate-200">{{ $ciRoom ? 'P.' . $ciRoom->room_number : 'Chưa xếp' }}</strong></span>
                            <span>Nhận: <strong>{{ $ci->check_in_expected?->timezone('Asia/Ho_Chi_Minh')->format('H:i - d/m/Y') }}</strong></span>
                        </div>
                    </div>

                    <div class="flex items-center gap-1.5 shrink-0 no-print">
                        @if($ci->status === 'Pending')
                            <form method="POST" action="{{ route('admin.reservations.confirm', $ci->id) }}">
                                @csrf
                                <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-[11px] font-bold transition">Xác nhận</button>
                            </form>
                        @endif
                        @if($ci->status === 'Confirmed')
                            <form method="POST" action="{{ route('admin.reservations.check-in', $ci->id) }}">
                                @csrf
                                <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold transition">Check-in</button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="px-5 py-10 text-center text-xs text-slate-400">
                    Không có khách nào sắp nhận phòng trong danh sách chờ.
                </div>
            @endforelse
        </div>
    </div>

    <!-- KHÁCH SẮP TRẢ PHÒNG -->
    <div class="pms-card overflow-hidden flex flex-col">
        <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 flex items-center justify-center">
                    <i data-lucide="log-out" class="w-4 h-4"></i>
                </span>
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">Khách sắp trả phòng (Check-out)</h3>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">Các phòng đang lưu trú (Checked-in) &amp; trạng thái thanh toán</p>
                </div>
            </div>
            <span class="text-xs font-extrabold px-2.5 py-1 rounded-full bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300">
                {{ $upcomingCheckOuts->count() }} phòng
            </span>
        </div>

        <div class="divide-y divide-slate-100 dark:divide-slate-800 flex-1">
            @forelse($upcomingCheckOuts as $co)
                @php
                    $coRoom = $co->reservationRooms->first()?->room;
                    $coInv = $co->invoices->first();
                    $payStatus = $coInv?->status ?? 'Unpaid';
                    $payBadge = $payStatus === 'Paid'
                        ? ['label' => 'Đã thanh toán', 'cls' => 'bg-emerald-100 text-emerald-800']
                        : ($payStatus === 'Partial'
                            ? ['label' => 'Đã cọc một phần', 'cls' => 'bg-amber-100 text-amber-800']
                            : ['label' => 'Chưa thanh toán', 'cls' => 'bg-rose-100 text-rose-800']);
                @endphp
                <div class="px-5 py-3.5 flex items-center justify-between gap-3 hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="font-bold text-xs text-slate-900 dark:text-white">{{ $co->guest?->name ?? 'Khách hàng' }}</span>
                            <a href="{{ route('admin.reservations.show', $co->id) }}" class="text-[11px] font-mono font-bold text-blue-700 dark:text-sky-400 hover:underline">#{{ $co->id }}</a>
                            <span class="text-[10.5px] font-bold px-2 py-0.5 rounded-full {{ $payBadge['cls'] }}">{{ $payBadge['label'] }}</span>
                        </div>
                        <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-1 flex items-center gap-3 flex-wrap">
                            <span>Phòng: <strong class="text-slate-700 dark:text-slate-200">{{ $coRoom ? 'P.' . $coRoom->room_number : 'N/A' }}</strong></span>
                            <span>Trả dự kiến: <strong>{{ $co->check_out_expected?->timezone('Asia/Ho_Chi_Minh')->format('H:i - d/m/Y') }}</strong></span>
                        </div>
                    </div>

                    <div class="flex items-center gap-1.5 shrink-0 no-print">
                        <a href="{{ route('admin.reservations.show', $co->id) }}" class="px-2.5 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 text-[11px] font-semibold hover:bg-slate-100 dark:hover:bg-slate-800">Hóa đơn</a>
                        <form method="POST" action="{{ route('admin.reservations.check-out', $co->id) }}" onsubmit="return confirm('Xác nhận trả phòng cho đơn #{{ $co->id }}?');">
                            @csrf
                            <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-purple-600 hover:bg-purple-700 text-white text-[11px] font-bold transition">Check-out</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="px-5 py-10 text-center text-xs text-slate-400">
                    Hiện chưa có khách nào đang lưu trú (Checked-in).
                </div>
            @endforelse
        </div>
    </div>
</section>
