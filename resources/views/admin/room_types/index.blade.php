<x-admin-pms-layout title="Quản Lý Phòng & Hạng Phòng - Khách Sạn 3 Miền PMS" breadcrumb="Loại Phòng & Sơ Đồ Phòng">
    <div class="pms-card p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-bold text-xl sm:text-2xl text-slate-900 dark:text-white leading-tight">
                {{ __('Quản Lý Phòng & Hạng Phòng') }}
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">Quản lý tập trung toàn bộ Hạng phòng, bảng giá, hình ảnh và Sơ đồ số phòng vật lý trong CSDL</p>
        </div>
        <div class="flex items-center gap-2.5 flex-wrap">
            <button type="button" onclick="openAddRoomModal()" class="inline-flex items-center px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-800 font-semibold text-xs sm:text-sm rounded-xl transition gap-2 border border-slate-300 shadow-sm">
                <i data-lucide="key-round" class="w-4 h-4 text-amber-600"></i>
                <span>Thêm Nhanh Số Phòng</span>
            </button>
            <a href="{{ route('admin.room-types.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-900 hover:bg-blue-800 text-white font-semibold text-xs sm:text-sm rounded-xl shadow-sm transition gap-2">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Thêm Hạng Phòng Mới</span>
            </a>
        </div>
    </div>

    <div x-data="{ currentTab: 'types' }">
        <div class="space-y-6">
            @if(session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm font-medium flex items-center gap-2 shadow-xs">
                    ✅ {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-sm font-medium flex items-center gap-2 shadow-xs">
                    ⚠️ {{ session('error') }}
                </div>
            @endif

            <!-- 1. THỐNG KÊ TỔNG QUAN TOÀN BỘ PHÒNG -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
                <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
                    <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Tổng Hạng Phòng</div>
                    <div class="text-2xl font-black text-blue-950">{{ $roomTypes->total() ?? $roomTypes->count() }}</div>
                    <div class="text-[11px] text-slate-400 mt-0.5">Sản phẩm bán trên web</div>
                </div>

                <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
                    <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Tổng Số Phòng</div>
                    <div class="text-2xl font-black text-slate-800">{{ $totalRoomsCount }}</div>
                    <div class="text-[11px] text-slate-400 mt-0.5">Phòng vật lý thực tế</div>
                </div>

                <div class="bg-white p-4 rounded-2xl border border-emerald-200 bg-emerald-50/20 shadow-xs">
                    <div class="text-xs font-semibold text-emerald-700 uppercase tracking-wider mb-1">🟢 Phòng Sạch (Clean)</div>
                    <div class="text-2xl font-black text-emerald-700">{{ $cleanRoomsCount }}</div>
                    <div class="text-[11px] text-emerald-600 mt-0.5">Sẵn sàng nhận khách</div>
                </div>

                <div class="bg-white p-4 rounded-2xl border border-amber-200 bg-amber-50/20 shadow-xs">
                    <div class="text-xs font-semibold text-amber-700 uppercase tracking-wider mb-1">🟡 Có Khách (Occupied)</div>
                    <div class="text-2xl font-black text-amber-700">{{ $occupiedRoomsCount }}</div>
                    <div class="text-[11px] text-amber-600 mt-0.5">Đang lưu trú thực tế</div>
                </div>

                <div class="bg-white p-4 rounded-2xl border border-rose-200 bg-rose-50/20 shadow-xs">
                    <div class="text-xs font-semibold text-rose-700 uppercase tracking-wider mb-1">🔴 Cần Dọn / Bảo Trì</div>
                    <div class="text-2xl font-black text-rose-700">{{ $dirtyRoomsCount + $oooRoomsCount }}</div>
                    <div class="text-[11px] text-rose-600 mt-0.5">{{ $dirtyRoomsCount }} dọn, {{ $oooRoomsCount }} bảo trì</div>
                </div>
            </div>

            <!-- 2. THANH CHUYỂN ĐỔI CHẾ ĐỘ XEM (TABS) -->
            <div class="flex items-center justify-between border-b border-slate-200 bg-white px-6 pt-3 rounded-t-2xl shadow-xs">
                <div class="flex gap-8">
                    <button type="button" @click="currentTab = 'types'" :class="currentTab === 'types' ? 'border-blue-900 text-blue-900 font-bold border-b-2' : 'border-transparent text-slate-500 hover:text-slate-800 font-medium'" class="pb-3 text-sm flex items-center gap-2 transition">
                        <span>🏨 Hạng Phòng, Bảng Giá & Hình Ảnh</span>
                        <span class="px-2 py-0.5 bg-blue-50 text-blue-900 rounded-full text-xs font-bold">{{ $roomTypes->total() ?? $roomTypes->count() }}</span>
                    </button>
                    <button type="button" @click="currentTab = 'rooms'" :class="currentTab === 'rooms' ? 'border-blue-900 text-blue-900 font-bold border-b-2' : 'border-transparent text-slate-500 hover:text-slate-800 font-medium'" class="pb-3 text-sm flex items-center gap-2 transition">
                        <span>🔑 Sơ Đồ & Trạng Thái Số Phòng (Buồng phòng)</span>
                        <span class="px-2 py-0.5 bg-slate-100 text-slate-700 rounded-full text-xs font-bold">{{ $totalRoomsCount }} phòng</span>
                    </button>
                </div>

                <div class="text-xs text-slate-400 pb-2 hidden md:block">
                    Hệ thống quản lý phòng khách sạn hợp nhất
                </div>
            </div>

            <!-- TAB 1: DANH SÁCH HẠNG PHÒNG & HÌNH ẢNH & GIÁ (KÈM SỐ PHÒNG BÊN TRONG) -->
            <div x-show="currentTab === 'types'" class="bg-white overflow-hidden shadow-sm rounded-b-2xl border border-t-0 border-slate-200">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-slate-600">
                        <thead class="text-xs uppercase bg-slate-50 text-slate-500 border-b border-slate-200">
                            <tr>
                                <th scope="col" class="px-6 py-4 whitespace-nowrap">Hình ảnh</th>
                                <th scope="col" class="px-6 py-4">Hạng Phòng & Địa Điểm</th>
                                <th scope="col" class="px-6 py-4 whitespace-nowrap">Phân khúc</th>
                                <th scope="col" class="px-6 py-4 whitespace-nowrap">Cấu hình & Giá / đêm</th>
                                <th scope="col" class="px-6 py-4">Các phòng cụ thể (Số phòng)</th>
                                <th scope="col" class="px-6 py-4 text-right whitespace-nowrap">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($roomTypes as $item)
                                <tr class="hover:bg-slate-50/80 transition">
                                    <!-- Hình ảnh -->
                                    <td class="px-6 py-4">
                                        <div class="w-20 h-14 rounded-xl overflow-hidden border border-slate-200 shadow-xs relative bg-slate-100 shrink-0">
                                            <img src="{{ $item->display_image ?: $item->image }}" alt="{{ $item->name }}" class="w-full h-full object-cover" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=300&q=80';">
                                            @if($item->mediaFiles()->count() > 0)
                                                <span class="absolute bottom-0.5 right-0.5 bg-black/70 text-white text-[9px] font-bold px-1 rounded">
                                                    +{{ $item->mediaFiles()->count() }}
                                                </span>
                                            @endif
                                        </div>
                                    </td>

                                    <!-- Tên & Địa điểm -->
                                    <td class="px-6 py-4 font-semibold text-slate-900 max-w-xs">
                                        <div class="text-sm font-bold text-slate-900 leading-snug">{{ $item->name }}</div>
                                        <div class="text-xs text-slate-500 font-normal mt-1 flex items-center gap-2">
                                            <span>📍 {{ $item->location ?? 'Toàn quốc' }}</span>
                                            <span>•</span>
                                            <span>👥 {{ $item->capacity }} khách</span>
                                        </div>
                                    </td>

                                    <!-- Phân khúc -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $catClass = match($item->category) {
                                                'Cao cấp' => 'bg-blue-50 text-blue-900 border-blue-200',
                                                'Thương gia' => 'bg-purple-50 text-purple-900 border-purple-200',
                                                'Hạng sang' => 'bg-amber-50 text-amber-900 border-amber-200',
                                                default => 'bg-emerald-50 text-emerald-900 border-emerald-200',
                                            };
                                        @endphp
                                        <span class="inline-flex items-center px-3 py-1.5 {{ $catClass }} rounded-full text-xs font-bold border whitespace-nowrap shadow-xs">
                                            {{ $item->category }}
                                        </span>
                                    </td>

                                    <!-- Cấu hình & Giá -->
                                    <td class="px-6 py-4 text-xs">
                                        <div class="font-bold text-blue-950 text-sm">
                                            {{ number_format($item->price_per_day, 0, ',', '.') }}đ <span class="text-xs font-normal text-slate-400">/đêm</span>
                                        </div>
                                        <div class="text-slate-500 mt-1">
                                            🛏️ {{ $item->display_bed_type }} • {{ $item->display_size }}
                                        </div>
                                    </td>

                                    <!-- Các phòng cụ thể thuộc hạng này -->
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-1.5 flex-wrap max-w-sm">
                                            @forelse($item->rooms as $r)
                                                @php
                                                    $bgBadge = 'bg-emerald-50 text-emerald-800 border-emerald-200';
                                                    if ($r->status === 'Occupied') $bgBadge = 'bg-amber-50 text-amber-800 border-amber-200';
                                                    elseif ($r->status === 'Dirty') $bgBadge = 'bg-rose-50 text-rose-800 border-rose-200';
                                                    elseif ($r->status === 'OOO') $bgBadge = 'bg-slate-100 text-slate-600 border-slate-300';
                                                @endphp
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-xs font-bold border {{ $bgBadge }}" title="{{ $r->floor ?? 'Tầng 1' }} - Trạng thái: {{ $r->status }}">
                                                    <span>{{ $r->room_number }}</span>
                                                </span>
                                            @empty
                                                <span class="text-xs text-rose-500 font-medium">Chưa có phòng vật lý</span>
                                            @endforelse

                                            <!-- Nút thêm nhanh số phòng cho hạng này -->
                                            <button type="button" onclick="openAddRoomModal({{ $item->id }}, '{{ addslashes($item->name) }}')" class="inline-flex items-center px-1.5 py-0.5 rounded text-[11px] font-bold text-blue-900 bg-blue-50 hover:bg-blue-100 border border-blue-200 transition">
                                                + Thêm số phòng
                                            </button>
                                        </div>
                                    </td>

                                    <!-- Nút thao tác -->
                                    <td class="px-6 py-4 text-right space-x-2">
                                        <a href="{{ route('rooms.show', $item->id) }}" target="_blank" class="text-slate-500 hover:text-slate-800 font-medium text-xs">
                                            Xem web
                                        </a>
                                        <a href="{{ route('admin.room-types.edit', $item->id) }}" class="text-blue-900 hover:text-blue-700 font-bold text-xs">
                                            Sửa
                                        </a>
                                        <form method="POST" action="{{ route('admin.room-types.destroy', $item->id) }}" class="inline" onsubmit="return confirm('Bạn có chắc muốn xóa loại phòng này kèm các phòng vật lý thuộc về nó?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-600 hover:text-rose-800 font-medium text-xs">
                                                Xóa
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                        Chưa có hạng phòng nào trong hệ thống. Bấm "Thêm Hạng Phòng Mới" để tạo ngay!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($roomTypes->hasPages())
                    <div class="p-4 border-t border-slate-100">
                        {{ $roomTypes->links() }}
                    </div>
                @endif
            </div>

            <!-- TAB 2: SƠ ĐỒ & TRẠNG THÁI SỐ PHÒNG (HOUSEKEEPING PMS GRID) -->
            <div x-show="currentTab === 'rooms'" style="display: none;" class="space-y-6">
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                        <div>
                            <h3 class="text-lg font-bold text-slate-900">Sơ Đồ Phòng Theo Trạng Thái Thời Gian Thực</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Click vào trạng thái của từng phòng để thay đổi (Sạch sẽ, Đang ở, Cần dọn, Bảo trì)</p>
                        </div>
                        <div class="flex items-center gap-3 text-xs font-semibold">
                            <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-emerald-500"></span> Sạch (Clean)</span>
                            <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-amber-500"></span> Có khách (Occupied)</span>
                            <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-rose-500"></span> Bẩn (Dirty)</span>
                            <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-slate-400"></span> Bảo trì (OOO)</span>
                        </div>
                    </div>

                    <!-- Lưới danh sách phòng -->
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
                        @forelse($allRooms as $r)
                            @php
                                $borderClr = 'border-emerald-300 bg-emerald-50/40';
                                $badgeClr = 'bg-emerald-600 text-white';
                                if ($r->status === 'Occupied') {
                                    $borderClr = 'border-amber-300 bg-amber-50/40';
                                    $badgeClr = 'bg-amber-600 text-white';
                                } elseif ($r->status === 'Dirty') {
                                    $borderClr = 'border-rose-300 bg-rose-50/40';
                                    $badgeClr = 'bg-rose-600 text-white';
                                } elseif ($r->status === 'OOO') {
                                    $borderClr = 'border-slate-300 bg-slate-50';
                                    $badgeClr = 'bg-slate-500 text-white';
                                }
                            @endphp
                            <div class="p-3.5 rounded-xl border {{ $borderClr }} flex flex-col justify-between transition hover:shadow-md relative group bg-white">
                                <div>
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="text-lg font-black text-slate-900">P.{{ $r->room_number }}</span>
                                        <span class="text-[10px] font-bold px-1.5 py-0.5 rounded {{ $badgeClr }}">
                                            {{ $r->status }}
                                        </span>
                                    </div>
                                    <div class="text-[11px] font-medium text-slate-500 truncate" title="{{ $r->roomType?->name }}">
                                        {{ $r->roomType?->name ?? 'Chưa gán hạng' }}
                                    </div>
                                    <div class="text-[10px] text-slate-400 mt-0.5">
                                        {{ $r->floor ?? 'Tầng 1' }}
                                    </div>
                                </div>

                                <!-- Form đổi nhanh trạng thái -->
                                <div class="mt-3 pt-2 border-t border-slate-100 flex items-center justify-between">
                                    <form method="POST" action="{{ route('admin.room-types.update-room-status', $r->id) }}" class="w-full">
                                        @csrf
                                        <select name="status" onchange="this.form.submit()" class="w-full text-[11px] font-semibold rounded-lg border-slate-200 py-1 px-1.5 bg-white text-slate-700 focus:ring-1 focus:ring-blue-900">
                                            <option value="Clean" {{ $r->status === 'Clean' ? 'selected' : '' }}>🟢 Clean</option>
                                            <option value="Dirty" {{ $r->status === 'Dirty' ? 'selected' : '' }}>🔴 Dirty</option>
                                            <option value="Occupied" {{ $r->status === 'Occupied' ? 'selected' : '' }}>🟡 Occupied</option>
                                            <option value="OOO" {{ $r->status === 'OOO' ? 'selected' : '' }}>⚪ OOO (Bảo trì)</option>
                                        </select>
                                    </form>

                                    <!-- Nút xóa phòng -->
                                    <form method="POST" action="{{ route('admin.room-types.delete-room', $r->id) }}" onsubmit="return confirm('Xóa phòng #{{ $r->room_number }}?');" class="inline ml-1">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-slate-400 hover:text-rose-600 text-xs p-1" title="Xóa số phòng này">
                                            ✕
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full py-12 text-center text-slate-400 text-sm">
                                Chưa có phòng vật lý nào. Bấm nút "Thêm Nhanh Số Phòng" ở trên để tạo!
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL THÊM NHANH SỐ PHÒNG -->
    <div id="add_room_modal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200 animate-fadeIn">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                <h3 class="text-lg font-bold text-slate-900">🔑 Thêm Nhanh Số Phòng Vật Lý</h3>
                <button type="button" onclick="closeAddRoomModal()" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
            </div>

            <form id="add_room_modal_form" method="POST" action="{{ route('admin.room-types.add-rooms', 1) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Hạng Phòng Được Gán *</label>
                    <select name="room_type_id" id="modal_room_type_select" required onchange="updateModalFormAction(this.value)" class="w-full rounded-xl border-slate-300 text-sm font-semibold">
                        @foreach($roomTypes as $rt)
                            <option value="{{ $rt->id }}">{{ $rt->name }} ({{ number_format($rt->price_per_day, 0, ',', '.') }}đ/ngày)</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Số Phòng Muốn Thêm (Nhập 1 hoặc nhiều) *</label>
                    <input type="text" name="room_number" required placeholder="Ví dụ: 101, 102, 103, 104" class="w-full rounded-xl border-slate-300 text-sm">
                    <p class="text-[11px] text-slate-500 mt-1">💡 Nhập danh sách phân tách bởi dấu phẩy như <code>101, 102, 103</code> để tạo nhiều phòng cùng lúc.</p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tầng / Vị Trí</label>
                        <input type="text" name="floor" placeholder="Ví dụ: Tầng 1" class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Trạng Thái Ban Đầu</label>
                        <select name="status" class="w-full rounded-xl border-slate-300 text-sm">
                            <option value="Clean" selected>🟢 Clean (Sạch)</option>
                            <option value="Dirty">🔴 Dirty (Cần dọn)</option>
                            <option value="Occupied">🟡 Occupied (Có khách)</option>
                            <option value="OOO">⚪ OOO (Bảo trì)</option>
                        </select>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-4 border-t border-slate-100">
                    <button type="button" onclick="closeAddRoomModal()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl transition">
                        Hủy
                    </button>
                    <button type="submit" class="px-5 py-2 bg-blue-900 hover:bg-blue-800 text-white font-bold text-xs rounded-xl shadow-xs transition">
                        Lưu Số Phòng
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAddRoomModal(roomTypeId = null, roomTypeName = '') {
            const modal = document.getElementById('add_room_modal');
            const select = document.getElementById('modal_room_type_select');
            if (roomTypeId) {
                select.value = roomTypeId;
                updateModalFormAction(roomTypeId);
            } else if (select.options.length > 0) {
                updateModalFormAction(select.value);
            }
            modal.classList.remove('hidden');
        }

        function closeAddRoomModal() {
            document.getElementById('add_room_modal').classList.add('hidden');
        }

        function updateModalFormAction(id) {
            document.getElementById('add_room_modal_form').action = '/admin/room-types/' + id + '/add-rooms';
        }

        // Đóng modal khi bấm ra ngoài
        document.getElementById('add_room_modal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeAddRoomModal();
            }
        });
    </script>
</x-admin-pms-layout>
