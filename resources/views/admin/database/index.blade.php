<x-admin-pms-layout title="Tổng Quan Cơ Sở Dữ Liệu - Khách Sạn 3 Miền PMS" breadcrumb="Tổng Quan Cơ Sở Dữ Liệu">
    <div class="pms-card p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-bold text-xl sm:text-2xl text-slate-900 dark:text-white leading-tight flex items-center gap-2">
                <i data-lucide="database" class="w-6 h-6 text-indigo-600 dark:text-amber-300"></i>
                <span>{{ __('Tổng Quan Cơ Sở Dữ Liệu (Database)') }}</span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">Xem thống kê các bảng dữ liệu, số lượng bản ghi và thông tin kết nối</p>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-semibold text-xs transition gap-1.5">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Về Dashboard</span>
            </a>
            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center px-4 py-2 bg-blue-900 hover:bg-blue-800 text-white font-semibold text-xs sm:text-sm rounded-xl shadow-sm transition gap-1.5">
                <i data-lucide="users" class="w-4 h-4"></i>
                <span>Quản Lý Tài Khoản</span>
            </a>
        </div>
    </div>

    <div>
        <div class="space-y-6">
            <!-- Thông tin kết nối CSDL -->
            <div class="bg-gradient-to-r from-slate-900 to-indigo-950 rounded-2xl p-6 text-white shadow-lg">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <span class="px-3 py-1 bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 rounded-full text-xs font-bold uppercase tracking-wider">
                            🟢 Đang kết nối ổn định
                        </span>
                        <h3 class="text-2xl font-black mt-2">Cơ sở dữ liệu: <span class="text-amber-400 font-mono">{{ $dbConfig['database'] }}</span></h3>
                        <p class="text-xs text-slate-300 mt-1">
                            Driver: <strong class="text-white">{{ strtoupper($dbConfig['driver']) }}</strong>
                            @if(!empty($dbConfig['file_size']))
                                &bull; Dung lượng: <strong class="text-white">{{ $dbConfig['file_size'] }}</strong>
                            @else
                                &bull; Host: {{ $dbConfig['host'] }}:{{ $dbConfig['port'] }}
                            @endif
                            &bull; Tổng: {{ number_format($dbConfig['total_rows'] ?? 0) }} bản ghi / {{ $dbConfig['table_count'] ?? count($tables) }} bảng
                        </p>
                    </div>

                    <div class="flex gap-3">
                        <a href="{{ route('admin.users.index') }}" class="px-4 py-2.5 bg-white text-slate-900 font-bold text-xs rounded-xl shadow hover:bg-slate-100 transition inline-flex items-center gap-2">
                            <span>Quản lý Tài khoản / Gmail &rarr;</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Lưới các bảng trong Database -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($tables as $t)
                    <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between">
                                <span class="font-mono text-xs px-2.5 py-1 bg-slate-100 text-slate-700 rounded-lg font-bold">
                                    {{ $t['name'] }}
                                </span>
                                <span class="text-2xl font-black text-blue-900">
                                    {{ number_format($t['count']) }} <span class="text-xs font-normal text-gray-500">dòng</span>
                                </span>
                            </div>

                            <h4 class="font-bold text-gray-900 mt-3 text-base">{{ $t['label'] }}</h4>
                            <p class="text-xs text-gray-500 mt-1 line-clamp-2">{{ $t['description'] }}</p>
                        </div>

                        <div class="pt-4 mt-4 border-t border-gray-100 flex items-center justify-between">
                            <span class="text-xs text-gray-400">Bảng CSDL</span>
                            @if($t['manage_route'])
                                <a href="{{ $t['manage_route'] }}" class="text-xs font-bold text-blue-900 hover:text-blue-700 hover:underline inline-flex items-center gap-1">
                                    <span>Xem & Quản lý</span>
                                    <span>&rarr;</span>
                                </a>
                            @else
                                <span class="text-xs text-gray-400 italic">Dữ liệu liên kết</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-admin-pms-layout>

