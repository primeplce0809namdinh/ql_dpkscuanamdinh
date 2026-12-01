<x-admin-pms-layout title="Thư Viện Ảnh Tập Trung - Khách Sạn 3 Miền PMS" breadcrumb="Thư Viện Ảnh Media">
    <div class="pms-card p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-blue-50 text-blue-800 inline-flex items-center justify-center">
                    <i data-lucide="images" class="w-5 h-5"></i>
                </span>
                <h1 class="font-bold text-xl sm:text-2xl text-slate-900 dark:text-white leading-tight">
                    {{ __('Thư Viện Ảnh Tập Trung') }}
                </h1>
            </div>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
                Quản lý toàn bộ hình ảnh khách sạn 3 miền, phòng nghỉ, tiện nghi, dịch vụ và banner quảng cáo
            </p>
        </div>
        <div class="flex items-center gap-3 flex-wrap">
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-semibold text-xs transition gap-1.5">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Về Dashboard</span>
            </a>
            <button type="button" onclick="openUploadModal()" class="inline-flex items-center px-4 py-2 bg-blue-900 hover:bg-blue-800 text-white font-semibold text-xs sm:text-sm rounded-xl shadow-md transition gap-2">
                <i data-lucide="upload" class="w-4 h-4"></i>
                <span>Tải Ảnh Mới Lên</span>
            </button>
        </div>
    </div>

    <div>
        <div class="space-y-6">

            <!-- Flash Notification -->
            @if(session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm font-semibold flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-2">
                        <span class="text-lg">✅</span>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900">&times;</button>
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-sm font-semibold flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-2">
                        <span class="text-lg">⚠️</span>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-900">&times;</button>
                </div>
            @endif

            <!-- 1. BẢNG THỐNG KÊ NHANH THƯ VIỆN ẢNH -->
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-900 flex items-center justify-center font-bold text-lg">🖼️</div>
                    <div>
                        <div class="text-xs text-gray-500 font-medium">Tổng số ảnh</div>
                        <div class="text-xl font-extrabold text-gray-800">{{ number_format($stats['total']) }}</div>
                    </div>
                </div>

                <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center font-bold text-lg">⭐</div>
                    <div>
                        <div class="text-xs text-gray-500 font-medium">Ảnh đại diện</div>
                        <div class="text-xl font-extrabold text-amber-700">{{ number_format($stats['featured']) }}</div>
                    </div>
                </div>

                <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold text-lg">🏨</div>
                    <div>
                        <div class="text-xs text-gray-500 font-medium">Gắn với phòng</div>
                        <div class="text-xl font-extrabold text-emerald-800">{{ number_format($stats['rooms_count']) }}</div>
                    </div>
                </div>

                <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-purple-50 text-purple-700 flex items-center justify-center font-bold text-lg">✨</div>
                    <div>
                        <div class="text-xs text-gray-500 font-medium">Gắn với dịch vụ</div>
                        <div class="text-xl font-extrabold text-purple-800">{{ number_format($stats['services_count']) }}</div>
                    </div>
                </div>

                <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex items-center gap-3 col-span-2 md:col-span-1">
                    <div class="w-10 h-10 rounded-lg bg-slate-50 text-slate-700 flex items-center justify-center font-bold text-lg">💾</div>
                    <div>
                        <div class="text-xs text-gray-500 font-medium">Dung lượng ước tính</div>
                        <div class="text-xl font-extrabold text-slate-800">
                            {{ $stats['total_size'] >= 1048576 ? number_format($stats['total_size'] / 1048576, 1) . ' MB' : number_format($stats['total_size'] / 1024, 0) . ' KB' }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. BỘ LỌC 13 THƯ MỤC CHUẨN KHÁCH SẠN -->
            <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-bold text-gray-700 flex items-center gap-2">
                        <span>📁</span>
                        <span>Danh mục thư mục lưu trữ ({{ count($folders) }} thư mục chuẩn)</span>
                    </h3>
                    <span class="text-xs text-gray-400">Được tổ chức theo tiêu chuẩn quản lý ảnh khách sạn quốc tế</span>
                </div>

                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('admin.media.index', array_merge(request()->except('folder', 'page'), ['folder' => 'all'])) }}"
                       class="px-3 py-1.5 rounded-lg text-xs font-semibold transition flex items-center gap-1.5 {{ !request('folder') || request('folder') === 'all' ? 'bg-blue-900 text-white shadow-sm' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        <span>Tất cả ảnh</span>
                        <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ !request('folder') || request('folder') === 'all' ? 'bg-blue-800 text-blue-100' : 'bg-gray-200 text-gray-700' }}">
                            {{ $stats['total'] }}
                        </span>
                    </a>

                    @foreach($folders as $folderKey => $folderName)
                        @php
                            $cnt = $folderCounts[$folderKey] ?? 0;
                            $isActive = request('folder') === $folderKey;
                        @endphp
                        <a href="{{ route('admin.media.index', array_merge(request()->except('folder', 'page'), ['folder' => $folderKey])) }}"
                           class="px-3 py-1.5 rounded-lg text-xs font-semibold transition flex items-center gap-1.5 {{ $isActive ? 'bg-blue-900 text-white shadow-sm' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}"
                           title="{{ $folderName }} ({{ $folderKey }})">
                            <span>
                                @if(str_contains($folderKey, 'exterior')) 🏰
                                @elseif(str_contains($folderKey, 'rooms')) 🛏️
                                @elseif(str_contains($folderKey, 'lobby')) 🏢
                                @elseif(str_contains($folderKey, 'bathrooms')) 🛁
                                @elseif(str_contains($folderKey, 'swimming-pool')) 🏊
                                @elseif(str_contains($folderKey, 'restaurant')) 🍽️
                                @elseif(str_contains($folderKey, 'spa')) 💆
                                @elseif(str_contains($folderKey, 'facilities')) 🏋️
                                @elseif(str_contains($folderKey, 'food')) 🍱
                                @elseif(str_contains($folderKey, 'transport')) 🚗
                                @elseif(str_contains($folderKey, 'laundry')) 🧺
                                @elseif(str_contains($folderKey, 'entertainment')) ⛵
                                @elseif(str_contains($folderKey, 'banners')) 🏷️
                                @else 📁
                                @endif
                                {{ $folderKey }}
                            </span>
                            @if($cnt > 0)
                                <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ $isActive ? 'bg-blue-800 text-blue-100' : 'bg-gray-200 text-gray-700 font-bold' }}">
                                    {{ $cnt }}
                                </span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- 3. THANH TÌM KIẾM, LỌC PHÒNG & THAO TÁC HÀNG LOẠT -->
            <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm space-y-4">
                <form method="GET" action="{{ route('admin.media.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
                    @if(request('folder') && request('folder') !== 'all')
                        <input type="hidden" name="folder" value="{{ request('folder') }}">
                    @endif

                    <!-- Ô tìm kiếm -->
                    <div class="md:col-span-4 relative">
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Tìm theo tên ảnh, tiêu đề, file..."
                               class="w-full pl-9 pr-4 py-2 border border-gray-200 rounded-xl text-xs focus:ring-blue-900 focus:border-blue-900">
                        <svg class="w-4 h-4 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>

                    <!-- Lọc theo Hạng phòng -->
                    <div class="md:col-span-3">
                        <select name="room_type_id" class="w-full py-2 px-3 border border-gray-200 rounded-xl text-xs focus:ring-blue-900 focus:border-blue-900">
                            <option value="">-- Tất cả hạng phòng --</option>
                            @foreach($roomTypes as $rt)
                                <option value="{{ $rt->id }}" {{ request('room_type_id') == $rt->id ? 'selected' : '' }}>
                                    🏨 {{ $rt->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Lọc theo Dịch vụ -->
                    <div class="md:col-span-2">
                        <select name="service_id" class="w-full py-2 px-3 border border-gray-200 rounded-xl text-xs focus:ring-blue-900 focus:border-blue-900">
                            <option value="">-- Dịch vụ liên kết --</option>
                            @foreach($services as $svc)
                                <option value="{{ $svc->id }}" {{ request('service_id') == $svc->id ? 'selected' : '' }}>
                                    ✨ {{ $svc->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Sắp xếp -->
                    <div class="md:col-span-2">
                        <select name="sort" class="w-full py-2 px-3 border border-gray-200 rounded-xl text-xs focus:ring-blue-900 focus:border-blue-900">
                            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Mới nhất</option>
                            <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Cũ nhất</option>
                            <option value="size_desc" {{ request('sort') == 'size_desc' ? 'selected' : '' }}>Dung lượng lớn</option>
                            <option value="title_asc" {{ request('sort') == 'title_asc' ? 'selected' : '' }}>Tên A &rarr; Z</option>
                        </select>
                    </div>

                    <!-- Nút lọc -->
                    <div class="md:col-span-1 flex gap-1">
                        <button type="submit" class="w-full py-2 bg-blue-900 text-white rounded-xl text-xs font-semibold hover:bg-blue-800 transition">
                            Lọc
                        </button>
                        @if(request()->hasAny(['search', 'room_type_id', 'service_id', 'sort']))
                            <a href="{{ route('admin.media.index', request('folder') ? ['folder' => request('folder')] : []) }}" class="p-2 bg-gray-100 text-gray-600 rounded-xl text-xs hover:bg-gray-200" title="Đặt lại bộ lọc">
                                ✕
                            </a>
                        @endif
                    </div>
                </form>

                <!-- Thanh tác vụ xóa nhiều ảnh (Bulk Action Bar) -->
                <form id="bulk-delete-form" method="POST" action="{{ route('admin.media.bulk-delete') }}" onsubmit="return confirm('Bạn có chắc chắn muốn xóa tất cả các hình ảnh đã chọn khỏi thư viện an toàn?');">
                    @csrf
                    <div id="bulk-actions-bar" class="hidden items-center justify-between p-3 bg-amber-50 border border-amber-200 rounded-xl text-xs text-amber-900 animate-fadeIn">
                        <div class="flex items-center gap-3">
                            <label class="flex items-center gap-2 cursor-pointer font-bold">
                                <input type="checkbox" id="select-all-checkbox" onchange="toggleSelectAll(this)" class="rounded text-blue-900 focus:ring-blue-900">
                                <span>Chọn tất cả trên trang này</span>
                            </label>
                            <span class="font-semibold text-amber-800">| Đã chọn: <strong id="selected-counter">0</strong> ảnh</span>
                        </div>
                        <button type="submit" class="px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white rounded-lg font-bold shadow-sm flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            Xóa các ảnh đã chọn
                        </button>
                    </div>
                </form>
            </div>

            <!-- 4. LƯỚI HÌNH ẢNH GALLERY (GRID GALLERY) -->
            @if($mediaFiles->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
                    @foreach($mediaFiles as $media)
                        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden flex flex-col group hover:shadow-lg transition-all duration-300 relative">
                            <!-- Ảnh và Badges -->
                            <div class="relative h-48 bg-gray-900 overflow-hidden cursor-pointer" onclick="openPreviewModal('{{ $media->url }}', '{{ addslashes($media->title) }}', '{{ $media->folder }}', '{{ $media->width }}x{{ $media->height }}', '{{ $media->formatted_size }}', '{{ $media->filename }}', '{{ $media->mime_type }}')">
                                <img src="{{ $media->thumb_url }}" alt="{{ $media->alt_text ?? $media->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-black/30 opacity-60 group-hover:opacity-80 transition-opacity"></div>

                                <!-- Checkbox chọn ảnh -->
                                <div class="absolute top-2.5 left-2.5 z-10" onclick="event.stopPropagation()">
                                    <input type="checkbox" name="ids[]" form="bulk-delete-form" value="{{ $media->id }}" onchange="updateSelectedCount()" class="media-checkbox rounded text-blue-900 focus:ring-blue-900 w-4 h-4 shadow">
                                </div>

                                <!-- Badge Thư mục -->
                                <span class="absolute top-2.5 right-2.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-white/90 text-gray-800 backdrop-blur shadow-sm z-10">
                                    {{ $media->folder }}
                                </span>

                                <!-- Star icon nếu là Featured -->
                                @if($media->is_featured)
                                    <span class="absolute bottom-2.5 left-2.5 px-2 py-0.5 rounded-md text-[10.5px] font-bold bg-amber-400 text-amber-950 flex items-center gap-1 shadow">
                                        ⭐ Đại diện
                                    </span>
                                @endif

                                <!-- Kích thước & Dung lượng -->
                                <span class="absolute bottom-2.5 right-2.5 text-[10px] font-mono font-medium text-white/90 bg-black/60 px-1.5 py-0.5 rounded">
                                    {{ $media->width ? "{$media->width}x{$media->height}" : '' }} · {{ $media->formatted_size }}
                                </span>
                            </div>

                            <!-- Thông tin chi tiết ảnh -->
                            <div class="p-3.5 flex-1 flex flex-col justify-between space-y-2.5">
                                <div>
                                    <h4 class="text-xs font-bold text-gray-800 line-clamp-1 group-hover:text-blue-900 transition" title="{{ $media->title }}">
                                        {{ $media->title }}
                                    </h4>
                                    <p class="text-[11px] text-gray-400 font-mono truncate mt-0.5" title="{{ $media->filename }}">
                                        {{ $media->filename }}
                                    </p>
                                </div>

                                <!-- Liên kết Phòng / Dịch vụ -->
                                <div class="space-y-1">
                                    @if($media->roomType)
                                        <div class="flex items-center gap-1 text-[11px] text-blue-900 bg-blue-50 px-2 py-0.5 rounded font-medium truncate">
                                            <span>🏨</span>
                                            <span class="truncate">{{ $media->roomType->name }}</span>
                                        </div>
                                    @endif

                                    @if($media->service)
                                        <div class="flex items-center gap-1 text-[11px] text-purple-900 bg-purple-50 px-2 py-0.5 rounded font-medium truncate">
                                            <span>✨</span>
                                            <span class="truncate">{{ $media->service->name }}</span>
                                        </div>
                                    @endif
                                </div>

                                <!-- Thanh công cụ dưới mỗi ảnh -->
                                <div class="pt-2 border-t border-gray-100 flex items-center justify-between gap-1 text-xs">
                                    <button type="button" onclick="openEditModal({{ json_encode($media) }})" class="p-1.5 text-gray-600 hover:text-blue-900 hover:bg-blue-50 rounded-lg transition" title="Sửa thông tin & phân loại">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </button>

                                    <!-- Đổi trạng thái Featured -->
                                    <form method="POST" action="{{ route('admin.media.featured', $media->id) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="p-1.5 {{ $media->is_featured ? 'text-amber-500 bg-amber-50' : 'text-gray-400 hover:text-amber-500' }} rounded-lg transition" title="{{ $media->is_featured ? 'Bỏ chọn ảnh đại diện' : 'Đặt làm ảnh đại diện' }}">
                                            ★
                                        </button>
                                    </form>

                                    <!-- Sao chép đường dẫn -->
                                    <button type="button" onclick="copyToClipboard('{{ $media->url }}')" class="p-1.5 text-gray-600 hover:text-blue-900 hover:bg-blue-50 rounded-lg transition" title="Sao chép liên kết ảnh">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/></svg>
                                    </button>

                                    <!-- Xóa an toàn -->
                                    <form method="POST" action="{{ route('admin.media.destroy', $media->id) }}" onsubmit="return confirm('Bạn có chắc muốn xóa ảnh [{{ addslashes($media->title) }}] khỏi thư viện an toàn?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-gray-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Xóa ảnh an toàn">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Phân trang -->
                <div class="mt-6">
                    {{ $mediaFiles->links() }}
                </div>
            @else
                <div class="bg-white rounded-2xl border border-dashed border-gray-300 p-12 text-center space-y-4 shadow-sm">
                    <span class="text-5xl block">🖼️</span>
                    <h3 class="text-base font-bold text-gray-700">Chưa tìm thấy hình ảnh nào phù hợp</h3>
                    <p class="text-xs text-gray-500 max-w-md mx-auto">
                        Thư mục hoặc bộ lọc hiện tại chưa có ảnh. Bạn có thể chọn danh mục khác hoặc bấm nút "Tải Ảnh Mới Lên" để bổ sung hình ảnh vào thư viện.
                    </p>
                    <button type="button" onclick="openUploadModal()" class="inline-flex items-center px-4 py-2 bg-blue-900 text-white font-semibold text-xs rounded-xl shadow hover:bg-blue-800 transition gap-2">
                        <span>📤 Tải Ảnh Lên Ngay</span>
                    </button>
                </div>
            @endif

        </div>
    </div>

    <!-- 5. MODAL TẢI ẢNH LÊN (UPLOAD MODAL) -->
    <div id="upload-modal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-xl w-full p-6 shadow-2xl space-y-5 animate-scaleUp overflow-y-auto max-h-[90vh]">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                <div class="flex items-center gap-2">
                    <span class="p-2 bg-blue-100 text-blue-900 rounded-lg text-lg">📤</span>
                    <h3 class="font-bold text-lg text-gray-800">Tải Hình Ảnh Vào Thư Viện</h3>
                </div>
                <button type="button" onclick="closeUploadModal()" class="text-gray-400 hover:text-gray-700 text-2xl font-bold">&times;</button>
            </div>

            <form method="POST" action="{{ route('admin.media.upload') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <!-- Chọn thư mục lưu trữ -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">
                        Chọn Thư Mục Lưu Trữ *
                    </label>
                    <select name="folder" required class="w-full py-2.5 px-3 border border-gray-200 rounded-xl text-xs focus:ring-blue-900 focus:border-blue-900 font-medium">
                        @foreach($folders as $fKey => $fName)
                            <option value="{{ $fKey }}" {{ request('folder') === $fKey ? 'selected' : '' }}>
                                {{ $fKey }} &mdash; {{ $fName }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Dropzone chọn file ảnh -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">
                        Chọn File Ảnh (JPG, PNG, WebP &bull; Tối đa 10MB/ảnh) *
                    </label>
                    <div class="border-2 border-dashed border-gray-300 hover:border-blue-900 rounded-2xl p-6 text-center cursor-pointer transition bg-gray-50/50 hover:bg-blue-50/20" onclick="document.getElementById('file-upload-input').click()">
                        <svg class="w-10 h-10 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <p class="text-xs font-bold text-gray-700">Kéo thả ảnh vào đây hoặc nhấp để chọn tệp</p>
                        <p class="text-[11px] text-gray-400 mt-1">Hỗ trợ chọn nhiều ảnh cùng lúc &bull; Ưu tiên định dạng WebP hiện đại</p>
                        <input type="file" id="file-upload-input" name="files[]" multiple accept=".jpg,.jpeg,.png,.webp" class="hidden" onchange="handleFileSelect(this)">
                    </div>
                    <div id="file-preview-list" class="mt-2 text-xs text-gray-600 font-medium"></div>
                </div>

                <!-- Tiêu đề chung (Tùy chọn) -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">
                        Tiêu đề hiển thị (Tùy chọn)
                    </label>
                    <input type="text" name="title" placeholder="Để trống nếu muốn tự lấy tên file gốc" class="w-full py-2 px-3 border border-gray-200 rounded-xl text-xs focus:ring-blue-900 focus:border-blue-900">
                </div>

                <!-- Gắn nhanh với Hạng phòng hoặc Dịch vụ -->
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Gắn với Hạng phòng</label>
                        <select name="room_type_id" class="w-full py-2 px-2.5 border border-gray-200 rounded-xl text-xs focus:ring-blue-900 focus:border-blue-900">
                            <option value="">-- Không gắn --</option>
                            @foreach($roomTypes as $rt)
                                <option value="{{ $rt->id }}" {{ request('room_type_id') == $rt->id ? 'selected' : '' }}>{{ $rt->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Gắn với Dịch vụ</label>
                        <select name="service_id" class="w-full py-2 px-2.5 border border-gray-200 rounded-xl text-xs focus:ring-blue-900 focus:border-blue-900">
                            <option value="">-- Không gắn --</option>
                            @foreach($services as $svc)
                                <option value="{{ $svc->id }}" {{ request('service_id') == $svc->id ? 'selected' : '' }}>{{ $svc->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Checkbox Ảnh đại diện -->
                <div class="flex items-center gap-2 pt-1">
                    <input type="checkbox" name="is_featured" id="modal_is_featured" value="1" class="rounded text-blue-900 focus:ring-blue-900">
                    <label for="modal_is_featured" class="text-xs font-semibold text-gray-700 cursor-pointer">
                        ⭐ Đánh dấu là Ảnh đại diện (Featured Image)
                    </label>
                </div>

                <!-- Nút Submit -->
                <div class="pt-3 border-t border-gray-100 flex justify-end gap-2">
                    <button type="button" onclick="closeUploadModal()" class="px-4 py-2 border border-gray-200 text-gray-600 font-semibold text-xs rounded-xl hover:bg-gray-50">
                        Hủy
                    </button>
                    <button type="submit" class="px-5 py-2 bg-blue-900 hover:bg-blue-800 text-white font-bold text-xs rounded-xl shadow transition">
                        Bắt Đầu Tải Lên
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- 6. MODAL CHỈNH SỬA THÔNG TIN ẢNH (EDIT METADATA MODAL) -->
    <div id="edit-modal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl space-y-4 animate-scaleUp">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                <div class="flex items-center gap-2">
                    <span class="p-2 bg-blue-100 text-blue-900 rounded-lg text-lg">✏️</span>
                    <h3 class="font-bold text-base text-gray-800">Chỉnh Sửa Thông Tin Hình Ảnh</h3>
                </div>
                <button type="button" onclick="closeEditModal()" class="text-gray-400 hover:text-gray-700 text-2xl font-bold">&times;</button>
            </div>

            <form id="edit-media-form" method="POST" action="" class="space-y-3.5">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Tiêu đề ảnh *</label>
                    <input type="text" name="title" id="edit-title" required class="w-full py-2 px-3 border border-gray-200 rounded-xl text-xs focus:ring-blue-900">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Mô tả thay thế (Alt Text)</label>
                    <input type="text" name="alt_text" id="edit-alt-text" class="w-full py-2 px-3 border border-gray-200 rounded-xl text-xs focus:ring-blue-900">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Chuyển sang Thư mục khác *</label>
                    <select name="folder" id="edit-folder" required class="w-full py-2 px-3 border border-gray-200 rounded-xl text-xs focus:ring-blue-900">
                        @foreach($folders as $fKey => $fName)
                            <option value="{{ $fKey }}">{{ $fKey }} &mdash; {{ $fName }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Gắn Hạng phòng</label>
                        <select name="room_type_id" id="edit-room-type" class="w-full py-2 px-2.5 border border-gray-200 rounded-xl text-xs focus:ring-blue-900">
                            <option value="">-- Không gắn --</option>
                            @foreach($roomTypes as $rt)
                                <option value="{{ $rt->id }}">{{ $rt->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Gắn Dịch vụ</label>
                        <select name="service_id" id="edit-service" class="w-full py-2 px-2.5 border border-gray-200 rounded-xl text-xs focus:ring-blue-900">
                            <option value="">-- Không gắn --</option>
                            @foreach($services as $svc)
                                <option value="{{ $svc->id }}">{{ $svc->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-2">
                    <label class="flex items-center gap-2 cursor-pointer text-xs font-semibold text-gray-700">
                        <input type="checkbox" name="is_featured" id="edit-is-featured" value="1" class="rounded text-blue-900 focus:ring-blue-900">
                        <span>⭐ Đặt làm Ảnh đại diện</span>
                    </label>

                    <div class="flex items-center gap-1.5">
                        <label class="text-xs text-gray-500">Thứ tự:</label>
                        <input type="number" name="sort_order" id="edit-sort-order" min="0" class="w-16 py-1 px-2 border border-gray-200 rounded-lg text-xs text-center">
                    </div>
                </div>

                <div class="pt-3 border-t border-gray-100 flex justify-end gap-2">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 border border-gray-200 text-gray-600 font-semibold text-xs rounded-xl">Hủy</button>
                    <button type="submit" class="px-5 py-2 bg-blue-900 hover:bg-blue-800 text-white font-bold text-xs rounded-xl shadow">Lưu Thay Đổi</button>
                </div>
            </form>
        </div>
    </div>

    <!-- 7. MODAL XEM CHI TIẾT ẢNH / LIGHTBOX (PREVIEW MODAL) -->
    <div id="preview-modal" class="fixed inset-0 z-50 bg-black/90 backdrop-blur-md hidden items-center justify-center p-4">
        <div class="max-w-4xl w-full flex flex-col items-center space-y-4">
            <div class="w-full flex items-center justify-between text-white px-2">
                <div>
                    <h3 id="pv-title" class="text-sm font-bold truncate"></h3>
                    <span id="pv-meta" class="text-xs text-gray-400 font-mono"></span>
                </div>
                <div class="flex items-center gap-3">
                    <button type="button" id="pv-copy-btn" class="px-3 py-1 bg-white/10 hover:bg-white/20 text-white text-xs rounded-lg transition">
                        📋 Sao chép link
                    </button>
                    <button type="button" onclick="closePreviewModal()" class="text-gray-400 hover:text-white text-3xl font-bold">&times;</button>
                </div>
            </div>

            <div class="w-full max-h-[75vh] flex items-center justify-center overflow-hidden rounded-2xl bg-black/40 border border-white/10">
                <img id="pv-img" src="" alt="Preview" class="max-h-[75vh] w-auto max-w-full object-contain">
            </div>
        </div>
    </div>

    <!-- JavaScript Xử Lý Toàn Bộ Tương Tác Thư Viện -->
    <script>
        function openUploadModal() {
            const m = document.getElementById('upload-modal');
            m.classList.remove('hidden');
            m.classList.add('flex');
        }

        function closeUploadModal() {
            const m = document.getElementById('upload-modal');
            m.classList.add('hidden');
            m.classList.remove('flex');
        }

        function openEditModal(media) {
            const form = document.getElementById('edit-media-form');
            form.action = `/admin/media/${media.id}`;

            document.getElementById('edit-title').value = media.title || '';
            document.getElementById('edit-alt-text').value = media.alt_text || '';
            document.getElementById('edit-folder').value = media.folder || 'hotels/exterior';
            document.getElementById('edit-room-type').value = media.room_type_id || '';
            document.getElementById('edit-service').value = media.service_id || '';
            document.getElementById('edit-sort-order').value = media.sort_order || 0;
            document.getElementById('edit-is-featured').checked = !!media.is_featured;

            const m = document.getElementById('edit-modal');
            m.classList.remove('hidden');
            m.classList.add('flex');
        }

        function closeEditModal() {
            const m = document.getElementById('edit-modal');
            m.classList.add('hidden');
            m.classList.remove('flex');
        }

        function openPreviewModal(url, title, folder, dims, size, filename, mime) {
            document.getElementById('pv-img').src = url;
            document.getElementById('pv-title').textContent = title;
            document.getElementById('pv-meta').textContent = `${folder} | ${dims} | ${size} | ${filename}`;
            
            document.getElementById('pv-copy-btn').onclick = function() {
                copyToClipboard(url);
            };

            const m = document.getElementById('preview-modal');
            m.classList.remove('hidden');
            m.classList.add('flex');
        }

        function closePreviewModal() {
            const m = document.getElementById('preview-modal');
            m.classList.add('hidden');
            m.classList.remove('flex');
            document.getElementById('pv-img').src = '';
        }

        function handleFileSelect(input) {
            const list = document.getElementById('file-preview-list');
            if (input.files && input.files.length > 0) {
                list.innerHTML = `<strong>Đã chọn ${input.files.length} ảnh:</strong> ` + 
                    Array.from(input.files).map(f => `${f.name} (${Math.round(f.size/1024)} KB)`).join(', ');
            } else {
                list.innerHTML = '';
            }
        }

        function toggleSelectAll(master) {
            const boxes = document.querySelectorAll('.media-checkbox');
            boxes.forEach(b => b.checked = master.checked);
            updateSelectedCount();
        }

        function updateSelectedCount() {
            const checked = document.querySelectorAll('.media-checkbox:checked');
            const count = checked.length;
            const bar = document.getElementById('bulk-actions-bar');
            const counter = document.getElementById('selected-counter');

            if (counter) counter.textContent = count;

            if (count > 0) {
                bar.classList.remove('hidden');
                bar.classList.add('flex');
            } else {
                bar.classList.add('hidden');
                bar.classList.remove('flex');
            }
        }

        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                alert('📋 Đã sao chép liên kết ảnh vào clipboard:\n' + text);
            }).catch(() => {
                prompt('Sao chép đường dẫn:', text);
            });
        }

        // Đóng modal khi nhấn phím Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeUploadModal();
                closeEditModal();
                closePreviewModal();
            }
        });
    </script>
</x-admin-pms-layout>

