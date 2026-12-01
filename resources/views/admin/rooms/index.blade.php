<x-admin-pms-layout title="Quản Lý Phòng Cụ Thể - Khách Sạn 3 Miền PMS" breadcrumb="Quản Lý Phòng Cụ Thể">
    <div class="pms-card p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-bold text-xl sm:text-2xl text-slate-900 dark:text-white leading-tight">
                {{ __('Quản Lý Phòng Cụ Thể') }}
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">Danh sách các phòng vật lý thực tế trong khách sạn</p>
        </div>
        <div class="flex items-center gap-2.5 flex-wrap">
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-semibold text-xs transition gap-1.5">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Về Dashboard</span>
            </a>
            <a href="{{ route('admin.rooms.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-900 hover:bg-blue-800 text-white font-semibold text-xs sm:text-sm rounded-xl shadow-sm transition gap-1.5">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Thêm Phòng Mới</span>
            </a>
        </div>
    </div>

    <div class="space-y-6">
        <div class="space-y-6">
            @if(session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm font-medium flex items-center gap-2">
                    ✅ {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-sm font-medium flex items-center gap-2">
                    ⚠️ {{ session('error') }}
                </div>
            @endif

            <!-- Bộ lọc phòng -->
            <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex flex-wrap gap-4 items-center justify-between">
                <form method="GET" action="{{ route('admin.rooms.index') }}" class="flex flex-wrap gap-3 items-center w-full sm:w-auto">
                    <select name="room_type_id" class="rounded-lg border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Tất cả loại phòng</option>
                        @foreach($roomTypes as $rt)
                            <option value="{{ $rt->id }}" {{ request('room_type_id') == $rt->id ? 'selected' : '' }}>{{ $rt->name }}</option>
                        @endforeach
                    </select>

                    <select name="status" class="rounded-lg border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Tất cả trạng thái</option>
                        <option value="Clean" {{ request('status') == 'Clean' ? 'selected' : '' }}>Sẵn sàng (Clean)</option>
                        <option value="Occupied" {{ request('status') == 'Occupied' ? 'selected' : '' }}>Đang có khách (Occupied)</option>
                        <option value="Dirty" {{ request('status') == 'Dirty' ? 'selected' : '' }}>Cần dọn dẹp (Dirty)</option>
                        <option value="OOO" {{ request('status') == 'OOO' ? 'selected' : '' }}>Bảo trì (OOO)</option>
                    </select>

                    <button type="submit" class="px-4 py-2 bg-gray-800 hover:bg-gray-700 text-white rounded-lg text-sm font-medium transition">
                        Lọc
                    </button>
                    @if(request()->hasAny(['room_type_id', 'status']))
                        <a href="{{ route('admin.rooms.index') }}" class="text-sm text-gray-500 hover:text-gray-700 underline">Xóa lọc</a>
                    @endif
                </form>
            </div>

            <!-- Bảng danh sách phòng -->
            <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-600">
                        <thead class="text-xs uppercase bg-gray-50 text-gray-500 border-b border-gray-100">
                            <tr>
                                <th scope="col" class="px-6 py-4">Số Phòng</th>
                                <th scope="col" class="px-6 py-4">Tầng</th>
                                <th scope="col" class="px-6 py-4">Thuộc Loại Phòng</th>
                                <th scope="col" class="px-6 py-4">Giá ngày</th>
                                <th scope="col" class="px-6 py-4">Trạng Thái Phòng</th>
                                <th scope="col" class="px-6 py-4 text-right">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($rooms as $room)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 font-bold text-gray-900 text-base">
                                        {{ $room->room_number }}
                                    </td>
                                    <td class="px-6 py-4">
                                        {{ $room->floor ?? 'N/A' }}
                                    </td>
                                    <td class="px-6 py-4 font-medium text-gray-800">
                                        {{ $room->roomType->name ?? 'Chưa phân loại' }}
                                    </td>
                                    <td class="px-6 py-4 font-semibold text-blue-900">
                                        {{ number_format($room->roomType->price_per_day ?? 0, 0, ',', '.') }}đ
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($room->status === 'Clean')
                                            <span class="px-2.5 py-1 bg-emerald-100 text-emerald-800 rounded-full text-xs font-semibold">
                                                🟢 Sẵn sàng đón khách
                                            </span>
                                        @elseif($room->status === 'Occupied')
                                            <span class="px-2.5 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold">
                                                🔵 Đang có khách ở
                                            </span>
                                        @elseif($room->status === 'Dirty')
                                            <span class="px-2.5 py-1 bg-amber-100 text-amber-800 rounded-full text-xs font-semibold">
                                                🟠 Cần dọn phòng
                                            </span>
                                        @elseif($room->status === 'OOO')
                                            <span class="px-2.5 py-1 bg-rose-100 text-rose-800 rounded-full text-xs font-semibold">
                                                🔴 Tạm ngưng / Bảo trì
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right space-x-2">
                                        <a href="{{ route('admin.rooms.edit', $room->id) }}" class="text-indigo-600 hover:text-indigo-900 font-medium text-xs">
                                            Sửa
                                        </a>
                                        <form method="POST" action="{{ route('admin.rooms.destroy', $room->id) }}" class="inline" onsubmit="return confirm('Bạn có chắc muốn xóa phòng này?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-600 hover:text-rose-900 font-medium text-xs">
                                                Xóa
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-gray-400">
                                        Chưa có phòng cụ thể nào phù hợp.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($rooms->hasPages())
                    <div class="p-4 border-t border-gray-100">
                        {{ $rooms->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-admin-pms-layout>
