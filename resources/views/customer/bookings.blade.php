<x-customer-portal-layout title="Lịch Sử Đặt Chỗ Của Tôi - Khách sạn 3 miền">
    <div class="flex flex-col md:flex-row md:items-center justify-between pb-6 mb-8 border-b border-slate-200 gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 serif-font">Lịch Sử Đặt Phòng Của Tôi</h1>
            <p class="text-slate-500 mt-1 text-sm">Theo dõi chi tiết trạng thái phòng đã đặt và lịch sử lưu trú của bạn.</p>
        </div>
        <div class="flex items-center gap-2.5 flex-wrap">
            <a href="{{ route('my.transactions') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-white border border-slate-200 text-slate-700 font-semibold text-xs sm:text-sm rounded-lg hover:bg-slate-50 transition">
                <i class="fa-solid fa-receipt text-blue-700"></i>
                <span>Lịch sử giao dịch</span>
            </a>
            <a href="{{ route('home') }}" class="inline-flex items-center px-4 py-2 bg-blue-900 text-white font-medium text-xs sm:text-sm rounded-lg hover:bg-blue-800 transition">
                + Đặt thêm phòng khác
            </a>
        </div>
    </div>

    <!-- Thanh nhắc mã giảm giá nổi bật -->
    <div class="mb-6 p-4 rounded-2xl bg-gradient-to-r from-blue-50 via-indigo-50 to-amber-50 border border-blue-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-sm">
        <div class="flex items-start sm:items-center gap-3">
            <span class="w-10 h-10 rounded-xl bg-blue-900 text-amber-300 flex items-center justify-center text-base shrink-0 shadow-sm">
                <i class="fa-solid fa-ticket"></i>
            </span>
            <div>
                <div class="text-xs sm:text-sm font-extrabold text-slate-900">
                    Bạn đang có <span class="text-blue-700">3 mã ưu đãi thành viên</span> sẵn sàng áp dụng!
                </div>
                <div class="text-xs text-slate-600 mt-0.5 flex flex-wrap items-center gap-1.5">
                    <span class="font-mono font-bold bg-white border border-blue-200 text-blue-900 px-2 py-0.5 rounded">SUMMER20 (-20%)</span>
                    <span class="font-mono font-bold bg-white border border-emerald-200 text-emerald-800 px-2 py-0.5 rounded">EARLYBIRD (-15%)</span>
                    <span class="font-mono font-bold bg-white border border-pink-200 text-pink-800 px-2 py-0.5 rounded">SWEETLOVE (-10% + Quà)</span>
                </div>
            </div>
        </div>
        <a href="{{ route('my.vouchers') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-blue-900 hover:bg-blue-800 text-white font-bold text-xs transition shadow-sm shrink-0 self-start sm:self-center">
            <span>Lấy mã &amp; Đặt phòng</span>
            <i class="fa-solid fa-arrow-right text-[11px]"></i>
        </a>
    </div>

        @if(isset($notifications) && $notifications->isNotEmpty())
            <div class="mb-6 space-y-3">
                @foreach($notifications as $notif)
                    <div class="p-4 bg-emerald-50/80 border border-emerald-200 rounded-xl flex items-start gap-3 shadow-sm">
                        <div class="w-9 h-9 rounded-full bg-emerald-100 border border-emerald-300 flex items-center justify-center shrink-0 text-lg">
                            🎉
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="bg-emerald-200 text-emerald-800 text-[10.5px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider">Thông báo từ hệ thống</span>
                                <h4 class="font-bold text-emerald-950 text-sm">{{ $notif->title }}</h4>
                                <span class="text-xs text-slate-400 ms-auto">{{ $notif->created_at?->timezone('Asia/Ho_Chi_Minh')->format('H:i - d/m/Y') }}</span>
                            </div>
                            <p class="text-sm text-slate-800 leading-relaxed font-medium">{{ $notif->message }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        @if(session('success'))
            <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg text-sm font-medium flex items-center gap-2">
                <svg style="width:20px;height:20px;" class="w-5 h-5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-lg text-sm font-medium flex items-center gap-2">
                <svg style="width:20px;height:20px;" class="w-5 h-5 text-rose-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if($reservations->isEmpty())
            <div class="bg-white rounded-2xl p-12 text-center border border-slate-200 shadow-sm">
                <div class="w-16 h-16 bg-blue-50 text-blue-900 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg style="width:32px;height:32px;" class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-slate-800 mb-1">Bạn chưa có đơn đặt phòng nào</h3>
                <p class="text-slate-500 text-sm mb-6 max-w-md mx-auto">Khám phá các khách sạn sang trọng tại các thành phố để lên kế hoạch cho kỳ nghỉ của bạn.</p>
                <a href="{{ route('home') }}" class="inline-flex items-center px-6 py-2.5 bg-blue-900 text-white font-semibold text-sm rounded-lg hover:bg-blue-800 transition">
                    Khám phá phòng ngay
                </a>
            </div>
        @else
            <div class="space-y-6">
                @foreach($reservations as $res)
                    @php
                        $firstRoomRel = $res->reservationRooms->first();
                        $room = $firstRoomRel?->room;
                        $roomType = $room?->roomType;
                        $invoice = $res->invoices->first();
                    @endphp
                    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden hover:shadow-md transition">
                        <div class="p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                            <!-- Cột trái: Ảnh và thông tin phòng -->
                            <div class="flex items-start gap-4">
                                @php
                                    $roomImg = $roomType?->display_image ?: $roomType?->image;
                                @endphp
                                @if($roomImg)
                                    <img src="{{ $roomImg }}" alt="{{ $roomType?->name }}" class="w-24 h-24 sm:w-28 sm:h-28 rounded-xl object-cover shrink-0 border border-slate-100 shadow-xs" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=300&q=80';">
                                @else
                                    <div class="w-24 h-24 rounded-xl bg-slate-100 flex items-center justify-center text-slate-400 shrink-0">Phòng</div>
                                @endif
                                <div>
                                    <div class="flex items-center gap-2 mb-1 flex-wrap">
                                        <span class="text-xs font-bold text-blue-900 bg-blue-50 px-2.5 py-0.5 rounded-full">
                                            Mã: #{{ $res->id }}
                                        </span>
                                        @if($room)
                                            <span class="text-xs font-semibold text-emerald-800 bg-emerald-50 px-2.5 py-0.5 rounded-full">
                                                Phòng: {{ $room->room_number }} ({{ $room->floor ?? 'Tầng 1' }})
                                            </span>
                                        @endif
                                        <span class="text-xs text-slate-700 font-semibold bg-slate-100 border border-slate-200/80 px-2.5 py-0.5 rounded-full inline-flex items-center gap-1.5 shadow-2xs">
                                            <span>🕒 Giờ đặt:</span>
                                            <strong class="text-blue-900">{{ $res->created_at->timezone('Asia/Ho_Chi_Minh')->format('H:i - d/m/Y') }}</strong>
                                            <span class="text-slate-500 font-normal text-[11px]">({{ $res->created_at->timezone('Asia/Ho_Chi_Minh')->locale('vi')->diffForHumans() }})</span>
                                        </span>
                                    </div>
                                    <h2 class="text-lg font-bold text-slate-900 serif-font">
                                        {{ $roomType->name ?? 'Phòng khách sạn' }}
                                    </h2>
                                    <div class="text-xs text-slate-500 mt-0.5 mb-1">
                                        📍 {{ $roomType?->location ?? 'Việt Nam' }} • 🛏️ {{ $roomType?->display_bed_type }} • 👥 {{ $roomType?->capacity ?? 2 }} khách
                                    </div>
                                    <div class="text-sm text-slate-600 mt-1 flex flex-wrap gap-y-1.5 gap-x-4">
                                        <span>📥 Giờ nhận phòng: <strong>{{ $res->check_in_expected?->timezone('Asia/Ho_Chi_Minh')->format('H:i') }} - {{ $res->check_in_expected?->timezone('Asia/Ho_Chi_Minh')->format('d/m/Y') }}</strong></span>
                                        <span>📤 Giờ trả phòng: <strong>{{ $res->check_out_expected?->timezone('Asia/Ho_Chi_Minh')->format('H:i') }} - {{ $res->check_out_expected?->timezone('Asia/Ho_Chi_Minh')->format('d/m/Y') }}</strong></span>
                                    </div>
                                    @if($res->status === 'Checked-in')
                                        <div class="text-xs text-emerald-700 font-semibold mt-1">
                                            🟢 Đã nhận phòng lúc: {{ $res->updated_at->timezone('Asia/Ho_Chi_Minh')->format('H:i - d/m/Y') }}
                                        </div>
                                    @elseif($res->status === 'Checked-out')
                                        <div class="text-xs text-slate-700 font-semibold mt-1">
                                            🟣 Đã hoàn tất trả phòng lúc: {{ $res->updated_at->timezone('Asia/Ho_Chi_Minh')->format('H:i - d/m/Y') }}
                                        </div>
                                    @elseif($res->status === 'Canceled')
                                        <div class="text-xs text-rose-700 font-semibold mt-1">
                                            🔴 Đã hủy đơn lúc: {{ $res->updated_at->timezone('Asia/Ho_Chi_Minh')->format('H:i - d/m/Y') }}
                                            @if($res->cancellation_reason)
                                                <span class="text-rose-500 italic">({{ $res->cancellation_reason }})</span>
                                            @endif
                                        </div>
                                    @endif
                                    @if($res->deposit > 0)
                                        <p class="text-xs text-emerald-700 font-medium mt-1.5">
                                            💳 Đã đặt cọc: {{ number_format($res->deposit, 0, ',', '.') }}đ
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <!-- Cột phải: Giá, Trạng thái & Hành động -->
                            <div class="flex flex-row lg:flex-col items-end justify-between lg:justify-center border-t lg:border-t-0 pt-4 lg:pt-0 border-slate-100 gap-3">
                                <div class="text-right">
                                    <div class="text-xs text-slate-400">Tổng tiền dự kiến</div>
                                    <div class="text-xl font-extrabold text-blue-900">
                                        {{ number_format($invoice?->gross_total ?? ($firstRoomRel?->price ?? 0), 0, ',', '.') }}đ
                                    </div>
                                    @if($invoice && $invoice->discount > 0)
                                        <div class="text-xs font-semibold text-emerald-700 mt-0.5">
                                            🎟️ Đã giảm: -{{ number_format($invoice->discount, 0, ',', '.') }}đ
                                        </div>
                                    @endif
                                </div>

                                <div class="flex items-center justify-end gap-2 flex-wrap">
                                    <!-- Nhãn trạng thái -->
                                    @if($res->status === 'Pending')
                                        <span class="px-3 py-1 bg-amber-100 text-amber-800 font-semibold text-xs rounded-full">
                                            Chờ xác nhận
                                        </span>
                                    @elseif($res->status === 'Confirmed')
                                        <span class="px-3 py-1 bg-blue-100 text-blue-800 font-semibold text-xs rounded-full">
                                            Đã xác nhận
                                        </span>
                                    @elseif($res->status === 'Checked-in')
                                        <span class="px-3 py-1 bg-emerald-100 text-emerald-800 font-semibold text-xs rounded-full">
                                            Đang lưu trú
                                        </span>
                                    @elseif($res->status === 'Checked-out')
                                        <span class="px-3 py-1 bg-slate-100 text-slate-800 font-semibold text-xs rounded-full">
                                            Đã trả phòng
                                        </span>
                                    @elseif($res->status === 'Canceled')
                                        <span class="px-3 py-1 bg-rose-100 text-rose-800 font-semibold text-xs rounded-full">
                                            Đã hủy
                                        </span>
                                    @endif

                                    <!-- Nút xem mã QR VietQR -->
                                    @php
                                        $paidSoFar = (float) ($invoice?->payments?->sum('amount') ?? 0);
                                        $grossTotal = (float) ($invoice?->gross_total ?? ($firstRoomRel?->price ?? 0));
                                        $qrPayAmount = $paidSoFar > 0
                                            ? max(0, $grossTotal - $paidSoFar)
                                            : ($res->deposit > 0 ? (float) $res->deposit : ($grossTotal > 0 ? round($grossTotal * 0.2) : 0));
                                        $vietQrService = app(\App\Services\VietQrPaymentService::class);
                                    @endphp
                                    @if(in_array($res->status, ['Pending', 'Confirmed'], true) && $invoice?->status !== 'Paid' && $qrPayAmount > 0)
                                        <button type="button" onclick="openPaymentModal({
                                            reservation_id: '{{ $res->id }}',
                                            room_number: '{{ $room?->room_number ?? '101' }}',
                                            room_name: '{{ addslashes($roomType?->name ?? 'Phòng khách sạn') }}',
                                            pay_amount: {{ (int) round($qrPayAmount) }},
                                            transfer_content: '{{ $vietQrService->buildTransferCode($res->id) }}',
                                            qr_image: '{{ $vietQrService->buildQrImageUrl($res->id, $qrPayAmount) }}'
                                        })" class="text-xs text-blue-700 hover:text-blue-900 border border-blue-300 bg-blue-50 hover:bg-blue-100 px-3 py-1 rounded-full font-semibold transition inline-flex items-center gap-1 shadow-sm">
                                            <span>📱</span>
                                            <span>Mã QR VietQR</span>
                                        </button>
                                    @endif

                                    <!-- Nút hủy đặt phòng nhanh (cho đơn Pending) -->
                                    @if($res->status === 'Pending')
                                        <form method="POST" action="{{ route('my.bookings.cancel', $res->id) }}" onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn đặt phòng này không?');">
                                            @csrf
                                            <button type="submit" class="text-xs text-rose-600 hover:text-rose-800 border border-rose-200 hover:bg-rose-50 px-3 py-1 rounded-full font-medium transition">
                                                Hủy đặt
                                            </button>
                                        </form>
                                    @endif

                                    <!-- Nút gửi / theo dõi yêu cầu hoàn tiền -->
                                    @php
                                        $latestRefund = $res->relationLoaded('refundRequests') ? $res->refundRequests->sortByDesc('id')->first() : null;
                                    @endphp
                                    @if($latestRefund)
                                        <a href="{{ route('my.refunds') }}" class="text-xs px-3 py-1 rounded-full font-semibold transition inline-flex items-center gap-1 {{ $latestRefund->status_badge['badge_class'] }}">
                                            <i class="fa-solid fa-money-bill-transfer text-[11px]"></i>
                                            <span>{{ $latestRefund->status_badge['label'] }}</span>
                                        </a>
                                    @elseif(in_array($res->status, ['Pending', 'Confirmed', 'Canceled'], true))
                                        <a href="{{ route('my.refunds', ['reservation_id' => $res->id]) }}" class="text-xs text-amber-800 hover:text-amber-950 border border-amber-300 bg-amber-50 hover:bg-amber-100 px-3 py-1 rounded-full font-semibold transition inline-flex items-center gap-1">
                                            <i class="fa-solid fa-rotate-left text-[11px]"></i>
                                            <span>{{ $res->status === 'Canceled' ? 'Yêu cầu hoàn tiền' : 'Hủy & Hoàn tiền' }}</span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="mt-6">
                    {{ $reservations->links() }}
                </div>
            </div>
        @endif

    <x-slot name="modals">
        @include('components.vietqr-payment-modal')
    </x-slot>
</x-customer-portal-layout>
