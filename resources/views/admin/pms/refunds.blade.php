<x-admin-pms-layout
    title="Hoàn Tiền & Giao Dịch Khách Hàng - Khách Sạn 3 Miền PMS"
    breadcrumb="Hoàn Tiền & Giao Dịch"
>
    <div class="pms-card p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-bold text-xl sm:text-2xl text-slate-900 dark:text-white flex items-center gap-2">
                <i data-lucide="rotate-ccw" class="w-5 h-5 text-amber-500"></i>
                <span>Quản Lý Hoàn Tiền &amp; Giao Dịch Khách Hàng</span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
                Xét duyệt yêu cầu hủy phòng / hoàn tiền từ cổng thành viên và đối soát giao dịch thanh toán thực tế
            </p>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('admin.services-invoices.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 text-slate-800 dark:text-slate-100 text-xs font-bold transition">
                <i data-lucide="receipt" class="w-4 h-4 text-blue-600"></i>
                <span>Hóa đơn &amp; Dịch vụ</span>
            </a>
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-navy-900 hover:bg-navy-800 text-white text-xs font-bold transition">
                <i data-lucide="layout-dashboard" class="w-4 h-4 text-amber-300"></i>
                <span>Về Dashboard</span>
            </a>
        </div>
    </div>

    <!-- KPI Tóm tắt Hoàn tiền -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="pms-card p-4">
            <div class="text-xs font-semibold text-slate-500">Yêu cầu chờ duyệt</div>
            <div class="text-2xl font-extrabold text-amber-600 mt-1">{{ $summary['pending_count'] }}</div>
        </div>
        <div class="pms-card p-4">
            <div class="text-xs font-semibold text-slate-500">Đã duyệt / Chờ chuyển khoản</div>
            <div class="text-2xl font-extrabold text-blue-700 mt-1">{{ $summary['approved_count'] }}</div>
        </div>
        <div class="pms-card p-4">
            <div class="text-xs font-semibold text-slate-500">Đã chuyển hoàn thành công</div>
            <div class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $summary['completed_count'] }}</div>
        </div>
        <div class="pms-card p-4">
            <div class="text-xs font-semibold text-slate-500">Tổng tiền đã duyệt / hoàn</div>
            <div class="text-2xl font-extrabold text-slate-900 dark:text-white mt-1">{{ number_format($summary['total_refunded'], 0, ',', '.') }}đ</div>
        </div>
    </div>

    <!-- Bộ lọc & Bảng Yêu cầu hoàn tiền -->
    <div class="pms-card overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-800 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-extrabold text-slate-900 dark:text-white">Danh Sách Yêu Cầu Hoàn Tiền (Refund Requests)</h2>
                <p class="text-[11px] text-slate-500">Dữ liệu đồng bộ trực tiếp từ mục "Hoàn tiền &amp; Hủy phòng" của khách hàng</p>
            </div>

            <form method="GET" action="{{ route('admin.refunds.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="text" name="search" value="{{ $search }}" placeholder="Mã YC, mã đơn, SĐT, tên, STK..." class="rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-800 px-3 py-1.5 text-xs">
                <select name="status" class="rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-800 px-3 py-1.5 text-xs">
                    <option value="">Tất cả trạng thái</option>
                    <option value="Pending" {{ $statusFilter === 'Pending' ? 'selected' : '' }}>Chờ duyệt</option>
                    <option value="Approved" {{ $statusFilter === 'Approved' ? 'selected' : '' }}>Đã duyệt</option>
                    <option value="Completed" {{ $statusFilter === 'Completed' ? 'selected' : '' }}>Đã chuyển hoàn</option>
                    <option value="Rejected" {{ $statusFilter === 'Rejected' ? 'selected' : '' }}>Từ chối</option>
                </select>
                <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-navy-900 text-white text-xs font-bold">Lọc</button>
                @if($search !== '' || $statusFilter !== '')
                    <a href="{{ route('admin.refunds.index') }}" class="px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600">Đặt lại</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 dark:bg-slate-800 text-[11px] uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Yêu cầu / Đơn</th>
                        <th class="px-4 py-3">Khách hàng</th>
                        <th class="px-4 py-3">Tài khoản nhận hoàn</th>
                        <th class="px-4 py-3 text-right">Số tiền yêu cầu</th>
                        <th class="px-4 py-3">Lý do &amp; Trạng thái</th>
                        <th class="px-4 py-3 text-right">Xử lý nghiệp vụ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($refundRequests as $refund)
                        @php
                            $badge = $refund->status_badge;
                            $res = $refund->reservation;
                            $guestName = $refund->user?->name ?? $res?->guest?->name ?? 'Khách hàng';
                            $guestEmail = $refund->user?->email ?? $res?->guest?->email ?? '';
                        @endphp
                        <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40 align-top">
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <div class="font-extrabold text-slate-900 dark:text-white">#YC-{{ $refund->id }}</div>
                                <a href="{{ route('admin.reservations.show', $refund->reservation_id) }}" class="text-blue-700 dark:text-amber-300 font-bold hover:underline">
                                    Đơn #{{ $refund->reservation_id }}
                                </a>
                                <div class="text-[10px] text-slate-400 mt-0.5">{{ $refund->created_at?->timezone('Asia/Ho_Chi_Minh')->format('H:i d/m/Y') }}</div>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="font-bold text-slate-900 dark:text-white">{{ $guestName }}</div>
                                <div class="text-[11px] text-slate-500">{{ $guestEmail }}</div>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="font-bold text-slate-800 dark:text-slate-200">{{ $refund->bank_name }}</div>
                                <div class="font-mono text-slate-600 dark:text-slate-300">{{ $refund->bank_account_number }}</div>
                                <div class="text-[11px] text-slate-500">{{ $refund->bank_account_holder }}</div>
                            </td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                <div class="font-extrabold text-slate-900 dark:text-white">{{ number_format((float) $refund->requested_amount, 0, ',', '.') }}đ</div>
                                @if($refund->approved_amount !== null)
                                    <div class="text-[11px] font-bold text-emerald-600">Duyệt: {{ number_format((float) $refund->approved_amount, 0, ',', '.') }}đ</div>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 max-w-xs">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[10.5px] font-bold mb-1.5 {{ $badge['badge_class'] }}">
                                    {{ $badge['label'] }}
                                </span>
                                <p class="text-slate-600 dark:text-slate-300">{{ $refund->reason }}</p>
                                @if($refund->admin_note)
                                    <p class="text-[11px] text-slate-400 mt-1">Ghi chú: {{ $refund->admin_note }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-right min-w-[230px]">
                                @if(in_array($refund->status, ['Pending', 'Approved'], true))
                                    <form method="POST" class="space-y-1.5">
                                        @csrf
                                        <div class="flex items-center gap-1.5 justify-end">
                                            <input type="number" name="approved_amount" step="1000" min="0" value="{{ (int) ($refund->approved_amount ?? $refund->requested_amount) }}" class="w-28 rounded-lg border border-slate-300 px-2 py-1 text-xs text-right" title="Số tiền duyệt hoàn">
                                            <input type="text" name="admin_note" placeholder="Ghi chú Admin..." class="w-32 rounded-lg border border-slate-300 px-2 py-1 text-xs">
                                        </div>
                                        <div class="flex items-center gap-1.5 justify-end flex-wrap">
                                            @if($refund->status === 'Pending')
                                                <button type="submit" formaction="{{ route('admin.refunds.approve', $refund->id) }}" class="px-2.5 py-1 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-bold">
                                                    Duyệt hoàn
                                                </button>
                                            @endif
                                            <button type="submit" formaction="{{ route('admin.refunds.complete', $refund->id) }}" class="px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold">
                                                Đã chuyển tiền
                                            </button>
                                            @if($refund->status === 'Pending')
                                                <button type="submit" formaction="{{ route('admin.refunds.reject', $refund->id) }}" class="px-2.5 py-1 rounded-lg bg-rose-600 hover:bg-rose-700 text-white font-bold">
                                                    Từ chối
                                                </button>
                                            @endif
                                        </div>
                                    </form>
                                @else
                                    <span class="text-[11px] text-slate-400">
                                        {{ $refund->processor?->name ? 'Xử lý bởi ' . $refund->processor->name : 'Đã chốt' }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-slate-400">
                                Chưa có yêu cầu hoàn tiền nào trong cơ sở dữ liệu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($refundRequests->hasPages())
            <div class="px-5 py-4 border-t border-slate-100 dark:border-slate-800">
                {{ $refundRequests->links() }}
            </div>
        @endif
    </div>

    <!-- Giao dịch thanh toán gần nhất -->
    <div class="pms-card overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
            <div>
                <h2 class="text-base font-extrabold text-slate-900 dark:text-white">Giao Dịch Thanh Toán Gần Đây (Payments)</h2>
                <p class="text-[11px] text-slate-500">10 giao dịch mới nhất từ bảng payments</p>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 dark:bg-slate-800 text-[11px] uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-2.5">Mã giao dịch</th>
                        <th class="px-4 py-2.5">Khách hàng / Đơn</th>
                        <th class="px-4 py-2.5">Phương thức</th>
                        <th class="px-4 py-2.5 text-right">Số tiền</th>
                        <th class="px-4 py-2.5">Thời gian</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($recentPayments as $pay)
                        @php $res = $pay->invoice?->reservation; @endphp
                        <tr>
                            <td class="px-4 py-2.5 font-mono font-bold text-blue-800 dark:text-amber-300">{{ $pay->reference_code ?: ('TXN_' . $pay->id) }}</td>
                            <td class="px-4 py-2.5">
                                <div class="font-bold text-slate-900 dark:text-white">{{ $res?->guest?->name ?? 'Khách lẻ' }}</div>
                                <div class="text-[11px] text-slate-500">Đơn #{{ $res?->id ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-2.5">{{ $pay->payment_method }}</td>
                            <td class="px-4 py-2.5 text-right font-extrabold text-emerald-600">{{ number_format((float) $pay->amount, 0, ',', '.') }}đ</td>
                            <td class="px-4 py-2.5 text-slate-500">{{ $pay->created_at?->timezone('Asia/Ho_Chi_Minh')->format('H:i d/m/Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-400">Chưa có giao dịch thanh toán nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-pms-layout>
