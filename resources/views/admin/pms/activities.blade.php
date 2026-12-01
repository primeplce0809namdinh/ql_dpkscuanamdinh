<x-admin-pms-layout title="Nhật Ký Hoạt Động - Khách Sạn 3 Miền PMS" breadcrumb="Nhật Ký Hoạt Động">
    <div class="pms-card p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <h1 class="font-bold text-xl sm:text-2xl text-slate-900 dark:text-white flex items-center gap-2">
                <i data-lucide="history" class="w-5 h-5 text-purple-600 dark:text-amber-300"></i>
                <span>Nhật Ký Hoạt Động Hệ Thống</span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">Theo dõi toàn bộ diễn biến đặt phòng, check-in, check-out, thanh toán, dịch vụ và đánh giá thực tế</p>
        </div>

        <div class="flex flex-wrap items-center gap-1.5 text-xs font-semibold">
            @php
                $types = ['' => 'Tất cả', 'Tạo đặt phòng' => 'Đặt phòng', 'Check-in' => 'Check-in', 'Check-out' => 'Check-out', 'Thanh toán' => 'Thanh toán', 'Dịch vụ' => 'Dịch vụ', 'Đánh giá' => 'Đánh giá', 'Hủy đơn' => 'Hủy đơn'];
            @endphp
            @foreach($types as $key => $label)
                <a href="{{ route('admin.activities.index', $key !== '' ? ['type' => $key] : []) }}"
                   class="px-3 py-1.5 rounded-xl transition {{ ($typeFilter ?? '') === $key ? 'bg-blue-900 text-white shadow-sm' : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-200' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="pms-card p-5 space-y-3">
        @forelse($activities as $act)
            <a href="{{ $act['url'] }}" class="flex items-start justify-between gap-4 p-4 rounded-2xl bg-slate-50/80 dark:bg-slate-800/50 hover:bg-blue-50/70 dark:hover:bg-slate-800 transition border border-slate-100 dark:border-slate-700/60">
                <div class="flex items-start gap-3 min-w-0">
                    <span class="w-2.5 h-2.5 rounded-full mt-1.5 shrink-0 bg-blue-600"></span>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="text-[10.5px] font-bold uppercase tracking-wide px-2 py-0.5 rounded-full bg-blue-100 text-blue-800">{{ $act['type'] }}</span>
                            <span class="text-xs font-bold text-slate-900 dark:text-white">{{ $act['content'] }}</span>
                        </div>
                        <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">
                            Người thực hiện: <strong class="text-slate-700 dark:text-slate-200">{{ $act['actor'] }}</strong> &bull; Trạng thái: <strong>{{ $act['status'] }}</strong>
                        </div>
                    </div>
                </div>
                <div class="text-right shrink-0 text-[11px] text-slate-400 whitespace-nowrap">
                    <div class="font-semibold text-slate-600 dark:text-slate-300">{{ $act['time']?->timezone('Asia/Ho_Chi_Minh')->format('H:i - d/m/Y') }}</div>
                    <div>{{ $act['time']?->timezone('Asia/Ho_Chi_Minh')->locale('vi')->diffForHumans() }}</div>
                </div>
            </a>
        @empty
            <div class="py-12 text-center text-slate-400 text-sm">
                Không có hoạt động nào phù hợp với bộ lọc hiện tại.
            </div>
        @endforelse
    </div>
</x-admin-pms-layout>
