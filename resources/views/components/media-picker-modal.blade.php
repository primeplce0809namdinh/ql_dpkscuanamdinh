<!-- Modal Chọn Ảnh Từ Thư Viện Tập Trung (Media Picker Modal) -->
<div id="media-picker-modal" class="fixed inset-0 z-50 bg-black/70 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-4xl w-full p-6 shadow-2xl space-y-4 max-h-[90vh] flex flex-col animate-scaleUp">
        <div class="flex items-center justify-between border-b border-gray-100 pb-3">
            <div class="flex items-center gap-2">
                <span class="p-2 bg-blue-100 text-blue-900 rounded-lg text-lg">📷</span>
                <div>
                    <h3 class="font-bold text-base text-gray-800">Chọn Hình Ảnh Từ Thư Viện Tập Trung</h3>
                    <p class="text-xs text-gray-500">Nhấp vào một hình ảnh bên dưới để áp dụng trực tiếp</p>
                </div>
            </div>
            <button type="button" onclick="closeMediaPickerModal()" class="text-gray-400 hover:text-gray-700 text-2xl font-bold">&times;</button>
        </div>

        <!-- Thanh tìm kiếm & lọc thư mục -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
            <div class="md:col-span-7">
                <input type="text" id="picker-search-input" onkeyup="filterPickerImages()" placeholder="Tìm theo tên ảnh, phòng, dịch vụ..." class="w-full py-2 px-3 border border-gray-200 rounded-xl text-xs focus:ring-blue-900 focus:border-blue-900">
            </div>
            <div class="md:col-span-5">
                <select id="picker-folder-select" onchange="filterPickerImages()" class="w-full py-2 px-3 border border-gray-200 rounded-xl text-xs focus:ring-blue-900 focus:border-blue-900 font-medium">
                    <option value="all">-- Tất cả thư mục (13 nhóm) --</option>
                    <option value="hotels/rooms" selected>hotels/rooms &bull; Phòng nghỉ & Suites</option>
                    <option value="hotels/exterior">hotels/exterior &bull; Ngoại cảnh & Biệt thự</option>
                    <option value="hotels/lobby">hotels/lobby &bull; Sảnh đón tiếp</option>
                    <option value="hotels/bathrooms">hotels/bathrooms &bull; Phòng tắm cao cấp</option>
                    <option value="hotels/swimming-pool">hotels/swimming-pool &bull; Hồ bơi vô cực</option>
                    <option value="hotels/restaurant">hotels/restaurant &bull; Nhà hàng ẩm thực</option>
                    <option value="hotels/spa">hotels/spa &bull; Spa & Trị liệu</option>
                    <option value="hotels/facilities">hotels/facilities &bull; Tiện nghi Gym/Hội nghị</option>
                    <option value="services/food">services/food &bull; Ẩm thực & Buffet</option>
                    <option value="services/transport">services/transport &bull; Xe đưa đón sân bay</option>
                    <option value="services/laundry">services/laundry &bull; Dịch vụ giặt ủi</option>
                    <option value="services/entertainment">services/entertainment &bull; Giải trí & Tour</option>
                    <option value="banners">banners &bull; Banners khuyến mãi</option>
                </select>
            </div>
        </div>

        <!-- Lưới hình ảnh thư viện -->
        <div id="picker-grid-container" class="flex-1 overflow-y-auto grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3 p-1 min-h-[320px] max-h-[50vh]">
            <div class="col-span-full py-12 text-center text-xs text-gray-400">
                <span>Đang tải hình ảnh từ thư viện...</span>
            </div>
        </div>

        <!-- Footer -->
        <div class="pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
            <span id="picker-stats-text">Chọn ảnh và nhấn Áp dụng</span>
            <div class="flex gap-2">
                <a href="{{ route('admin.media.index') }}" target="_blank" class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-lg transition">
                    Quản lý Thư viện ↗
                </a>
                <button type="button" onclick="closeMediaPickerModal()" class="px-4 py-1.5 border border-gray-200 text-gray-600 font-semibold rounded-lg hover:bg-gray-50">
                    Đóng
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    let activeTargetInputId = null;
    let activePreviewImgId = null;
    let cachedPickerMedia = [];

    function openMediaPicker(targetInputId, previewImgId = null) {
        activeTargetInputId = targetInputId;
        activePreviewImgId = previewImgId;

        const modal = document.getElementById('media-picker-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');

        loadPickerImages();
    }

    function closeMediaPickerModal() {
        const modal = document.getElementById('media-picker-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function loadPickerImages() {
        const container = document.getElementById('picker-grid-container');
        const folder = document.getElementById('picker-folder-select').value;
        const search = document.getElementById('picker-search-input').value;

        fetch(`/admin/media/picker?folder=${encodeURIComponent(folder)}&search=${encodeURIComponent(search)}`, {
            headers: { 'Accept': 'application/json' }
        })
        .then(res => res.json())
        .then(res => {
            if (res.success && res.data) {
                cachedPickerMedia = res.data;
                renderPickerGrid(res.data);
                document.getElementById('picker-stats-text').textContent = `Hiển thị ${res.data.length} hình ảnh khả dụng`;
            }
        })
        .catch(err => {
            container.innerHTML = '<div class="col-span-full py-8 text-center text-xs text-rose-500">Không thể tải thư viện ảnh. Vui lòng thử lại.</div>';
        });
    }

    function filterPickerImages() {
        loadPickerImages();
    }

    function renderPickerGrid(items) {
        const container = document.getElementById('picker-grid-container');
        if (!items || items.length === 0) {
            container.innerHTML = '<div class="col-span-full py-12 text-center text-xs text-gray-400">Không tìm thấy ảnh phù hợp trong thư viện.</div>';
            return;
        }

        container.innerHTML = items.map(item => `
            <div class="relative bg-gray-900 rounded-xl overflow-hidden border border-gray-200 hover:border-blue-900 cursor-pointer group shadow-sm transition hover:shadow-md"
                 onclick="selectImageForTarget('${item.path}')">
                <div class="h-24 w-full bg-gray-800 overflow-hidden">
                    <img src="${item.thumbnail_path || item.path}" alt="${item.title || ''}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                </div>
                <div class="p-1.5 bg-white text-[11px] truncate" title="${item.title || item.filename}">
                    <div class="font-bold text-gray-800 truncate">${item.title || item.filename}</div>
                    <div class="text-[9.5px] text-gray-400 font-mono">${item.folder}</div>
                </div>
                <div class="absolute inset-0 bg-blue-900/30 opacity-0 group-hover:opacity-100 flex items-center justify-center transition text-white font-bold text-xs">
                    ✓ Chọn
                </div>
            </div>
        `).join('');
    }

    function selectImageForTarget(url) {
        if (activeTargetInputId) {
            const input = document.getElementById(activeTargetInputId);
            if (input) {
                input.value = url;
                input.dispatchEvent(new Event('input', { bubbles: true }));
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        }

        if (activePreviewImgId) {
            const preview = document.getElementById(activePreviewImgId);
            if (preview) {
                preview.src = url;
                preview.classList.remove('hidden');
            }
        }

        closeMediaPickerModal();
    }
</script>

