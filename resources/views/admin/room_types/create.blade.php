<x-admin-pms-layout title="Thêm Hạng Phòng Mới - Khách Sạn 3 Miền PMS" breadcrumb="Thêm Hạng Phòng Mới">
    <div class="pms-card p-5 flex items-center justify-between gap-4">
        <div>
            <h1 class="font-bold text-xl sm:text-2xl text-slate-900 dark:text-white leading-tight">
                {{ __('Thêm Hạng Phòng Mới') }}
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">Cấu hình thông tin phòng, tiện nghi, bảng giá và tải ảnh lưu trữ vào CSDL</p>
        </div>
        <a href="{{ route('admin.room-types.index') }}" class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-slate-600 hover:text-slate-900 transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Quay lại danh sách</span>
        </a>
    </div>

    <div class="py-2">
        <div class="max-w-5xl mx-auto">
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-slate-200 p-8">
                <form method="POST" action="{{ route('admin.room-types.store') }}" enctype="multipart/form-data" class="space-y-8">
                    @csrf

                    <!-- 1. THÔNG TIN CƠ BẢN -->
                    <div>
                        <div class="flex items-center gap-2 border-b border-slate-100 pb-3 mb-6">
                            <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-900 font-bold flex items-center justify-center text-sm">1</span>
                            <h3 class="text-lg font-bold text-slate-900">Thông Tin Định Danh & Phân Loại</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tên Hạng Phòng / Khách Sạn *</label>
                                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Ví dụ: Khách sạn Vinpearl Luxury - Grand Executive Suite" class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-600 focus:ring-blue-600 text-sm">
                                @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Phân khúc Hạng Phòng *</label>
                                <select name="category" required class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-600 focus:ring-blue-600 text-sm">
                                    <option value="Tiêu chuẩn" {{ old('category') == 'Tiêu chuẩn' ? 'selected' : '' }}>Tiêu chuẩn (Standard)</option>
                                    <option value="Cao cấp" {{ old('category', 'Cao cấp') == 'Cao cấp' ? 'selected' : '' }}>Cao cấp (Deluxe)</option>
                                    <option value="Thương gia" {{ old('category') == 'Thương gia' ? 'selected' : '' }}>Thương gia (Executive Suite)</option>
                                    <option value="Hạng sang" {{ old('category') == 'Hạng sang' ? 'selected' : '' }}>Hạng sang (Presidential / Luxury)</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Địa điểm / Chi nhánh *</label>
                                <input type="text" name="location" value="{{ old('location') }}" placeholder="Ví dụ: Đà Nẵng, Việt Nam" class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-600 focus:ring-blue-600 text-sm">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Sức chứa tối đa (Khách) *</label>
                                <input type="number" name="capacity" value="{{ old('capacity', 2) }}" min="1" max="20" required class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-600 focus:ring-blue-600 text-sm">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Khởi tạo số lượng phòng ban đầu</label>
                                <select name="initial_rooms_count" class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-600 focus:ring-blue-600 text-sm">
                                    <option value="3" selected>Tự sinh 3 phòng (để khách đặt ngay)</option>
                                    <option value="5">Tự sinh 5 phòng</option>
                                    <option value="1">Tự sinh 1 phòng</option>
                                    <option value="0">Không tạo sẵn</option>
                                </select>
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Hoặc tự nhập danh sách số phòng cụ thể theo ý bạn (phân tách bởi dấu phẩy):</label>
                                <input type="text" name="custom_room_numbers" value="{{ old('custom_room_numbers') }}" placeholder="Ví dụ: 101, 102, 103, 104, 105" class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-600 focus:ring-blue-600 text-sm">
                                <p class="text-xs text-slate-400 mt-1">💡 Nếu bạn nhập vào đây (ví dụ: <code>201, 202, 203</code>), hệ thống sẽ tạo đúng các số phòng này và gán trực tiếp vào hạng phòng.</p>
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
                                <input type="text" name="bed_type" value="{{ old('bed_type', '1 Giường Đôi King Size') }}" placeholder="Ví dụ: 1 Giường Đôi King Size" class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-600 focus:ring-blue-600 text-sm">
                                <p class="text-xs text-slate-400 mt-1">Gợi ý: 1 Giường King, 2 Giường Đơn, 1 Giường Queen</p>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Diện tích phòng (m²)</label>
                                <input type="number" name="size_sqm" value="{{ old('size_sqm', 45) }}" min="10" max="1000" placeholder="45" class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-600 focus:ring-blue-600 text-sm">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tầm nhìn / View phòng</label>
                                <input type="text" name="view_type" value="{{ old('view_type', 'Hướng biển (Ocean View)') }}" placeholder="Ví dụ: Hướng biển, Hướng thành phố" class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-600 focus:ring-blue-600 text-sm">
                            </div>
                        </div>

                        <!-- Checkbox chọn nhanh Tiện ích phòng -->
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
                            @endphp
                            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 bg-slate-50 p-4 rounded-xl border border-slate-200">
                                @foreach($suggestedAmenities as $amenity)
                                    <label class="flex items-center gap-2 text-xs font-medium text-slate-700 cursor-pointer hover:text-blue-900">
                                        <input type="checkbox" name="amenities[]" value="{{ $amenity }}" checked class="rounded border-slate-300 text-blue-900 focus:ring-blue-900">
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
                                <input type="number" name="price_per_day" value="{{ old('price_per_day', 1200000) }}" required placeholder="1200000" class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-600 focus:ring-blue-600 text-sm font-bold text-blue-900">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Giá theo tuần (VNĐ / tuần)</label>
                                <input type="number" name="price_per_week" value="{{ old('price_per_week', 7500000) }}" placeholder="7500000" class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-600 focus:ring-blue-600 text-sm">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Giá theo tháng (VNĐ / tháng)</label>
                                <input type="number" name="price_per_month" value="{{ old('price_per_month', 26000000) }}" placeholder="26000000" class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-600 focus:ring-blue-600 text-sm">
                            </div>
                        </div>
                    </div>

                    <!-- 4. TẢI ẢNH LÊN CSDL (THÊM BẰNG TAY) -->
                    <div>
                        <div class="flex items-center gap-2 border-b border-slate-100 pb-3 mb-6">
                            <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-900 font-bold flex items-center justify-center text-sm">4</span>
                            <h3 class="text-lg font-bold text-slate-900">Tải Hình Ảnh Phòng (Tự Tải Từ Máy Tính Lên CSDL)</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Ảnh đại diện chính -->
                            <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200">
                                <label class="block text-sm font-bold text-slate-800 mb-2">📸 Ảnh Đại Diện Chính (Primary Image)</label>
                                <p class="text-xs text-slate-500 mb-4">Ảnh hiển thị trên thẻ phòng trang chủ và ảnh to đầu tiên của trang chi tiết.</p>

                                <div class="space-y-4">
                                    <!-- Cách 1: Tải file từ máy tính -->
                                    <div>
                                        <label class="block text-xs font-semibold text-blue-900 mb-1">Cách 1: Tải trực tiếp file ảnh từ máy tính</label>
                                        <input type="file" name="image_file" accept="image/*" onchange="previewSingleFile(this, 'main_image_preview')" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-900 file:text-white hover:file:bg-blue-800 cursor-pointer">
                                    </div>

                                    <!-- Cách 2: Chọn từ Media Library -->
                                    <div class="pt-2 border-t border-slate-200">
                                        <div class="flex items-center justify-between mb-1">
                                            <label class="block text-xs font-semibold text-slate-700">Cách 2: Hoặc chọn từ Thư viện ảnh / Dán URL</label>
                                            <button type="button" onclick="openMediaPicker('room_image_create_input', 'main_image_preview')" class="text-xs text-blue-900 font-bold hover:underline flex items-center gap-1">
                                                📷 Mở Thư viện
                                            </button>
                                        </div>
                                        <input type="text" name="image" id="room_image_create_input" value="{{ old('image') }}" placeholder="https://... hoặc /uploads/..." class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-600 focus:ring-blue-600 text-xs">
                                    </div>

                                    <!-- Khung xem trước ảnh chính -->
                                    <div class="mt-3">
                                        <span class="block text-xs text-slate-400 mb-1">Xem trước ảnh đại diện:</span>
                                        <img id="main_image_preview" src="" alt="Chưa chọn ảnh" class="w-full h-44 rounded-xl object-cover border border-slate-200 hidden bg-slate-100">
                                    </div>
                                </div>
                            </div>

                            <!-- Tải thêm bộ ảnh phụ / Gallery photos -->
                            <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200">
                                <label class="block text-sm font-bold text-slate-800 mb-2">🖼️ Bộ Ảnh Phòng Chi Tiết (Gallery Photos)</label>
                                <p class="text-xs text-slate-500 mb-4">Tải nhiều ảnh từ máy tính (phòng khách, phòng tắm, ban công, tiện nghi...).</p>

                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-blue-900 mb-1">Chọn một hoặc nhiều file ảnh từ máy tính:</label>
                                        <input type="file" name="gallery_files[]" multiple accept="image/*" onchange="previewMultipleFiles(this, 'gallery_preview_container')" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-700 file:text-white hover:file:bg-emerald-800 cursor-pointer">
                                        <p class="text-[11px] text-slate-400 mt-1">Hỗ trợ JPG, PNG, WEBP. Chọn giữ Ctrl hoặc Shift để chọn nhiều ảnh.</p>
                                    </div>

                                    <div class="mt-3">
                                        <span class="block text-xs text-slate-400 mb-1">Các ảnh chi tiết đã chọn:</span>
                                        <div id="gallery_preview_container" class="grid grid-cols-3 gap-2 min-h-24 p-2 bg-white rounded-xl border border-slate-200">
                                            <span class="col-span-3 text-xs text-slate-400 text-center py-6">Chưa có ảnh phụ nào được chọn</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 5. MÔ TẢ CHI TIẾT -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Mô tả giới thiệu phòng</label>
                        <textarea name="description" rows="4" placeholder="Mô tả không gian nghỉ dưỡng, tầm nhìn, phong cách thiết kế và trải nghiệm dành cho khách..." class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-600 focus:ring-blue-600 text-sm leading-relaxed">{{ old('description') }}</textarea>
                    </div>

                    <!-- NÚT THAO TÁC -->
                    <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-200">
                        <a href="{{ route('admin.room-types.index') }}" class="px-6 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-xl transition">
                            Hủy bỏ
                        </a>
                        <button type="submit" class="px-8 py-2.5 bg-blue-900 hover:bg-blue-800 text-white text-sm font-bold rounded-xl shadow-md transition flex items-center gap-2">
                            <span>💾 Lưu lại thông tin</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <x-media-picker-modal />

    <script>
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
                Array.from(input.files).forEach((file, index) => {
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
                container.innerHTML = '<span class="col-span-3 text-xs text-slate-400 text-center py-6">Chưa có ảnh phụ nào được chọn</span>';
            }
        }

        // Tự động lắng nghe thay đổi input text URL ảnh
        document.getElementById('room_image_create_input')?.addEventListener('input', function(e) {
            const preview = document.getElementById('main_image_preview');
            if (this.value) {
                preview.src = this.value;
                preview.classList.remove('hidden');
            }
        });
    </script>
</x-admin-pms-layout>
