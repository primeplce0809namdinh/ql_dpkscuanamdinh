<x-admin-pms-layout title="Chi Tiết Đơn Đặt Phòng #{{ $reservation->id }} - Khách Sạn 3 Miền PMS" breadcrumb="Chi Tiết Đơn #{{ $reservation->id }}">
    <div class="pms-card p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-bold text-xl sm:text-2xl text-slate-900 dark:text-white leading-tight">
                {{ __('Chi Tiết Đơn Đặt Phòng #') }}{{ $reservation->id }}
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">Đặt lúc {{ $reservation->created_at->timezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i') }} ({{ $reservation->created_at->timezone('Asia/Ho_Chi_Minh')->locale('vi')->diffForHumans() }}) qua kênh {{ $reservation->source }}</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.reservations.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs sm:text-sm font-semibold transition">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Quay lại danh sách</span>
            </a>
        </div>
    </div>

    @php
        $firstRoomRel = $reservation->reservationRooms->first();
        $room = $firstRoomRel?->room;
        $roomType = $room?->roomType;
        $invoice = $reservation->invoices->first();
    @endphp

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm font-medium">
                    ✅ {{ session('success') }}
                </div>
            @endif

            <!-- Thanh trạng thái và hành động -->
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div>
                    <span class="text-xs uppercase tracking-wider text-gray-400 font-semibold">Trạng thái hiện tại:</span>
                    <div class="mt-1">
                        @if($reservation->status === 'Pending')
                            <span class="px-3 py-1 bg-amber-100 text-amber-800 rounded-full text-sm font-bold">
                                ⏳ Chờ xác nhận
                            </span>
                        @elseif($reservation->status === 'Confirmed')
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-bold">
                                🔹 Đã xác nhận đặt phòng
                            </span>
                        @elseif($reservation->status === 'Checked-in')
                            <span class="px-3 py-1 bg-emerald-100 text-emerald-800 rounded-full text-sm font-bold">
                                🟢 Khách đang ở (Checked-in)
                            </span>
                        @elseif($reservation->status === 'Checked-out')
                            <span class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm font-bold">
                                🏁 Đã hoàn tất trả phòng (Checked-out)
                            </span>
                        @elseif($reservation->status === 'Canceled')
                            <span class="px-3 py-1 bg-rose-100 text-rose-800 rounded-full text-sm font-bold">
                                ❌ Đã hủy đơn
                            </span>
                        @endif
                    </div>
                </div>

                <div class="flex flex-wrap gap-2">
                    @if($reservation->status === 'Pending')
                        <form method="POST" action="{{ route('admin.reservations.confirm', $reservation->id) }}">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-semibold transition">
                                Xác nhận đơn này
                            </button>
                        </form>
                    @endif

                    @php
                        $detailInvoice = $reservation->invoices->first();
                        $detailGross = (float) ($detailInvoice?->gross_total ?? 0);
                        $detailPaid = (float) ($detailInvoice?->payments?->sum('amount') ?? 0);
                        $detailRemaining = max(0, $detailGross - $detailPaid);
                    @endphp
                    @if(!in_array($reservation->status, ['Canceled', 'No-show'], true) && $detailInvoice?->status !== 'Paid' && $detailRemaining > 0)
                        <form method="POST" action="{{ route('admin.reservations.confirm-payment', $reservation->id) }}" class="inline-flex items-center rounded-lg overflow-hidden border border-amber-400/60 bg-amber-500/10 shadow-sm" onsubmit="const disp = document.getElementById('confirm_payment_display_amount'); return confirm('Xác nhận đã nhận ' + (disp ? disp.value : '') + 'đ cho đơn #{{ $reservation->id }}?');">
                            @csrf
                            <input type="hidden" name="amount" id="confirm_payment_raw_amount" value="{{ (int) round($detailRemaining) }}">
                            <div class="inline-flex items-center px-3 py-2 gap-1 bg-transparent">
                                <input type="text"
                                    id="confirm_payment_display_amount"
                                    inputmode="numeric"
                                    value="{{ number_format((int) round($detailRemaining), 0, ',', '.') }}"
                                    data-max="{{ (int) round($detailRemaining) }}"
                                    oninput="
                                        const digits = this.value.replace(/[^0-9]/g, '');
                                        const maxVal = parseInt(this.dataset.max || '0', 10);
                                        let num = digits ? parseInt(digits, 10) : 0;
                                        if (maxVal > 0 && num > maxVal) num = maxVal;
                                        document.getElementById('confirm_payment_raw_amount').value = num;
                                        this.value = num > 0 ? new Intl.NumberFormat('vi-VN').format(num) : '';
                                    "
                                    class="w-28 bg-transparent border-0 p-0 text-right text-sm font-bold text-amber-900 dark:text-amber-200 focus:ring-0 focus:outline-none"
                                    title="Số tiền thực nhận (VNĐ)">
                                <span class="text-xs font-bold text-amber-700 dark:text-amber-300 select-none">đ</span>
                            </div>
                            <button type="submit" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold transition whitespace-nowrap">
                                💳 Xác nhận đã nhận tiền
                            </button>
                        </form>
                    @endif

                    @if($reservation->status === 'Confirmed')
                        <form method="POST" action="{{ route('admin.reservations.check-in', $reservation->id) }}">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-sm font-semibold transition">
                                Xác nhận đặt phòng
                            </button>
                        </form>
                    @endif

                    @if($reservation->status === 'Checked-in')
                        <form method="POST" action="{{ route('admin.reservations.check-out', $reservation->id) }}">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg text-sm font-semibold transition">
                                Khách trả phòng
                            </button>
                        </form>
                    @endif

                    @if(in_array($reservation->status, ['Pending', 'Confirmed']))
                        <form method="POST" action="{{ route('admin.reservations.cancel', $reservation->id) }}" onsubmit="return confirm('Bạn có chắc muốn hủy đơn này?');">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 rounded-lg text-sm font-semibold transition">
                                Hủy đơn
                            </button>
                        </form>
                    @endif

                    <!-- Nút Xóa hoàn toàn đơn này -->
                    <form method="POST" action="{{ route('admin.reservations.destroy', $reservation->id) }}" onsubmit="return confirm('⚠️ CẢNH BÁO:\n\nBạn có chắc chắn muốn XÓA HOÀN TOÀN đơn đặt phòng #{{ $reservation->id }} khỏi cơ sở dữ liệu không?\n\nThao tác này sẽ xóa vĩnh viễn dữ liệu đơn đặt, hóa đơn và lịch sử thanh toán liên quan!');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-lg text-sm font-semibold transition flex items-center gap-1 shadow-sm">
                            🗑️ Xóa hoàn toàn đơn này
                        </button>
                    </form>
                </div>
            </div>

            <!-- Khối 2 cột: Thông tin khách & Thông tin phòng -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Thông tin khách hàng -->
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm space-y-4">
                    <h3 class="font-bold text-lg text-gray-800 border-b border-gray-100 pb-3 flex items-center gap-2">
                        <span>👤 Thông Tin Khách Hàng</span>
                    </h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Họ và tên:</span>
                            <span class="font-semibold text-gray-900">{{ $reservation->guest->name ?? 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Số điện thoại:</span>
                            <span class="font-semibold text-blue-900">{{ $reservation->guest->phone ?? 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Email:</span>
                            <span class="text-gray-900">{{ $reservation->guest->email ?? 'Không có' }}</span>
                        </div>
                        <div class="border-t border-gray-100 pt-3">
                            <span class="text-gray-500 block mb-1">Ghi chú của khách:</span>
                            <p class="text-gray-700 bg-gray-50 p-3 rounded-lg text-xs">{{ $reservation->guest->notes ?: 'Không có ghi chú thêm.' }}</p>
                        </div>
                        @if($reservation->cancellation_reason)
                            <div class="border-t border-gray-100 pt-3">
                                <span class="text-rose-500 font-semibold block mb-1">Lý do hủy:</span>
                                <p class="text-rose-700 bg-rose-50 p-3 rounded-lg text-xs">{{ $reservation->cancellation_reason }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Thông tin phòng được xếp -->
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm space-y-4">
                    <h3 class="font-bold text-lg text-gray-800 border-b border-gray-100 pb-3 flex items-center gap-2">
                        <span>🏨 Phòng & Thời Gian Lưu Trú</span>
                    </h3>

                    @if($roomType)
                        <div class="flex items-center gap-3 p-3 bg-slate-50 rounded-xl border border-slate-100">
                            <img src="{{ $roomType->display_image ?: $roomType->image }}" alt="{{ $roomType->name }}" class="w-16 h-12 rounded-lg object-cover border border-slate-200" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=300&q=80';">
                            <div>
                                <div class="font-bold text-slate-900 text-sm">{{ $roomType->name }}</div>
                                <div class="text-xs text-slate-500">📍 {{ $roomType->location ?? 'Việt Nam' }} • 🛏️ {{ $roomType->display_bed_type }} • {{ $roomType->display_size }}</div>
                            </div>
                        </div>
                    @endif

                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Hạng loại phòng:</span>
                            <span class="font-bold text-blue-900">{{ $roomType->name ?? 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Phòng cụ thể:</span>
                            <span class="font-bold text-emerald-800 bg-emerald-50 px-2 py-0.5 rounded">
                                {{ $room ? 'Phòng ' . $room->room_number . ' (' . ($room->floor ?? 'Tầng 1') . ')' : 'Chưa xếp' }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">🕒 Giờ đặt phòng:</span>
                            <span class="font-bold text-blue-900">{{ $reservation->created_at->timezone('Asia/Ho_Chi_Minh')->format('H:i - d/m/Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">📥 Giờ nhận phòng:</span>
                            <span class="font-semibold text-gray-900">{{ $reservation->check_in_expected?->timezone('Asia/Ho_Chi_Minh')->format('H:i - d/m/Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">📤 Giờ trả phòng:</span>
                            <span class="font-semibold text-gray-900">{{ $reservation->check_out_expected?->timezone('Asia/Ho_Chi_Minh')->format('H:i - d/m/Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Số đêm lưu trú:</span>
                            <span class="font-semibold text-gray-900">
                                {{ max($reservation->check_in_expected?->diffInDays($reservation->check_out_expected), 1) }} đêm
                            </span>
                        </div>
                        @if($reservation->status === 'Checked-in')
                            <div class="flex justify-between border-t border-gray-100 pt-2 text-emerald-700 bg-emerald-50/50 p-2 rounded-lg">
                                <span class="font-medium">🟢 Đã nhận phòng lúc:</span>
                                <span class="font-bold">{{ $reservation->updated_at->format('H:i - d/m/Y') }}</span>
                            </div>
                        @elseif($reservation->status === 'Checked-out')
                            <div class="flex justify-between border-t border-gray-100 pt-2 text-purple-700 bg-purple-50/50 p-2 rounded-lg">
                                <span class="font-medium">🟣 Đã hoàn tất trả phòng lúc:</span>
                                <span class="font-bold">{{ $reservation->updated_at->format('H:i - d/m/Y') }}</span>
                            </div>
                        @elseif($reservation->status === 'Canceled')
                            <div class="flex justify-between border-t border-gray-100 pt-2 text-rose-700 bg-rose-50/50 p-2 rounded-lg">
                                <span class="font-medium">🔴 Đã hủy đơn lúc:</span>
                                <span class="font-bold">{{ $reservation->updated_at->format('H:i - d/m/Y') }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Hóa đơn & Thanh toán -->
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm space-y-4">
                <h3 class="font-bold text-lg text-gray-800 border-b border-gray-100 pb-3 flex items-center justify-between">
                    <span>💵 Hóa Đơn & Thanh Toán</span>
                    @if($invoice)
                        <span class="text-xs px-2.5 py-1 rounded-full font-semibold {{ $invoice->status === 'Paid' ? 'bg-emerald-100 text-emerald-800' : ($invoice->status === 'Partial' ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-800') }}">
                            Trạng thái: {{ $invoice->status === 'Paid' ? 'Đã thanh toán đủ' : ($invoice->status === 'Partial' ? 'Đã đặt cọc một phần' : 'Chưa thanh toán') }}
                        </span>
                    @endif
                </h3>

                <div class="grid grid-cols-1 {{ ($invoice && $invoice->discount > 0) ? 'md:grid-cols-5' : 'md:grid-cols-4' }} gap-4 p-4 bg-gray-50 rounded-xl text-center">
                    <div>
                        <div class="text-xs text-gray-500">Tiền phòng</div>
                        <div class="text-base font-bold text-gray-900 mt-1">{{ number_format($invoice->room_charge ?? ($firstRoomRel->price ?? 0), 0, ',', '.') }}đ</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500">Phí dịch vụ đi kèm</div>
                        <div class="text-base font-bold text-gray-900 mt-1">{{ number_format($invoice->service_charge ?? 0, 0, ',', '.') }}đ</div>
                    </div>
                    @if($invoice && $invoice->discount > 0)
                        <div>
                            <div class="text-xs text-emerald-700 font-semibold">Giảm giá (Mã ưu đãi)</div>
                            <div class="text-base font-bold text-emerald-700 mt-1">-{{ number_format($invoice->discount, 0, ',', '.') }}đ</div>
                        </div>
                    @endif
                    <div>
                        <div class="text-xs text-gray-500">Tiền đã cọc trước</div>
                        <div class="text-base font-bold text-emerald-700 mt-1">{{ number_format($reservation->deposit, 0, ',', '.') }}đ</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 font-semibold">TỔNG CỘNG HÓA ĐƠN</div>
                        <div class="text-xl font-extrabold text-blue-900 mt-1">{{ number_format($invoice->gross_total ?? ($firstRoomRel->price ?? 0), 0, ',', '.') }}đ</div>
                    </div>
                </div>

                <!-- Lịch sử giao dịch giả lập -->
                @if($invoice && $invoice->payments->count() > 0)
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <h4 class="text-sm font-bold text-gray-700 mb-2">Lịch sử giao dịch thanh toán:</h4>
                        <div class="space-y-2">
                            @foreach($invoice->payments as $pmt)
                                <div class="flex items-center justify-between p-3 bg-emerald-50/50 border border-emerald-100 rounded-lg text-xs">
                                    <div>
                                        <span class="font-bold text-emerald-800">✅ {{ $pmt->payment_method }}</span>
                                        <span class="text-gray-500 ml-2">Mã GD: {{ $pmt->reference_code }}</span>
                                    </div>
                                    <div class="font-extrabold text-emerald-900 text-sm">
                                        +{{ number_format($pmt->amount, 0, ',', '.') }}đ
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-admin-pms-layout>
