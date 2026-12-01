<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lịch Sử Đặt Chỗ Của Tôi - Khách sạn 3 miền</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Montserrat', sans-serif; background-color: #f8fafc; color: #1e293b; }
        .serif-font { font-family: 'Playfair Display', serif; }
        .header { background-color: #1a365d; padding: 20px 0; }
        .header a.logo { color: #fff; font-size: 22px; font-weight: 700; text-decoration: none; font-family: 'Playfair Display', serif; }
    </style>
<body class="min-h-screen flex flex-col justify-between">
    @include('components.flash-notification')
    <!-- Header -->
    <header class="header">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <a href="{{ route('home') }}" class="logo" style="display: flex; align-items: center; text-decoration: none;" title="Khách Sạn 3 Miền">
                <img src="{{ asset('images/logo-ks3m-cropped.png') }}" alt="Khách Sạn 3 Miền" style="height: 52px; width: auto; object-fit: contain;">
            </a>
            <div class="flex items-center gap-2.5 flex-wrap">
                <a href="{{ route('home') }}" class="text-white text-sm hover:underline whitespace-nowrap mr-1">&larr; Về trang chủ</a>
                @auth
                    <span class="text-slate-200 text-sm font-medium whitespace-nowrap">Xin chào, {{ Auth::user()->name }}</span>
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="bg-amber-500 hover:bg-amber-600 text-white text-xs px-3 py-1.5 rounded-lg font-semibold transition inline-flex items-center gap-1.5 whitespace-nowrap">
                            <i class="fa-solid fa-gauge-high"></i>
                            <span>Trang quản trị</span>
                        </a>
                    @endif
                    <a href="{{ route('profile.edit') }}" class="bg-white/20 hover:bg-white/30 text-white text-xs px-3 py-1.5 rounded-lg font-semibold transition inline-flex items-center gap-1.5 whitespace-nowrap">
                        <i class="fa-solid fa-user-gear text-violet-200"></i>
                        <span>Hồ sơ của tôi</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="border border-white/60 hover:bg-white hover:text-slate-900 text-white text-xs px-3 py-1.5 rounded-lg font-medium transition inline-flex items-center gap-1.5 whitespace-nowrap">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            <span>Đăng xuất</span>
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex-grow w-full">
        <div class="flex flex-col md:flex-row md:items-center justify-between pb-6 mb-8 border-b border-slate-200 gap-4">
            <div>
                <h1 class="text-3xl font-bold text-slate-900 serif-font">Lịch Sử Đặt Phòng Của Tôi</h1>
                <p class="text-slate-500 mt-1 text-sm">Theo dõi chi tiết trạng thái phòng đã đặt và lịch sử lưu trú của bạn.</p>
            </div>
            <a href="{{ route('home') }}" class="inline-flex items-center px-4 py-2 bg-blue-900 text-white font-medium text-sm rounded-lg hover:bg-blue-800 transition">
                + Đặt thêm phòng khác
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

                                <div class="flex items-center gap-3">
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
                                    <button type="button" onclick="openPaymentModal({
                                        reservation_id: '{{ $res->id }}',
                                        room_number: '{{ $room?->room_number ?? '101' }}',
                                        room_name: '{{ addslashes($roomType?->name ?? 'Phòng khách sạn') }}',
                                        pay_amount: {{ $res->deposit > 0 ? $res->deposit : ($invoice?->gross_total ?? ($firstRoomRel?->price ?? 0)) }},
                                        transfer_content: 'DPKS {{ $res->id }}'
                                    })" class="text-xs text-blue-700 hover:text-blue-900 border border-blue-300 bg-blue-50 hover:bg-blue-100 px-3 py-1 rounded-full font-semibold transition inline-flex items-center gap-1 shadow-sm">
                                        <span>📱</span>
                                        <span>Mã QR VietQR</span>
                                    </button>

                                    <!-- Nút hủy đặt phòng -->
                                    @if($res->status === 'Pending')
                                        <form method="POST" action="{{ route('my.bookings.cancel', $res->id) }}" onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn đặt phòng này không?');">
                                            @csrf
                                            <button type="submit" class="text-xs text-rose-600 hover:text-rose-800 border border-rose-200 hover:bg-rose-50 px-3 py-1 rounded-full font-medium transition">
                                                Hủy đặt
                                            </button>
                                        </form>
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
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-400 text-center py-6 text-sm border-t border-slate-800">
        <p>© 2026 Khách Sạn 3 Miền. Hệ thống đặt phòng khách sạn trực tuyến hàng đầu.</p>
    </footer>

    @include('components.vietqr-payment-modal')
    @include('components.chatbot-bubble')
</body>
</html>
