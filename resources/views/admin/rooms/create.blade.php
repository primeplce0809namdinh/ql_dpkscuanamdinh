<x-admin-pms-layout title="Thêm Phòng Cụ Thể Mới - Khách Sạn 3 Miền PMS" breadcrumb="Thêm Phòng Cụ Thể">
    <div class="pms-card p-5 flex items-center justify-between gap-4">
        <h1 class="font-bold text-xl sm:text-2xl text-slate-900 dark:text-white leading-tight">
            {{ __('Thêm Phòng Cụ Thể Mới') }}
        </h1>
        <a href="{{ route('admin.rooms.index') }}" class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-slate-600 hover:text-slate-900">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Quay lại danh sách</span>
        </a>
    </div>

    <div class="py-2">
        <div class="max-w-2xl mx-auto">
            <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100 p-8">
                <form method="POST" action="{{ route('admin.rooms.store') }}" class="space-y-6">
                    @csrf

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Số Phòng / Mã Phòng *</label>
                        <input type="text" name="room_number" value="{{ old('room_number') }}" required placeholder="Ví dụ: 101 (hoặc nhập nhiều phòng phân tách bởi dấu phẩy: 101, 102, 103)" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                        <p class="text-xs text-gray-500 mt-1">💡 Mẹo: Nhập <code>101, 102, 103</code> để hệ thống tự động thêm nhiều phòng cùng lúc!</p>
                        @error('room_number') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Hạng / Loại Phòng *</label>
                        <select name="room_type_id" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                            <option value="">-- Chọn loại phòng --</option>
                            @foreach($roomTypes as $rt)
                                <option value="{{ $rt->id }}" {{ old('room_type_id') == $rt->id ? 'selected' : '' }}>
                                    {{ $rt->name }} ({{ number_format($rt->price_per_day, 0, ',', '.') }}đ/ngày)
                                </option>
                            @endforeach
                        </select>
                        @error('room_type_id') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Tầng / Khu vực</label>
                        <input type="text" name="floor" value="{{ old('floor') }}" placeholder="Ví dụ: Tầng 1, Khu A, Villa..." class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Trạng thái phòng *</label>
                        <select name="status" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                            <option value="Clean" {{ old('status') == 'Clean' ? 'selected' : '' }}>Sẵn sàng đón khách (Clean)</option>
                            <option value="Dirty" {{ old('status') == 'Dirty' ? 'selected' : '' }}>Cần dọn dẹp (Dirty)</option>
                            <option value="Occupied" {{ old('status') == 'Occupied' ? 'selected' : '' }}>Đang có khách ở (Occupied)</option>
                            <option value="OOO" {{ old('status') == 'OOO' ? 'selected' : '' }}>Bảo trì / Ngưng hoạt động (OOO)</option>
                        </select>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                        <a href="{{ route('admin.rooms.index') }}" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-lg transition">Hủy</a>
                        <button type="submit" class="px-5 py-2.5 bg-blue-900 hover:bg-blue-800 text-white text-sm font-semibold rounded-lg shadow-sm transition">Lưu Phòng</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-admin-pms-layout>
