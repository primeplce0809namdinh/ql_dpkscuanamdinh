<x-admin-pms-layout title="Chỉnh Sửa Hạng Phòng - Khách Sạn 3 Miền PMS" breadcrumb="Chỉnh Sửa Hạng Phòng">
    <div class="pms-card p-5 flex items-center justify-between gap-4">
        <div>
            <h1 class="font-bold text-xl sm:text-2xl text-slate-900 dark:text-white leading-tight">
                {{ __('Chỉnh Sửa Hạng Phòng: ') }} <span class="text-blue-700 dark:text-amber-300">{{ $roomType->name }}</span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">Cập nhật thông tin phòng, tiện nghi, bảng giá và quản lý hình ảnh trong CSDL</p>
        </div>
        <a href="{{ route('admin.room-types.index') }}" class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-slate-600 hover:text-slate-900 transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Quay lại danh sách</span>
        </a>
    </div>

    <div class="py-2">
        <div class="max-w-5xl mx-auto space-y-8">
            @if(session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm font-medium flex items-center gap-2">
                    ✅ {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-slate-200 p-8">
                <form method="POST" action="{{ route('admin.room-types.update', $roomType->id) }}" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    @method('PUT')

                    <!-- 1. THÔNG TIN CƠ BẢN -->
                    <div>
                        <div class="flex items-center gap-2 border-b border-slate-100 pb-3 mb-6">
                            <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-900 font-bold flex items-center justify-center text-sm">1</span>
                            <h3 class="text-lg font-bold text-slate-900">Thông Tin Định Danh & Phân Loại</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tên Hạng Phòng / Khách Sạn *</label>
                                <input type="text" name="name" value="{{ old('name', $roomType->name) }}" required class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-600 focus:ring-blue-600 text-sm">
                                @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Phân khúc Hạng Phòng *</label>
                                <select name="category" required class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-600 focus:ring-blue-600 text-sm">
                                    <option value="Tiêu chuẩn" {{ old('category', $roomType->category) == 'Tiêu chuẩn' ? 'selected' : '' }}>Tiêu chuẩn (Standard)</option>
                                    <option value="Cao cấp" {{ old('category', $roomType->category) == 'Cao cấp' ? 'selected' : '' }}>Cao cấp (Deluxe)</option>
                                    <option value="Thương gia" {{ old('category', $roomType->category) == 'Thương gia' ? 'selected' : '' }}>Thương gia (Executive Suite)</option>
                                    <option value="Hạng sang" {{ old('category', $roomType->category) == 'Hạng sang' ? 'selected' : '' }}>Hạng sang (Presidential / Luxury)</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Địa điểm / Chi nhánh</label>
                                <input type="text" name="location" value="{{ old('location', $roomType->location) }}" placeholder="Ví dụ: Nha Trang, Việt Nam" class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-600 focus:ring-blue-600 text-sm">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Sức chứa tối đa (Khách) *</label>
                                <input type="number" name="capacity" value="{{ old('capacity', $roomType->capacity) }}" min="1" max="20" required class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-600 focus:ring-blue-600 text-sm">
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Danh sách các số phòng vật lý thuộc hạng này (Khách sạn giao chìa khóa):</label>
                                <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl space-y-3">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        @forelse($roomType->rooms as $r)
                                            @php
                                                $badgeStyle = 'bg-emerald-50 text-emerald-800 border-emerald-200';
                                                if ($r->status === 'Occupied') $badgeStyle = 'bg-amber-50 text-amber-800 border-amber-200';
                                                elseif ($r->status === 'Dirty') $badgeStyle = 'bg-rose-50 text-rose-800 border-rose-200';
                                                elseif ($r->status === 'OOO') $badgeStyle = 'bg-slate-100 text-slate-600 border-slate-300';
                                            @endphp
                                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-lg text-xs font-bold border bg-white {{ $badgeStyle }} shadow-2xs">
                                                <span>P.{{ $r->room_number }}</span>
                                                <span class="text-[10px] font-normal">({{ $r->floor ?? 'Tầng 1' }} • {{ $r->status }})</span>
                                                <button type="button" onclick="deleteRoomItem({{ $r->id }}, '{{ $r->room_number }}')" class="text-slate-400 hover:text-rose-600 font-bold ml-1" title="Xóa phòng này khỏi hệ thống">
                                                    &times;
                                                </button>
                                            </div>
                                        @empty
                                            <span class="text-xs text-rose-600 font-medium">Chưa có số phòng cụ thể nào. Hãy bấm nút thêm bên dưới để tạo!</span>
                                        @endforelse
                                    </div>

                                    <div class="pt-2 border-t border-slate-200 flex items-center justify-between">
                                        <button type="button" onclick="openAddRoomInline()" class="text-xs text-blue-900 font-bold hover:underline flex items-center gap-1.5">
                                            <span>➕ Thêm số phòng mới cho hạng này</span>
                                        </button>
                                        <span class="text-[11px] text-slate-400">Tổng cộng: {{ $roomType->rooms()->count() }} phòng vật lý</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. THÔNG TIN CHI TIẾT PHÒNG (THÊM BẰNG TAY) -->
                    <div>
                        <div class="flex items-center gap-2 border-b border-slate-100 pb-3 mb-6">
                            <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-900 font-bold flex items-center justify-center text-sm">2</span>
                            <h3 class="text-lg font-bold text-slate-900">Chi Tiết Cấu Hình Phòng & Tiện Nghi</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Loại giường (Bed Type)</label>
                                <input type="text" name="bed_type" value="{{ old('bed_type', $roomType->bed_type ?: $roomType->display_bed_type) }}" class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-600 focus:ring-blue-600 text-sm">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Diện tích phòng (m²)</label>
                                <input type="number" name="size_sqm" value="{{ old('size_sqm', $roomType->size_sqm ?: 45) }}" min="10" max="1000" class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-600 focus:ring-blue-600 text-sm">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tầm nhìn / View phòng</label>
                                <input type="text" name="view_type" value="{{ old('view_type', $roomType->view_type ?: $roomType->display_view) }}" class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-600 focus:ring-blue-600 text-sm">
                            </div>
                        </div>

                        <!-- Checkbox chọn Tiện ích phòng -->
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-3">Các tiện nghi nổi bật có sẵn trong phòng:</label>
                            @php
                                $suggestedAmenities = [
                                    'Wi-Fi 6 tốc độ cao',
                                    'Bữa sáng Buffet miễn phí',
                                    'Smart TV 4K màn hình lớn',
                                    'Bồn tắm nằm cẩm thạch sang trọng',
                                    'Ban công riêng ngắm cảnh',
                                    'Điều hòa 2 chiều cao cấp',
                                    'Tủ lạnh mini & Quầy bar',
                                    'Máy pha cà phê Espresso',
                                    'Két sắt điện tử an toàn',
                                    'Dịch vụ đưa đón sân bay',
                                    'Dọn phòng 2 lần/ngày',
                                    'Bàn làm việc doanh nhân',
                                ];
                                $currentAmenities = $roomType->amenities_list;
                            @endphp
                            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 bg-slate-50 p-4 rounded-xl border border-slate-200">
                                @foreach($suggestedAmenities as $amenity)
                                    <label class="flex items-center gap-2 text-xs font-medium text-slate-700 cursor-pointer hover:text-blue-900">
                                        <input type="checkbox" name="amenities[]" value="{{ $amenity }}" {{ in_array($amenity, $currentAmenities) ? 'checked' : '' }} class="rounded border-slate-300 text-blue-900 focus:ring-blue-900">
                                        <span>{{ $amenity }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- 3. BẢNG GIÁ LƯU TRÚ -->
                    <div>
                        <div class="flex items-center gap-2 border-b border-slate-100 pb-3 mb-6">
                            <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-900 font-bold flex items-center justify-center text-sm">3</span>
                            <h3 class="text-lg font-bold text-slate-900">Bảng Giá Dịch Vụ Lưu Trú</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Giá theo ngày (VNĐ / đêm) *</label>
                                <input type="number" name="price_per_day" value="{{ old('price_per_day', (int)$roomType->price_per_day) }}" required class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-600 focus:ring-blue-600 text-sm font-bold text-blue-900">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Giá theo tuần (VNĐ / tuần)</label>
                                <input type="number" name="price_per_week" value="{{ old('price_per_week', (int)$roomType->price_per_week) }}" class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-600 focus:ring-blue-600 text-sm">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Giá theo tháng (VNĐ / tháng)</label>
                                <input type="number" name="price_per_month" value="{{ old('price_per_month', (int)$roomType->price_per_month) }}" class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-600 focus:ring-blue-600 text-sm">
                            </div>
                        </div>
                    </div>

                    <!-- 4. QUẢN LÝ HÌNH ẢNH TRONG CSDL -->
                    <div>
                        <div class="flex items-center gap-2 border-b border-slate-100 pb-3 mb-6">
                            <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-900 font-bold flex items-center justify-center text-sm">4</span>
                            <h3 class="text-lg font-bold text-slate-900">Hình Ảnh Phòng (Tự Thêm / Đổi Bằng Tay Trong CSDL)</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Ảnh đại diện chính -->
                            <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200">
                                <label class="block text-sm font-bold text-slate-800 mb-2">📸 Ảnh Đại Diện Chính (Primary Image)</label>
                                <p class="text-xs text-slate-500 mb-4">Ảnh hiển thị trên thẻ phòng trang chủ và ảnh to đầu tiên của trang chi tiết.</p>

                                <div class="space-y-4">
                                    <!-- Khung xem ảnh hiện tại -->
                                    <div>
                                        <span class="block text-xs font-semibold text-slate-600 mb-1.5">Ảnh hiện tại:</span>
                                        <div class="relative rounded-xl overflow-hidden border border-slate-200 h-44 bg-slate-900">
                                            <img id="main_image_preview" src="{{ $roomType->display_image ?: $roomType->image }}" alt="{{ $roomType->name }}" class="w-full h-full object-cover">
                                        </div>
                                    </div>

                                    <!-- Cách 1: Tải ảnh mới từ máy tính -->
                                    <div class="pt-2 border-t border-slate-200">
                                        <label class="block text-xs font-semibold text-blue-900 mb-1">Tải ảnh mới từ máy tính để thay thế:</label>
                                        <input type="file" name="image_file" accept="image/*" onchange="previewSingleFile(this, 'main_image_preview')" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-900 file:text-white hover:file:bg-blue-800 cursor-pointer">
                                    </div>

                                    <!-- Cách 2: Chọn từ Thư viện Media hoặc URL -->
                                    <div class="pt-2 border-t border-slate-200">
                                        <div class="flex items-center justify-between mb-1">
                                            <label class="block text-xs font-semibold text-slate-700">Hoặc chọn từ Thư viện ảnh / Dán link URL:</label>
                                            <button type="button" onclick="openMediaPicker('room_image_edit_input', 'main_image_preview')" class="text-xs text-blue-900 font-bold hover:underline flex items-center gap-1">
                                                📷 Mở Thư viện
                                            </button>
                                        </div>
                                        <input type="text" name="image" id="room_image_edit_input" value="{{ old('image', $roomType->image) }}" placeholder="https://... hoặc /uploads/..." class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-600 focus:ring-blue-600 text-xs">
                                    </div>
                                </div>
                            </div>

                            <!-- Bộ ảnh phòng chi tiết (Gallery photos) -->
                            <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200">
                                <label class="block text-sm font-bold text-slate-800 mb-2">🖼️ Bộ Ảnh Phòng Chi Tiết (Gallery Photos)</label>
                                <p class="text-xs text-slate-500 mb-4">Tải thêm nhiều ảnh từ máy tính (phòng khách, phòng tắm, ban công...).</p>

                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-blue-900 mb-1">Tải thêm ảnh mới từ máy tính:</label>
                                        <input type="file" name="gallery_files[]" multiple accept="image/*" onchange="previewMultipleFiles(this, 'gallery_preview_container')" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-700 file:text-white hover:file:bg-emerald-800 cursor-pointer">
                                    </div>

                                    <div class="mt-2">
                                        <span class="block text-xs text-slate-500 mb-1">Ảnh mới vừa chọn (sẽ tải lên khi bấm Lưu):</span>
                                        <div id="gallery_preview_container" class="grid grid-cols-3 gap-2 min-h-16 p-2 bg-white rounded-xl border border-slate-200">
                                            <span class="col-span-3 text-[11px] text-slate-400 text-center py-2">Chưa chọn ảnh mới</span>
                                        </div>
                                    </div>

                                    <!-- Danh sách các ảnh phụ hiện đang lưu trong CSDL -->
                                    <div class="pt-2 border-t border-slate-200">
                                        <span class="block text-xs font-semibold text-slate-700 mb-2">Các ảnh phụ đang lưu trong hệ thống:</span>
                                        <div class="grid grid-cols-3 gap-2 max-h-48 overflow-y-auto p-2 bg-white rounded-xl border border-slate-200">
                                            @php
                                                $attachedMedia = $roomType->mediaFiles()
                                                    ->where('is_featured', false)
                                                    ->get()
                                                    ->unique(function ($m) {
                                                        return strtolower(basename(parse_url($m->path ?: $m->filename ?: $m->url, PHP_URL_PATH) ?? $m->path));
                                                    });
                                            @endphp
                                            @forelse($attachedMedia as $m)
                                                <div class="relative group rounded-lg overflow-hidden border border-slate-200 h-20">
                                                    <img src="{{ $m->url }}" alt="{{ $m->title }}" class="w-full h-full object-cover">
                                                    <div class="absolute inset-0 bg-slate-900/60 opacity-0 group-hover:opacity-100 transition flex items-center justify-center p-1">
                                                        <button type="button" onclick="deleteRoomMedia({{ $m->id }})" class="text-rose-400 hover:text-rose-200 text-xs font-bold bg-black/60 px-2 py-1 rounded">
                                                            ✕ Xóa
                                                        </button>
                                                    </div>
                                                </div>
                                            @empty
                                                <span class="col-span-3 text-xs text-slate-400 text-center py-4">Chưa có ảnh phụ riêng. Đang hiển thị theo bộ ảnh chuẩn 5 sao.</span>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 5. MÔ TẢ CHI TIẾT -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Mô tả giới thiệu phòng</label>
                        <textarea name="description" rows="4" class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-600 focus:ring-blue-600 text-sm leading-relaxed">{{ old('description', $roomType->description) }}</textarea>
                    </div>

                    <!-- NÚT THAO TÁC -->
                    <div class="flex items-center justify-between pt-6 border-t border-slate-200">
                        <a href="{{ route('rooms.show', $roomType->id) }}" target="_blank" class="text-sm text-blue-900 font-semibold hover:underline flex items-center gap-1.5">
                            🔗 Xem trang đặt phòng thực tế &rarr;
                        </a>

                        <div class="flex items-center gap-3">
                            <a href="{{ route('admin.room-types.index') }}" class="px-6 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-xl transition">
                                Hủy bỏ
                            </a>
                            <button type="submit" class="px-8 py-2.5 bg-blue-900 hover:bg-blue-800 text-white text-sm font-bold rounded-xl shadow-md transition flex items-center gap-2">
                                <span>💾 Lưu lại thông tin</span>
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Form ẩn hỗ trợ xóa nhanh ảnh phụ -->
                <form id="delete_media_form" method="POST" action="" class="hidden">
                    @csrf
                    @method('DELETE')
                </form>

                <!-- Form ẩn hỗ trợ xóa nhanh số phòng -->
                <form id="delete_room_form" method="POST" action="" class="hidden">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL THÊM PHÒNG NHANH CHO HẠNG PHÒNG NÀY -->
    <div id="add_room_inline_modal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                <h3 class="text-base font-bold text-slate-900">🔑 Thêm Số Phòng Cho "{{ $roomType->name }}"</h3>
                <button type="button" onclick="closeAddRoomInline()" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
            </div>

            <form method="POST" action="{{ route('admin.room-types.add-rooms', $roomType->id) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Số Phòng Muốn Thêm *</label>
                    <input type="text" name="room_number" required placeholder="Ví dụ: 101, 102, 103" class="w-full rounded-xl border-slate-300 text-sm">
                    <p class="text-[11px] text-slate-400 mt-1">💡 Có thể nhập nhiều phòng cách nhau bởi dấu phẩy: <code>101, 102, 103</code></p>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tầng / Vị Trí</label>
                        <input type="text" name="floor" value="Tầng {{ max(1, min(9, $roomType->id)) }}" class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Trạng Thái Ban Đầu</label>
                        <select name="status" class="w-full rounded-xl border-slate-300 text-sm">
                            <option value="Clean" selected>🟢 Sạch (Clean)</option>
                            <option value="Dirty">🔴 Bẩn (Dirty)</option>
                            <option value="Occupied">🟡 Có khách</option>
                            <option value="OOO">⚪ Bảo trì</option>
                        </select>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-4 border-t border-slate-100">
                    <button type="button" onclick="closeAddRoomInline()" class="px-4 py-2 bg-slate-100 text-slate-700 font-semibold text-xs rounded-xl">Hủy</button>
                    <button type="submit" class="px-5 py-2 bg-blue-900 text-white font-bold text-xs rounded-xl shadow-xs">Lưu Phòng</button>
                </div>
            </form>
        </div>
    </div>

    <x-media-picker-modal />

    <script>
        function openAddRoomInline() {
            document.getElementById('add_room_inline_modal').classList.remove('hidden');
        }

        function closeAddRoomInline() {
            document.getElementById('add_room_inline_modal').classList.add('hidden');
        }

        function deleteRoomItem(roomId, roomNumber) {
            if (confirm('Bạn có chắc muốn xóa phòng #' + roomNumber + ' khỏi hệ thống?')) {
                const form = document.getElementById('delete_room_form');
                form.action = '/admin/room-types/room/' + roomId;
                form.submit();
            }
        }
        function previewSingleFile(input, targetImgId) {
            const preview = document.getElementById(targetImgId);
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function previewMultipleFiles(input, containerId) {
            const container = document.getElementById(containerId);
            container.innerHTML = '';
            if (input.files && input.files.length > 0) {
                Array.from(input.files).forEach((file) => {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.className = 'w-full h-16 object-cover rounded-lg border border-slate-200 shadow-xs';
                        container.appendChild(img);
                    };
                    reader.readAsDataURL(file);
                });
            } else {
                container.innerHTML = '<span class="col-span-3 text-[11px] text-slate-400 text-center py-2">Chưa chọn ảnh mới</span>';
            }
        }

        function deleteRoomMedia(mediaId) {
            if (confirm('Bạn có chắc chắn muốn xóa ảnh phụ này khỏi phòng?')) {
                const form = document.getElementById('delete_media_form');
                form.action = '/admin/room-types/media/' + mediaId;
                form.submit();
            }
        }

        document.getElementById('room_image_edit_input')?.addEventListener('input', function() {
            const preview = document.getElementById('main_image_preview');
            if (this.value) {
                preview.src = this.value;
            }
        });
    </script>
</x-admin-pms-layout>
