<x-customer-portal-layout title="Lịch Sử Giao Dịch & Hóa Đơn - Khách sạn 3 miền">
    <div class="flex flex-col md:flex-row md:items-center justify-between pb-6 mb-6 border-b border-slate-200 gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 serif-font">Lịch Sử Giao Dịch &amp; Hóa Đơn</h1>
            <p class="text-slate-500 mt-1 text-sm">Theo dõi các khoản đã thanh toán, đặt cọc và hóa đơn phòng của bạn.</p>
        </div>
        <div class="flex items-center gap-2.5 flex-wrap">
            <a href="{{ route('my.bookings') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-white border border-slate-200 text-slate-700 font-semibold text-xs sm:text-sm rounded-lg hover:bg-slate-50 transition">
                <i class="fa-regular fa-calendar-check text-blue-700"></i>
                <span>Đặt chỗ của tôi</span>
            </a>
            <a href="{{ route('my.refunds') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-900 text-white font-semibold text-xs sm:text-sm rounded-lg hover:bg-blue-800 transition">
                <i class="fa-solid fa-money-bill-transfer"></i>
                <span>Yêu cầu hoàn tiền</span>
            </a>
        </div>
    </div>

    <!-- Thống kê nhanh -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-semibold text-slate-500 flex items-center justify-between">
                <span>Tổng tiền đã thanh toán</span>
                <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 inline-flex items-center justify-center"><i class="fa-solid fa-circle-check"></i></span>
            </div>
            <div class="text-2xl font-extrabold text-emerald-700 mt-2">
                {{ number_format($summary['total_paid'], 0, ',', '.') }}đ
            </div>
            <div class="text-xs text-slate-400 mt-1">{{ $summary['payment_count'] }} giao dịch đã ghi nhận</div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-semibold text-slate-500 flex items-center justify-between">
                <span>Tổng giá trị hóa đơn</span>
                <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-700 inline-flex items-center justify-center"><i class="fa-solid fa-file-invoice-dollar"></i></span>
            </div>
            <div class="text-2xl font-extrabold text-slate-900 mt-2">
                {{ number_format($summary['total_invoiced'], 0, ',', '.') }}đ
            </div>
            <div class="text-xs text-slate-400 mt-1">{{ $summary['invoice_count'] }} hóa đơn phát sinh</div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="text-xs font-semibold text-slate-500 flex items-center justify-between">
                <span>Điểm thưởng tích lũy</span>
                <span class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 inline-flex items-center justify-center"><i class="fa-solid fa-coins"></i></span>
            </div>
            <div class="text-2xl font-extrabold text-amber-600 mt-2">
                {{ number_format($loyalty['points']) }} Điểm
            </div>
            <div class="text-xs text-slate-400 mt-1">{{ $loyalty['priority_label'] }}</div>
        </div>
    </div>

    <!-- Bảng chi tiết các giao dịch đã thanh toán -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-8">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-slate-900">Chi Tiết Giao Dịch Thanh Toán</h2>
                <p class="text-xs text-slate-500">Các giao dịch chuyển khoản VietQR, thẻ hoặc thanh toán tại quầy</p>
            </div>
            <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-blue-50 text-blue-700">{{ $payments->total() }} giao dịch</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-[11px] uppercase text-slate-500 border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3 font-bold">Mã tham chiếu</th>
                        <th class="px-5 py-3 font-bold">Đơn đặt phòng</th>
                        <th class="px-5 py-3 font-bold">Phương thức</th>
                        <th class="px-5 py-3 font-bold text-right">Số tiền</th>
                        <th class="px-5 py-3 font-bold">Thời gian</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs sm:text-sm">
                    @forelse($payments as $payment)
                        @php
                            $res = $payment->invoice?->reservation;
                            $rr = $res?->reservationRooms?->first();
                            $roomType = $rr?->room?->roomType;
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-5 py-3.5 font-mono font-bold text-blue-900">
                                {{ $payment->reference_code ?: ('TXN_' . $payment->id) }}
                            </td>
                            <td class="px-5 py-3.5">
                                @if($res)
                                    <div class="font-bold text-slate-900">Đơn #{{ $res->id }}</div>
                                    <div class="text-xs text-slate-500">{{ $roomType?->name ?? 'Phòng khách sạn' }}</div>
                                @else
                                    <span class="text-slate-400">N/A</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-sky-50 text-sky-800 border border-sky-100">
                                    <i class="fa-solid fa-credit-card text-[11px]"></i>
                                    <span>{{ $payment->payment_method ?: 'Chuyển khoản / Tiền mặt' }}</span>
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right font-extrabold text-emerald-700">
                                {{ number_format((float) $payment->amount, 0, ',', '.') }}đ
                            </td>
                            <td class="px-5 py-3.5 text-slate-500 text-xs">
                                {{ $payment->created_at?->timezone('Asia/Ho_Chi_Minh')->format('H:i - d/m/Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-400">
                                Bạn chưa phát sinh giao dịch thanh toán nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($payments->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $payments->links() }}
            </div>
        @endif
    </div>

    <!-- Danh sách Hóa đơn -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-slate-900">Hóa Đơn Lưu Trú</h2>
                <p class="text-xs text-slate-500">Chi tiết giá phòng, khuyến mãi áp dụng và trạng thái tất toán</p>
            </div>
            <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-slate-100 text-slate-700">{{ $invoices->total() }} hóa đơn</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-[11px] uppercase text-slate-500 border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3 font-bold">Hóa đơn / Đơn</th>
                        <th class="px-5 py-3 font-bold">Khách sạn &amp; Phòng</th>
                        <th class="px-5 py-3 font-bold text-right">Tổng hóa đơn</th>
                        <th class="px-5 py-3 font-bold text-right">Đã thu</th>
                        <th class="px-5 py-3 font-bold">Trạng thái</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs sm:text-sm">
                    @forelse($invoices as $inv)
                        @php
                            $res = $inv->reservation;
                            $rr = $res?->reservationRooms?->first();
                            $room = $rr?->room;
                            $paid = (float) $inv->payments->sum('amount');
                            $invBadge = match ($inv->status) {
                                'Paid' => ['label' => 'Đã thanh toán đủ', 'cls' => 'bg-emerald-100 text-emerald-800'],
                                'Partial' => ['label' => 'Đã đặt cọc một phần', 'cls' => 'bg-amber-100 text-amber-800'],
                                default => ['label' => 'Chưa thanh toán', 'cls' => 'bg-rose-100 text-rose-800'],
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-5 py-3.5">
                                <div class="font-bold text-slate-900">HĐ #{{ $inv->id }}</div>
                                <div class="text-xs text-blue-700 font-semibold">Đơn #{{ $res?->id ?? '-' }}</div>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="font-semibold text-slate-900">{{ $room?->roomType?->name ?? 'Phòng khách sạn' }}</div>
                                <div class="text-xs text-slate-500">
                                    {{ $room ? 'Phòng ' . $room->room_number : '' }}
                                    @if($inv->discount > 0)
                                        &bull; <span class="text-emerald-600 font-semibold">Giảm {{ number_format((float) $inv->discount, 0, ',', '.') }}đ</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-right font-bold text-slate-900">
                                {{ number_format((float) $inv->gross_total, 0, ',', '.') }}đ
                            </td>
                            <td class="px-5 py-3.5 text-right font-bold text-emerald-700">
                                {{ number_format($paid, 0, ',', '.') }}đ
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $invBadge['cls'] }}">{{ $invBadge['label'] }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-400">
                                Chưa có hóa đơn nào trong tài khoản của bạn.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($invoices->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $invoices->links() }}
            </div>
        @endif
    </div>
</x-customer-portal-layout>
