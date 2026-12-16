<x-admin-pms-layout title="Quản Lý Tài Khoản & Người Dùng - Khách Sạn 3 Miền PMS" breadcrumb="Quản Lý Tài Khoản & Phân Quyền">
    <div class="pms-card p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-bold text-xl sm:text-2xl text-slate-900 dark:text-white leading-tight flex items-center gap-2">
                <i data-lucide="users" class="w-6 h-6 text-blue-700 dark:text-amber-300"></i>
                <span>{{ __('Quản Lý Tài Khoản & Người Dùng') }}</span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">Danh sách tài khoản đăng ký trong cơ sở dữ liệu website</p>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('admin.database.index') }}" class="inline-flex items-center px-3.5 py-2 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-semibold text-xs sm:text-sm rounded-xl border border-indigo-200 transition gap-1.5">
                <i data-lucide="database" class="w-4 h-4"></i>
                <span>Xem Tổng Quan Database</span>
            </a>

            <form method="POST" action="{{ route('admin.users.clean-non-admin') }}" onsubmit="return confirm('⚠️ CẢNH BÁO:\n\nBạn có chắc chắn muốn xóa TẤT CẢ các tài khoản người dùng/Gmail thử nghiệm không?\n\n- Toàn bộ tài khoản khách sẽ bị xóa vĩnh viễn khỏi Database.\n- Tài khoản Quản trị viên (Admin) của bạn sẽ được giữ lại an toàn tuyệt đối.');">
                @csrf
                <button type="submit" class="inline-flex items-center px-3.5 py-2 bg-rose-600 hover:bg-rose-700 text-white font-semibold text-xs sm:text-sm rounded-xl shadow-sm transition gap-1.5">
                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                    <span>Xóa Tất Cả Tài Khoản Test (Giữ Admin)</span>
                </button>
            </form>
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

            @if(session('info'))
                <div class="p-4 bg-blue-50 border border-blue-200 text-blue-800 rounded-xl text-sm font-medium flex items-center gap-2">
                    <span class="text-lg">ℹ️</span>
                    <span>{{ session('info') }}</span>
                </div>
            @endif

            <!-- 3 Thẻ thống kê tài khoản -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm flex items-center justify-between">
                    <div>
                        <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Tổng Tài Khoản Trong DB</div>
                        <div class="text-2xl font-extrabold text-gray-800 mt-1">{{ number_format($stats['total']) }}</div>
                        <div class="text-xs text-gray-500 mt-0.5">Bao gồm cả Admin & Khách</div>
                    </div>
                    <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-xl font-bold">
                        👥
                    </div>
                </div>

                <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm flex items-center justify-between">
                    <div>
                        <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Tài Khoản Quản Trị (Admin)</div>
                        <div class="text-2xl font-extrabold text-blue-900 mt-1">{{ number_format($stats['admins']) }}</div>
                        <div class="text-xs text-blue-600 font-semibold mt-0.5">Được bảo vệ an toàn</div>
                    </div>
                    <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center text-xl font-bold">
                        👑
                    </div>
                </div>

                <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm flex items-center justify-between">
                    <div>
                        <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Tài Khoản Khách Hàng</div>
                        <div class="text-2xl font-extrabold text-emerald-600 mt-1">{{ number_format($stats['customers']) }}</div>
                        <div class="text-xs text-gray-500 mt-0.5">Có thể xóa hoặc dọn dẹp</div>
                    </div>
                    <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center text-xl font-bold">
                        👤
                    </div>
                </div>
            </div>

            <!-- Bộ lọc & Nâng phân quyền nhanh -->
            <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex flex-wrap gap-4 items-center justify-between">
                <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap gap-3 items-center w-full lg:w-auto">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm theo Gmail, Họ tên, ID..." class="rounded-lg border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500 w-64">

                    <select name="role" class="rounded-lg border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Tất cả vai trò</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Quản trị viên (Admin)</option>
                        <option value="customer" {{ request('role') == 'customer' ? 'selected' : '' }}>Khách hàng (Customer)</option>
                    </select>

                    <button type="submit" class="px-4 py-2 bg-blue-900 hover:bg-blue-800 text-white rounded-lg text-sm font-semibold transition">
                        Tìm kiếm &amp; Lọc
                    </button>
                    @if(request()->hasAny(['search', 'role']))
                        <a href="{{ route('admin.users.index') }}" class="text-sm text-gray-500 hover:text-gray-700 underline">Xóa lọc</a>
                    @endif
                </form>

                <form method="POST" action="{{ route('admin.users.promote-by-email') }}" class="flex flex-wrap gap-2 items-center w-full lg:w-auto" onsubmit="return confirm('Xác nhận nâng phân quyền tài khoản này từ User lên Quản trị viên (Admin)?');">
                    @csrf
                    <input type="email" name="email" required placeholder="Nhập email user cần nâng Admin..." class="rounded-lg border-indigo-300 text-sm focus:ring-indigo-500 focus:border-indigo-500 w-64">
                    <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-bold shadow-sm transition">
                        <span>👑</span>
                        <span>Nâng lên Admin</span>
                    </button>
                </form>
            </div>

            <!-- Bảng danh sách tài khoản trong database -->
            <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-600">
                        <thead class="text-xs uppercase bg-gray-50 text-gray-500 border-b border-gray-100">
                            <tr>
                                <th scope="col" class="px-6 py-4">ID</th>
                                <th scope="col" class="px-6 py-4">Họ và Tên</th>
                                <th scope="col" class="px-6 py-4">Địa Chỉ Email / Gmail</th>
                                <th scope="col" class="px-6 py-4">Vai Trò (Role)</th>
                                <th scope="col" class="px-6 py-4">Ngày Đăng Ký</th>
                                <th scope="col" class="px-6 py-4 text-right">Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($users as $u)
                                <tr class="hover:bg-gray-50 transition {{ $u->id === auth()->id() ? 'bg-blue-50/40' : '' }}">
                                    <td class="px-6 py-4 font-mono text-xs text-gray-400">
                                        #{{ $u->id }}
                                    </td>
                                    <td class="px-6 py-4 font-semibold text-gray-900">
                                        <div class="flex items-center gap-2">
                                            <span>{{ $u->name }}</span>
                                            @if($u->id === auth()->id())
                                                <span class="px-2 py-0.5 bg-blue-100 text-blue-800 text-[10px] font-bold rounded-full">Bạn</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 font-medium text-gray-800">
                                        <div class="flex items-center gap-2">
                                            <span class="text-gray-400">✉️</span>
                                            <span class="font-mono text-sm text-blue-900 font-semibold">{{ $u->email }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($u->isAdmin())
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-indigo-100 text-indigo-800 rounded-full text-xs font-bold">
                                                👑 Admin
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-gray-100 text-gray-700 rounded-full text-xs font-semibold">
                                                👤 Khách hàng
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-xs text-gray-500">
                                        {{ $u->created_at ? $u->created_at->format('d/m/Y H:i') : 'N/A' }}
                                    </td>
                                    <td class="px-6 py-4 text-right space-x-2">
                                        @if($u->id !== auth()->id())
                                            <!-- Đổi quyền -->
                                            <form method="POST" action="{{ route('admin.users.role', $u->id) }}" class="inline" onsubmit="return confirm('{{ $u->isAdmin() ? "Bạn có chắc chắn muốn hạ quyền tài khoản [{$u->email}] về Khách hàng?" : "Bạn có chắc chắn muốn nâng phân quyền tài khoản [{$u->email}] từ User lên Quản trị viên (Admin)?" }}');">
                                                @csrf
                                                <input type="hidden" name="role" value="{{ $u->isAdmin() ? 'customer' : 'admin' }}">
                                                @if($u->isAdmin())
                                                    <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1 bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 text-xs font-semibold rounded transition" title="Chuyển về khách hàng">
                                                        ↓ Hạ xuống Khách
                                                    </button>
                                                @else
                                                    <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded shadow-sm transition" title="Nâng phân quyền từ User lên Admin">
                                                        👑 Nâng lên Admin
                                                    </button>
                                                @endif
                                            </form>

                                            <!-- Nút Xóa tài khoản -->
                                            <form method="POST" action="{{ route('admin.users.destroy', $u->id) }}" class="inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa tài khoản [{{ $u->email }}] khỏi hệ thống?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center px-2.5 py-1 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold rounded transition">
                                                    🗑️ Xóa
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs text-gray-400 italic font-medium">Đang đăng nhập</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                                        <div class="text-3xl mb-2">📭</div>
                                        <div>Không tìm thấy tài khoản nào phù hợp với tìm kiếm.</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($users->hasPages())
                    <div class="p-4 border-t border-gray-100">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-admin-pms-layout>

