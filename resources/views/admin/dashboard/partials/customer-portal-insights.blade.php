@php
    $portal = $customerPortal ?? [
        'pending_refunds_count' => 0,
        'total_refunded_amount' => 0,
        'recent_refunds' => collect(),
        'payments_count' => 0,
        'total_paid_amount' => 0,
        'recent_payments' => collect(),
        'members_count' => 0,
        'linked_bank_count' => 0,
        'top_members' => collect(),
    ];
@endphp

<!-- DỮ LIỆU GIAO DỊCH, HOÀN TIỀN & HẠNG THÀNH VIÊN KHÁCH HÀNG -->
<section id="refunds-transactions-section" class="space-y-4 scroll-mt-20">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div>
            <h2 class="text-base sm:text-lg font-extrabold text-slate-900 dark:text-white flex items-center gap-2">
                <i data-lucide="wallet-cards" class="w-5 h-5 text-blue-700 dark:text-amber-300"></i>
                <span>Giao Dịch, Hoàn Tiền &amp; Thành Viên Khách Hàng</span>
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">
                Đồng bộ trực tiếp từ cổng thành viên: lịch sử giao dịch, yêu cầu hoàn tiền / hủy phòng và điểm thưởng Priority
            </p>
        </div>
        <a href="{{ route('admin.refunds.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-navy-900 hover:bg-navy-800 text-white text-xs font-bold transition shadow-sm shrink-0">
            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5 text-amber-300"></i>
            <span>Quản lý Hoàn tiền &amp; Giao dịch</span>
        </a>
    </div>

    <!-- 3 Thẻ chỉ số nhanh -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="pms-card p-4 flex items-center justify-between gap-3">
            <div>
                <div class="text-xs font-semibold text-slate-500 dark:text-slate-400">Yêu cầu hoàn tiền chờ duyệt</div>
                <div class="text-2xl font-extrabold text-amber-600 mt-1">{{ number_format($portal['pending_refunds_count']) }}</div>
                <div class="text-[11px] text-slate-500 mt-0.5">Đã duyệt / hoàn: {{ number_format((float) $portal['total_refunded_amount'], 0, ',', '.') }}đ</div>
            </div>
            <a href="{{ route('admin.refunds.index', ['status' => 'Pending']) }}" class="w-10 h-10 rounded-xl bg-amber-50 dark:bg-amber-500/20 text-amber-600 flex items-center justify-center shrink-0">
                <i data-lucide="rotate-ccw" class="w-5 h-5"></i>
            </a>
        </div>

        <div class="pms-card p-4 flex items-center justify-between gap-3">
            <div>
                <div class="text-xs font-semibold text-slate-500 dark:text-slate-400">Tổng giao dịch thanh toán</div>
                <div class="text-2xl font-extrabold text-emerald-600 mt-1">{{ number_format((float) $portal['total_paid_amount'], 0, ',', '.') }}đ</div>
                <div class="text-[11px] text-slate-500 mt-0.5">{{ number_format($portal['payments_count']) }} giao dịch đã ghi nhận</div>
            </div>
            <a href="{{ route('admin.refunds.index') }}" class="w-10 h-10 rounded-xl bg-emerald-50 dark:bg-emerald-500/20 text-emerald-600 flex items-center justify-center shrink-0">
                <i data-lucide="credit-card" class="w-5 h-5"></i>
            </a>
        </div>

        <div class="pms-card p-4 flex items-center justify-between gap-3">
            <div>
                <div class="text-xs font-semibold text-slate-500 dark:text-slate-400">Thành viên &amp; Liên kết thẻ</div>
                <div class="text-2xl font-extrabold text-blue-800 dark:text-sky-300 mt-1">{{ number_format($portal['members_count']) }} khách</div>
                <div class="text-[11px] text-slate-500 mt-0.5">{{ number_format($portal['linked_bank_count']) }} tài khoản đã lưu thẻ / NH</div>
            </div>
            <a href="{{ route('admin.users.index') }}" class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-900/40 text-blue-700 dark:text-sky-300 flex items-center justify-center shrink-0">
                <i data-lucide="award" class="w-5 h-5"></i>
            </a>
        </div>
    </div>

    <!-- 3 Bảng chi tiết: Hoàn tiền | Giao dịch | Thành viên & Điểm thưởng -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-5">
        <!-- Cột 1: Yêu cầu hoàn tiền -->
        <div class="pms-card overflow-hidden flex flex-col">
            <div class="px-4 py-3.5 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                <h3 class="text-xs sm:text-sm font-extrabold text-slate-900 dark:text-white flex items-center gap-2">
                    <i data-lucide="rotate-ccw" class="w-4 h-4 text-amber-500"></i>
                    <span>Yêu Cầu Hoàn Tiền Gần Đây</span>
                </h3>
                <a href="{{ route('admin.refunds.index') }}" class="text-[11px] font-bold text-blue-700 dark:text-amber-300 hover:underline">Xem tất cả</a>
            </div>
            <div class="divide-y divide-slate-100 dark:divide-slate-800 text-xs flex-1">
                @forelse($portal['recent_refunds'] as $refund)
                    @php
                        $badge = $refund->status_badge;
                        $custName = $refund->user?->name ?? $refund->reservation?->guest?->name ?? 'Khách hàng';
                    @endphp
                    <div class="p-3.5 space-y-1.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-bold text-slate-900 dark:text-white">#YC-{{ $refund->id }} &bull; {{ $custName }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $badge['badge_class'] }}">{{ $badge['label'] }}</span>
                        </div>
                        <div class="flex items-center justify-between text-[11px] text-slate-500">
                            <span>Đơn #{{ $refund->reservation_id }} &bull; {{ $refund->bank_name }}</span>
                            <strong class="text-emerald-700 dark:text-emerald-400">{{ number_format((float) ($refund->approved_amount ?? $refund->requested_amount), 0, ',', '.') }}đ</strong>
                        </div>
                        @if($refund->status === 'Pending')
                            <div class="flex items-center gap-1.5 pt-1 no-print">
                                <form method="POST" action="{{ route('admin.refunds.approve', $refund->id) }}">
                                    @csrf
                                    <button type="submit" class="px-2 py-1 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-[10.5px] font-bold">Duyệt hoàn</button>
                                </form>
                                <form method="POST" action="{{ route('admin.refunds.reject', $refund->id) }}">
                                    @csrf
                                    <button type="submit" class="px-2 py-1 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-[10.5px] font-bold">Từ chối</button>
                                </form>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="p-6 text-center text-slate-400">Chưa có yêu cầu hoàn tiền nào.</div>
                @endforelse
            </div>
        </div>

        <!-- Cột 2: Giao dịch thanh toán gần nhất -->
        <div class="pms-card overflow-hidden flex flex-col">
            <div class="px-4 py-3.5 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                <h3 class="text-xs sm:text-sm font-extrabold text-slate-900 dark:text-white flex items-center gap-2">
                    <i data-lucide="receipt" class="w-4 h-4 text-emerald-600"></i>
                    <span>Giao Dịch Thanh Toán Mới</span>
                </h3>
                <a href="{{ route('admin.services-invoices.index') }}" class="text-[11px] font-bold text-blue-700 dark:text-amber-300 hover:underline">Hóa đơn</a>
            </div>
            <div class="divide-y divide-slate-100 dark:divide-slate-800 text-xs flex-1">
                @forelse($portal['recent_payments'] as $payment)
                    @php
                        $res = $payment->invoice?->reservation;
                    @endphp
                    <div class="p-3.5 flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <div class="font-bold text-slate-900 dark:text-white truncate">
                                {{ $payment->reference_code ?: ('TXN_' . $payment->id) }}
                            </div>
                            <div class="text-[11px] text-slate-500 truncate">
                                {{ $res?->guest?->name ?? 'Khách lẻ' }} &bull; Đơn #{{ $res?->id ?? '-' }} ({{ $payment->payment_method }})
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <div class="font-extrabold text-emerald-700 dark:text-emerald-400">{{ number_format((float) $payment->amount, 0, ',', '.') }}đ</div>
                            <div class="text-[10px] text-slate-400">{{ $payment->created_at?->timezone('Asia/Ho_Chi_Minh')->format('d/m H:i') }}</div>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center text-slate-400">Chưa có giao dịch thanh toán nào.</div>
                @endforelse
            </div>
        </div>

        <!-- Cột 3: Thành viên & Điểm thưởng Priority -->
        <div class="pms-card overflow-hidden flex flex-col">
            <div class="px-4 py-3.5 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                <h3 class="text-xs sm:text-sm font-extrabold text-slate-900 dark:text-white flex items-center gap-2">
                    <i data-lucide="medal" class="w-4 h-4 text-amber-500"></i>
                    <span>Thành Viên &amp; Điểm Thưởng</span>
                </h3>
                <a href="{{ route('admin.users.index') }}" class="text-[11px] font-bold text-blue-700 dark:text-amber-300 hover:underline">Tài khoản</a>
            </div>
            <div class="divide-y divide-slate-100 dark:divide-slate-800 text-xs flex-1">
                @forelse($portal['top_members'] as $member)
                    <div class="p-3.5 flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <div class="font-bold text-slate-900 dark:text-white truncate">{{ $member['name'] }}</div>
                            <div class="text-[11px] text-slate-500 truncate">
                                {{ $member['priority_label'] }}
                                @if($member['bank_summary'])
                                    &bull; <span class="text-emerald-600 font-semibold">{{ $member['bank_summary'] }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <div class="font-extrabold text-amber-600">{{ number_format($member['points']) }} Điểm</div>
                            <div class="text-[10px] text-emerald-600 font-bold">Số dư: {{ number_format((float) ($member['wallet_balance'] ?? 0), 0, ',', '.') }}đ</div>
                            <div class="text-[10px] text-slate-400">{{ $member['bookings'] }} đơn</div>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center text-slate-400">Chưa có tài khoản khách hàng nào.</div>
                @endforelse
            </div>
        </div>
    </div>
</section>
