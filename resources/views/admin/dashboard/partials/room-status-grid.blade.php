@php
    $statePalette = [
        'available' => [
            'card' => 'bg-emerald-50/80 border-emerald-200 hover:border-emerald-400 dark:bg-emerald-950/40 dark:border-emerald-800',
            'badge' => 'bg-emerald-600 text-white',
            'dot' => 'bg-emerald-500',
        ],
        'occupied' => [
            'card' => 'bg-blue-50/85 border-blue-200 hover:border-blue-400 dark:bg-blue-950/45 dark:border-blue-800',
            'badge' => 'bg-blue-600 text-white',
            'dot' => 'bg-blue-500',
        ],
        'reserved' => [
            'card' => 'bg-orange-50/85 border-orange-200 hover:border-orange-400 dark:bg-orange-950/45 dark:border-orange-800',
            'badge' => 'bg-orange-500 text-white',
            'dot' => 'bg-orange-500',
        ],
        'dirty' => [
            'card' => 'bg-amber-50/85 border-amber-200 hover:border-amber-400 dark:bg-amber-950/45 dark:border-amber-800',
            'badge' => 'bg-amber-500 text-slate-900',
            'dot' => 'bg-amber-400',
        ],
        'ooo' => [
            'card' => 'bg-rose-50/85 border-rose-200 hover:border-rose-400 dark:bg-rose-950/45 dark:border-rose-800',
            'badge' => 'bg-rose-600 text-white',
            'dot' => 'bg-rose-500',
        ],
    ];
@endphp

<section id="room-status-grid" class="pms-card p-5 sm:p-6 scroll-mt-20">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-slate-100 dark:border-slate-800">
        <div>
            <h2 class="text-base sm:text-lg font-extrabold text-slate-900 dark:text-white flex items-center gap-2">
                <i data-lucide="grid-2x2" class="w-5 h-5 text-blue-700 dark:text-amber-300"></i>
                <span>Sơ đồ Tình trạng Phòng Trực quan</span>
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Nhấn vào từng thẻ phòng để xem chi tiết khách lưu trú hoặc đổi trạng thái buồng phòng ngay</p>
        </div>

        <!-- Bộ lọc 5 trạng thái -->
        <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
            <button type="button" onclick="filterPmsRoomGrid('all', this)" class="room-grid-filter-btn px-3 py-1.5 rounded-xl bg-navy-900 text-white transition">
                Tất cả ({{ $roomStatusSummary['total'] }})
            </button>
            <button type="button" onclick="filterPmsRoomGrid('available', this)" class="room-grid-filter-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-50 text-emerald-800 border border-emerald-200 dark:bg-emerald-950/50 dark:text-emerald-300 dark:border-emerald-800 transition">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                Phòng trống ({{ $roomStatusSummary['available'] }})
            </button>
            <button type="button" onclick="filterPmsRoomGrid('occupied', this)" class="room-grid-filter-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-blue-50 text-blue-800 border border-blue-200 dark:bg-blue-950/50 dark:text-blue-300 dark:border-blue-800 transition">
                <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                Đang sử dụng ({{ $roomStatusSummary['occupied'] }})
            </button>
            <button type="button" onclick="filterPmsRoomGrid('reserved', this)" class="room-grid-filter-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-orange-50 text-orange-800 border border-orange-200 dark:bg-orange-950/50 dark:text-orange-300 dark:border-orange-800 transition">
                <span class="w-2 h-2 rounded-full bg-orange-500"></span>
                Đã đặt ({{ $roomStatusSummary['reserved'] }})
            </button>
            <button type="button" onclick="filterPmsRoomGrid('dirty', this)" class="room-grid-filter-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-amber-50 text-amber-800 border border-amber-200 dark:bg-amber-950/50 dark:text-amber-300 dark:border-amber-800 transition">
                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                Đang vệ sinh ({{ $roomStatusSummary['dirty'] }})
            </button>
            <button type="button" onclick="filterPmsRoomGrid('ooo', this)" class="room-grid-filter-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-rose-50 text-rose-800 border border-rose-200 dark:bg-rose-950/50 dark:text-rose-300 dark:border-rose-800 transition">
                <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                Bảo trì ({{ $roomStatusSummary['ooo'] }})
            </button>
        </div>
    </div>

    @if($roomGrid->isEmpty())
        <div class="py-12 text-center text-slate-400">
            <i data-lucide="door-closed" class="w-10 h-10 mx-auto mb-2 opacity-60"></i>
            <p class="text-sm font-semibold">Chưa có phòng vật lý nào trong cơ sở dữ liệu.</p>
            <a href="{{ route('admin.rooms.create') }}" class="mt-3 inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-blue-700 text-white text-xs font-bold">+ Thêm phòng mới</a>
        </div>
    @else
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-6 gap-3.5 mt-5">
            @foreach($roomGrid as $rm)
                @php $st = $statePalette[$rm['state_key']] ?? $statePalette['available']; @endphp
                <button type="button"
                        data-room-state="{{ $rm['state_key'] }}"
                        onclick='openPmsRoomModal(@json($rm))'
                        class="pms-room-tile text-left rounded-2xl border p-3 transition hover:-translate-y-0.5 hover:shadow-md flex flex-col justify-between {{ $st['card'] }}">
                    <div>
                        <div class="flex items-center justify-between gap-1.5 mb-2">
                            <span class="font-extrabold text-sm text-slate-900 dark:text-white">P.{{ $rm['room_number'] }}</span>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $st['badge'] }}">{{ $rm['state_label'] }}</span>
                        </div>
                        @if(!empty($rm['image']))
                            <img src="{{ $rm['image'] }}" alt="Phòng {{ $rm['room_number'] }}" class="w-full h-16 object-cover rounded-lg mb-2 border border-white/50" loading="lazy" onerror="this.style.display='none';">
                        @endif
                        <div class="text-[11px] font-bold text-slate-800 dark:text-slate-100 line-clamp-1" title="{{ $rm['room_type_name'] }}">
                            {{ $rm['room_type_name'] }}
                        </div>
                        <div class="text-[10.5px] text-slate-500 dark:text-slate-400 mt-0.5 flex items-center justify-between">
                            <span>{{ $rm['floor'] }}</span>
                            <span class="font-bold text-slate-700 dark:text-slate-200">{{ number_format($rm['price_per_day'], 0, ',', '.') }}đ</span>
                        </div>
                    </div>

                    @if($rm['active_reservation'])
                        <div class="mt-2 pt-1.5 border-t border-black/10 dark:border-white/10 text-[10px] font-semibold text-slate-700 dark:text-slate-200 truncate">
                            Khách: {{ $rm['active_reservation']['guest_name'] }}
                        </div>
                    @endif
                </button>
            @endforeach
        </div>
    @endif
</section>

<!-- Modal Chi tiết & Đổi trạng thái phòng nhanh -->
<div id="pms-room-detail-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/70 backdrop-blur-sm p-4">
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl max-w-lg w-full shadow-2xl overflow-hidden">
        <div class="px-5 py-4 bg-navy-900 text-white flex items-center justify-between">
            <div>
                <div class="text-[11px] text-amber-300 font-bold uppercase tracking-wider">Thông tin buồng phòng</div>
                <h3 id="modal-room-title" class="text-lg font-extrabold">Phòng ---</h3>
            </div>
            <button type="button" onclick="closePmsRoomModal()" class="p-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-white">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div class="p-5 space-y-4 text-xs">
            <div class="grid grid-cols-2 gap-3 bg-slate-50 dark:bg-slate-800/60 p-3.5 rounded-xl">
                <div>
                    <div class="text-slate-400">Hạng phòng</div>
                    <div id="modal-room-type" class="font-bold text-slate-900 dark:text-white mt-0.5"></div>
                </div>
                <div>
                    <div class="text-slate-400">Tầng &amp; Giá niêm yết</div>
                    <div id="modal-room-meta" class="font-bold text-slate-900 dark:text-white mt-0.5"></div>
                </div>
            </div>

            <div id="modal-room-booking-box" class="hidden p-3.5 rounded-xl bg-blue-50 dark:bg-blue-950/40 border border-blue-200 dark:border-blue-800 space-y-1">
                <div class="font-bold text-blue-900 dark:text-sky-300">Đơn lưu trú / đặt trước hiện tại</div>
                <div id="modal-room-guest" class="text-slate-700 dark:text-slate-200"></div>
                <div id="modal-room-dates" class="text-slate-500 dark:text-slate-400"></div>
                <a id="modal-room-booking-link" href="#" class="inline-flex items-center gap-1 text-blue-700 dark:text-amber-300 font-bold hover:underline mt-1">
                    Xem chi tiết đơn &rarr;
                </a>
            </div>

            <form id="modal-room-status-form" method="POST" action="" class="space-y-2.5 pt-2 border-t border-slate-100 dark:border-slate-800">
                @csrf
                <div class="font-bold text-slate-700 dark:text-slate-200">Cập nhật trạng thái buồng phòng nhanh:</div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    <button type="submit" name="status" value="Clean" class="px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold transition">Trống (Clean)</button>
                    <button type="submit" name="status" value="Occupied" class="px-3 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold transition">Đang ở</button>
                    <button type="submit" name="status" value="Dirty" class="px-3 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-900 font-bold transition">Đang dọn</button>
                    <button type="submit" name="status" value="OOO" class="px-3 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold transition">Bảo trì</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function filterPmsRoomGrid(stateKey, btnEl) {
        document.querySelectorAll('.room-grid-filter-btn').forEach(btn => {
            btn.classList.remove('ring-2', 'ring-blue-600', 'shadow-sm');
        });
        if (btnEl) {
            btnEl.classList.add('ring-2', 'ring-blue-600', 'shadow-sm');
        }
        document.querySelectorAll('.pms-room-tile').forEach(tile => {
            if (stateKey === 'all' || tile.dataset.roomState === stateKey) {
                tile.style.display = 'flex';
            } else {
                tile.style.display = 'none';
            }
        });
    }

    function openPmsRoomModal(room) {
        const modal = document.getElementById('pms-room-detail-modal');
        if (!modal) return;
        document.getElementById('modal-room-title').textContent = `Phòng ${room.room_number} (${room.state_label})`;
        document.getElementById('modal-room-type').textContent = room.room_type_name || 'N/A';
        document.getElementById('modal-room-meta').textContent = `${room.floor} • ${Number(room.price_per_day || 0).toLocaleString('vi-VN')}đ/ngày`;

        const bookingBox = document.getElementById('modal-room-booking-box');
        if (room.active_reservation) {
            bookingBox.classList.remove('hidden');
            document.getElementById('modal-room-guest').textContent = `Khách: ${room.active_reservation.guest_name} (${room.active_reservation.guest_phone || 'N/A'}) — Trạng thái: ${room.active_reservation.status}`;
            document.getElementById('modal-room-dates').textContent = `Nhận: ${room.active_reservation.check_in} • Trả: ${room.active_reservation.check_out}`;
            document.getElementById('modal-room-booking-link').href = room.active_reservation.url;
        } else {
            bookingBox.classList.add('hidden');
        }

        const form = document.getElementById('modal-room-status-form');
        form.action = `/admin/room-types/room/${room.id}/status`;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        refreshLucideIcons();
    }

    function closePmsRoomModal() {
        const modal = document.getElementById('pms-room-detail-modal');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
