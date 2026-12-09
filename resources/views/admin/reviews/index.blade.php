<x-admin-pms-layout title="Quản Lý Bình Luận & Đánh Giá - Khách Sạn 3 Miền PMS" breadcrumb="Quản Lý Bình Luận & Đánh Giá">
    <div class="pms-card p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-bold text-xl sm:text-2xl text-slate-900 dark:text-white leading-tight flex items-center gap-2">
                <i data-lucide="star" class="w-5 h-5 text-amber-500"></i>
                <span>{{ __('Quản Lý Bình Luận & Đánh Giá') }}</span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">Dữ liệu đánh giá của khách hàng lưu trữ trong bảng <code class="font-mono bg-slate-100 px-1 py-0.5 rounded text-xs text-blue-900">reviews</code> của Database</p>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('admin.database.index') }}" class="inline-flex items-center px-3.5 py-2 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-semibold text-xs sm:text-sm rounded-xl border border-indigo-200 transition gap-1.5">
                <i data-lucide="database" class="w-4 h-4"></i>
                <span>Xem Tổng Quan Database</span>
            </a>

            @if($stats['total'] > 0)
                <form method="POST" action="{{ route('admin.reviews.delete-all') }}" onsubmit="return confirm('⚠️ CẢNH BÁO NGUY HIỂM:\n\nBạn có chắc chắn muốn XÓA TOÀN BỘ tất cả các bình luận và đánh giá trong cơ sở dữ liệu không?\n\nToàn bộ bình luận sẽ bị xóa vĩnh viễn và điểm rating của các phòng sẽ được đặt lại về 0!');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center px-3.5 py-2 bg-rose-600 hover:bg-rose-700 text-white font-semibold text-xs sm:text-sm rounded-xl shadow-sm transition gap-1.5">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                        <span>Xóa Toàn Bộ Bình Luận</span>
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div>
        <div class="space-y-6">
            @if(session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm font-medium flex items-center gap-2">
                    <span class="text-lg">✅</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-sm font-medium flex items-center gap-2">
                    <span class="text-lg">⚠️</span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- 4 Thẻ thống kê bình luận trong Database -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm flex items-center justify-between">
                    <div>
                        <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Tổng Đánh Giá Trong DB</div>
                        <div class="text-2xl font-extrabold text-gray-800 mt-1">{{ number_format($stats['total']) }}</div>
                        <div class="text-xs text-gray-500 mt-0.5">Bảng <code class="font-mono text-blue-800">reviews</code></div>
                    </div>
                    <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-xl font-bold">
                        💬
                    </div>
                </div>

                <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm flex items-center justify-between">
                    <div>
                        <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Điểm Đánh Giá TB</div>
                        <div class="text-2xl font-extrabold text-amber-500 mt-1 flex items-center gap-1">
                            <span>{{ number_format($stats['avg_rating'], 1) }}</span>
                            <span class="text-sm font-normal text-gray-400">/ 5.0</span>
                        </div>
                        <div class="text-xs text-amber-600 font-semibold mt-0.5">⭐⭐⭐⭐⭐</div>
                    </div>
                    <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center text-xl font-bold">
                        ⭐
                    </div>
                </div>

                <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm flex items-center justify-between">
                    <div>
                        <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Đánh Giá 5 Sao Hoàn Hảo</div>
                        <div class="text-2xl font-extrabold text-emerald-600 mt-1">{{ number_format($stats['five_star']) }}</div>
                        <div class="text-xs text-emerald-700 font-semibold mt-0.5">
                            {{ $stats['total'] > 0 ? round(($stats['five_star'] / $stats['total']) * 100) : 0 }}% tỷ lệ hài lòng
                        </div>
                    </div>
                    <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center text-xl font-bold">
                        🏆
                    </div>
                </div>

                <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm flex items-center justify-between">
                    <div>
                        <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Từ Tài Khoản Đăng Ký</div>
                        <div class="text-2xl font-extrabold text-indigo-700 mt-1">{{ number_format($stats['with_account']) }}</div>
                        <div class="text-xs text-gray-500 mt-0.5">Gắn mã <code class="font-mono text-indigo-800">user_id</code></div>
                    </div>
                    <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center text-xl font-bold">
                        👤
                    </div>
                </div>
            </div>

            <!-- Bộ lọc & Tìm kiếm đánh giá -->
            <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex flex-wrap gap-4 items-center justify-between">
                <form method="GET" action="{{ route('admin.reviews.index') }}" class="flex flex-wrap gap-3 items-center w-full">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm theo tên khách, tiêu đề, nội dung..." class="rounded-lg border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500 w-72">

                    <select name="rating" class="rounded-lg border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Tất cả số sao</option>
                        <option value="5" {{ request('rating') == '5' ? 'selected' : '' }}>⭐⭐⭐⭐⭐ 5 sao</option>
                        <option value="4" {{ request('rating') == '4' ? 'selected' : '' }}>⭐⭐⭐⭐ 4 sao</option>
                        <option value="3" {{ request('rating') == '3' ? 'selected' : '' }}>⭐⭐⭐ 3 sao</option>
                        <option value="2" {{ request('rating') == '2' ? 'selected' : '' }}>⭐⭐ 2 sao</option>
                        <option value="1" {{ request('rating') == '1' ? 'selected' : '' }}>⭐ 1 sao</option>
                    </select>

                    <select name="room_type_id" class="rounded-lg border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500 max-w-xs">
                        <option value="">Tất cả hạng phòng</option>
                        @foreach($roomTypes as $rt)
                            <option value="{{ $rt->id }}" {{ request('room_type_id') == $rt->id ? 'selected' : '' }}>
                                {{ $rt->name }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="px-4 py-2 bg-blue-900 hover:bg-blue-800 text-white rounded-lg text-sm font-semibold transition">
                        Tìm kiếm & Lọc
                    </button>

                    @if(request()->hasAny(['search', 'rating', 'room_type_id']))
                        <a href="{{ route('admin.reviews.index') }}" class="text-sm text-gray-500 hover:text-gray-700 underline">Xóa lọc</a>
                    @endif
                </form>
            </div>

            <!-- Bảng danh sách đánh giá -->
            <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100">
                <form id="bulkDeleteForm" method="POST" action="{{ route('admin.reviews.bulk-delete') }}" onsubmit="return confirm('Bạn có chắc muốn xóa các bình luận đã chọn?');">
                    @csrf
                    <div class="p-4 border-b border-gray-100 bg-gray-50 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <input type="checkbox" id="selectAllCheckbox" onclick="toggleSelectAll(this)" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <label for="selectAllCheckbox" class="text-xs font-semibold text-gray-700 cursor-pointer">Chọn tất cả trên trang này</label>
                        </div>
                        <button type="submit" id="bulkDeleteBtn" disabled class="px-3 py-1.5 bg-rose-600 hover:bg-rose-700 disabled:opacity-40 disabled:cursor-not-allowed text-white text-xs font-bold rounded-lg transition shadow-sm">
                            🗑️ Xóa các bình luận đã chọn
                        </button>
                    </div>
                </form>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-600">
                            <thead class="text-xs uppercase bg-gray-50 text-gray-500 border-b border-gray-100">
                                <tr>
                                    <th scope="col" class="px-4 py-3.5 w-10"></th>
                                    <th scope="col" class="px-6 py-3.5">Khách Hàng & Tài Khoản</th>
                                    <th scope="col" class="px-6 py-3.5">Hạng Phòng</th>
                                    <th scope="col" class="px-6 py-3.5">Đánh Giá (Sao)</th>
                                    <th scope="col" class="px-6 py-3.5">Nội Dung Nhận Xét</th>
                                    <th scope="col" class="px-6 py-3.5">Thời Gian</th>
                                    <th scope="col" class="px-6 py-3.5 text-right">Thao Tác</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($reviews as $rev)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-4 py-4">
                                            <input type="checkbox" name="ids[]" form="bulkDeleteForm" value="{{ $rev->id }}" class="review-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500" onchange="updateBulkBtnState()">
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="font-bold text-gray-900 flex items-center gap-1.5">
                                                <span>{{ $rev->guest_name }}</span>
                                                @if($rev->is_verified)
                                                    <span class="text-emerald-600 text-xs" title="Đã xác thực lưu trú">✓</span>
                                                @endif
                                            </div>
                                            @if($rev->user)
                                                <div class="text-xs text-blue-900 font-mono mt-0.5">
                                                    ✉️ {{ $rev->user->email }}
                                                </div>
                                            @else
                                                <div class="text-[11px] text-gray-400 italic mt-0.5">
                                                    Khách vãng lai
                                                </div>
                                            @endif
                                            @if($rev->trip_type)
                                                <span class="inline-block mt-1 px-2 py-0.5 bg-slate-100 text-slate-600 text-[10px] font-semibold rounded">
                                                    🏷️ {{ $rev->trip_type }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">
                                            @if($rev->roomType)
                                                <a href="{{ route('rooms.show', $rev->roomType->id) }}" target="_blank" class="font-semibold text-blue-900 hover:underline">
                                                    {{ $rev->roomType->name }}
                                                </a>
                                                <div class="text-xs text-gray-400 mt-0.5">
                                                    Mã: #{{ $rev->roomType->id }} &bull; {{ $rev->roomType->location ?? 'Toàn quốc' }}
                                                </div>
                                            @else
                                                <span class="text-gray-400 italic">Hạng phòng đã xóa</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-1 text-amber-500 font-bold">
                                                @for($i = 1; $i <= 5; $i++)
                                                    @if($i <= $rev->rating)
                                                        <span>★</span>
                                                    @else
                                                        <span class="text-gray-300">★</span>
                                                    @endif
                                                @endfor
                                                <span class="ml-1 text-xs text-gray-700">({{ $rev->rating }}/5)</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 max-w-md">
                                            @if($rev->title)
                                                <div class="font-bold text-gray-900 text-xs mb-1">
                                                    "{{ $rev->title }}"
                                                </div>
                                            @endif
                                            <p class="text-xs text-gray-600 leading-relaxed line-clamp-3">
                                                {{ $rev->comment }}
                                            </p>
                                        </td>
                                        <td class="px-6 py-4 text-xs text-gray-500 whitespace-nowrap">
                                            <div>{{ $rev->created_at ? $rev->created_at->format('d/m/Y') : 'N/A' }}</div>
                                            <div class="text-[11px] text-gray-400">{{ $rev->created_at ? $rev->created_at->format('H:i') : '' }}</div>
                                        </td>
                                        <td class="px-6 py-4 text-right whitespace-nowrap">
                                            <form method="POST" action="{{ route('admin.reviews.destroy', $rev->id) }}" class="inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa vĩnh viễn bình luận này khỏi Database?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center px-2.5 py-1 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold rounded transition" title="Xóa bình luận">
                                                    🗑️ Xóa
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-6 py-12 text-center text-gray-400">
                                            Không có đánh giá hay bình luận nào trong Database phù hợp với bộ lọc.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                @if($reviews->hasPages())
                    <div class="p-4 border-t border-gray-100">
                        {{ $reviews->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        function toggleSelectAll(master) {
            const checkboxes = document.querySelectorAll('.review-checkbox');
            checkboxes.forEach(cb => cb.checked = master.checked);
            updateBulkBtnState();
        }

        function updateBulkBtnState() {
            const checked = document.querySelectorAll('.review-checkbox:checked');
            const btn = document.getElementById('bulkDeleteBtn');
            if (btn) {
                btn.disabled = checked.length === 0;
            }
        }
    </script>
</x-admin-pms-layout>

