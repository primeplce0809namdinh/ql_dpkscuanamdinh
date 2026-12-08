<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4 flex-wrap">
            <h2 class="font-bold text-xl text-gray-800 leading-tight flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-700 inline-flex items-center justify-center text-sm">
                    <i class="fa-solid fa-circle-user"></i>
                </span>
                <span>{{ __('Tài Khoản & Hồ Sơ Thành Viên') }}</span>
            </h2>
            <a href="{{ route('home') }}" class="text-sm text-blue-700 hover:text-blue-900 font-semibold inline-flex items-center gap-1.5">
                <i class="fa-solid fa-arrow-left text-xs"></i>
                <span>Về trang chủ đặt phòng</span>
            </a>
        </div>
    </x-slot>

    @php
        $loyalty = $loyalty ?? $user->getLoyaltyStats();
    @endphp

    <!-- BANNER CHÀO MỪNG THÀNH VIÊN -->
    <div id="member-tier" class="bg-gradient-to-r from-[#003580] via-[#0f2942] to-[#1e3a8a] text-white py-8 px-4 sm:px-6 lg:px-8 border-b border-blue-950 shadow-md scroll-mt-6">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <!-- THÔNG TIN THÀNH VIÊN -->
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-full overflow-hidden bg-gradient-to-tr from-amber-400 to-amber-200 text-slate-900 font-extrabold text-2xl flex items-center justify-center shadow-lg border-2 border-white/80 flex-shrink-0">
                        @if($user->avatar_url)
                            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        @endif
                    </div>
                    <div>
                        <div class="text-xs font-semibold tracking-wider text-amber-300 uppercase">Khách Sạn 3 Miền Member</div>
                        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Chào mừng, {{ $user->name }}!</h1>
                        <div class="flex items-center gap-2.5 mt-2 flex-wrap">
                            <span class="inline-flex items-center gap-1.5 text-white border border-white/30 text-xs font-bold px-2.5 py-0.5 rounded-full shadow-sm" style="background: {{ $loyalty['banner_gradient'] }};">
                                <i class="fa-solid fa-medal text-[11px]"></i> {{ $loyalty['priority_label'] }}
                            </span>
                            <span class="inline-flex items-center gap-1.5 bg-amber-400/20 text-amber-200 border border-amber-300/40 text-xs font-bold px-2.5 py-0.5 rounded-full">
                                <i class="fa-solid fa-coins text-[11px] text-amber-300"></i> {{ number_format($loyalty['points']) }} Điểm thưởng
                            </span>
                            <span class="inline-flex items-center gap-1.5 bg-emerald-400/20 text-emerald-100 border border-emerald-300/40 text-xs font-bold px-2.5 py-0.5 rounded-full">
                                <i class="fa-solid fa-wallet text-[11px] text-emerald-300"></i> Số dư: {{ number_format((float) ($user->wallet_balance ?? 0), 0, ',', '.') }}đ
                            </span>
                            <span class="inline-flex items-center gap-1.5 text-xs text-blue-100">
                                <i class="fa-solid fa-envelope text-sky-300"></i>
                                <strong class="text-white">{{ $user->email }}</strong>
                            </span>
                            @if(!empty($user->phone))
                                <span class="inline-flex items-center gap-1.5 text-xs text-blue-100">
                                    <i class="fa-solid fa-phone text-emerald-300"></i>
                                    <strong class="text-white">{{ $user->phone }}</strong>
                                </span>
                            @endif
                            @if(!empty($user->gender))
                                <span class="inline-flex items-center gap-1 bg-white/10 text-blue-100 text-xs px-2 py-0.5 rounded-full">
                                    <i class="fa-solid fa-venus-mars text-[11px]"></i> {{ $user->gender_label }}
                                </span>
                            @endif
                            @if($user->isAdmin())
                                <span class="bg-rose-500/90 text-white text-xs font-bold px-2.5 py-0.5 rounded-full inline-flex items-center gap-1">
                                    <i class="fa-solid fa-shield-halved text-[10px]"></i> Quản trị viên
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- TIẾN ĐỘ THÀNH VIÊN -->
                <div class="flex items-center gap-3.5 bg-white/10 backdrop-blur-md border border-white/20 p-4 rounded-xl text-xs sm:text-sm">
                    <div class="w-11 h-11 rounded-xl bg-amber-400/20 text-amber-300 flex items-center justify-center text-lg font-bold shrink-0">
                        <i class="fa-solid fa-gift"></i>
                    </div>
                    <div>
                        <div class="font-bold text-white">Đã tích lũy {{ number_format($loyalty['points']) }} Điểm ({{ $loyalty['bookings'] }} đơn)</div>
                        <div class="text-blue-200 text-xs mt-0.5">
                            @if($loyalty['next_tier_name'])
                                Còn {{ $loyalty['remaining_to_next'] }} đơn để thăng hạng <strong class="text-amber-300">{{ $loyalty['next_tier_name'] }}</strong>
                            @else
                                Bạn đang ở <strong class="text-amber-300">Hạng ưu tiên cao nhất</strong>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- THANH ĐẶC QUYỀN GENIUS 3 MIỀN -->
            <div class="mt-6 pt-6 border-t border-white/15">
                <div class="text-xs font-bold uppercase tracking-wider text-amber-300 mb-3 flex items-center gap-2">
                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                    <span>Đặc quyền thành viên của bạn trên hệ thống Khách Sạn 3 Miền</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="bg-white/10 backdrop-blur-sm border border-white/15 rounded-xl p-3.5 flex items-center gap-3">
                        <span class="w-10 h-10 rounded-xl bg-sky-400/20 text-sky-200 flex items-center justify-center text-lg shrink-0">
                            <i class="fa-solid fa-hotel"></i>
                        </span>
                        <div>
                            <div class="font-bold text-sm text-white">Giảm 10% - 20% tiền phòng</div>
                            <div class="text-xs text-blue-200 mt-0.5">Áp dụng mã SUMMER20 &amp; EARLYBIRD</div>
                        </div>
                    </div>

                    <div class="bg-white/10 backdrop-blur-sm border border-white/15 rounded-xl p-3.5 flex items-center gap-3">
                        <span class="w-10 h-10 rounded-xl bg-amber-400/20 text-amber-200 flex items-center justify-center text-lg shrink-0">
                            <i class="fa-solid fa-mug-hot"></i>
                        </span>
                        <div>
                            <div class="font-bold text-sm text-white">Miễn phí bữa sáng cao cấp</div>
                            <div class="text-xs text-blue-200 mt-0.5">Tại các phòng tiêu chuẩn 4-5 sao</div>
                        </div>
                    </div>

                    <div class="bg-white/10 backdrop-blur-sm border border-white/15 rounded-xl p-3.5 flex items-center gap-3">
                        <span class="w-10 h-10 rounded-xl bg-emerald-400/20 text-emerald-200 flex items-center justify-center text-lg shrink-0">
                            <i class="fa-solid fa-robot"></i>
                        </span>
                        <div>
                            <div class="font-bold text-sm text-white">Tiếp tân AI hỗ trợ 24/7</div>
                            <div class="text-xs text-blue-200 mt-0.5">Tra cứu phòng &amp; giữ chỗ tức thì</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- NỘI DUNG CHÍNH -->
    <div class="py-10 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                <!-- CỘT ĐIỀU HƯỚNG TÀI KHOẢN KIỂU THẺ THÀNH VIÊN -->
                <aside class="lg:col-span-3 lg:sticky lg:top-6">
                    <x-member-account-menu mode="sidebar" />
                </aside>

                <!-- KHU VỰC NỘI DUNG CHÍNH -->
                <div class="lg:col-span-9">
                    <div class="grid grid-cols-1 xl:grid-cols-12 gap-8">

                <!-- CỘT TRÁI: FORM QUẢN LÝ TÀI KHOẢN -->
                <div class="xl:col-span-7 space-y-6">
                    <div class="flex items-center justify-between border-b border-gray-200 pb-3">
                        <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                            <span class="w-7 h-7 rounded-lg bg-slate-200/80 text-slate-700 inline-flex items-center justify-center text-xs">
                                <i class="fa-solid fa-sliders"></i>
                            </span>
                            <span>Quản lý thông tin tài khoản</span>
                        </h3>
                        <span class="text-xs text-gray-500">Hồ sơ cá nhân, định danh &amp; thanh toán</span>
                    </div>

                    <!-- THẺ 1: THÔNG TIN CÁ NHÂN, ĐỊNH DANH & NGÂN HÀNG -->
                    <div id="profile-info" class="bg-white shadow-sm border border-gray-200/80 rounded-2xl p-6 sm:p-7 hover:shadow-md transition scroll-mt-6">
                        <div class="flex items-center gap-3 pb-4 mb-5 border-b border-gray-100">
                            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center font-bold text-base shrink-0">
                                <i class="fa-solid fa-user-pen"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 text-base">Hồ sơ cá nhân &amp; Thẻ ngân hàng</h4>
                                <p class="text-xs text-gray-500">Cập nhật họ tên, ngày sinh, giới tính, CCCD, địa chỉ nhà và tài khoản/thẻ thanh toán.</p>
                            </div>
                        </div>
                        @include('profile.partials.update-profile-information-form')
                    </div>

                    <!-- THẺ 2: BẢO MẬT & ĐỔI MẬT KHẨU -->
                    <div id="security-section" class="bg-white shadow-sm border border-gray-200/80 rounded-2xl p-6 sm:p-7 hover:shadow-md transition scroll-mt-6">
                        <div class="flex items-center gap-3 pb-4 mb-5 border-b border-gray-100">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold text-base shrink-0">
                                <i class="fa-solid fa-lock"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 text-base">Cài đặt mật khẩu &amp; Bảo mật</h4>
                                <p class="text-xs text-gray-500">Thay đổi mật khẩu định kỳ để bảo vệ thông tin định danh và tài khoản ngân hàng của bạn.</p>
                            </div>
                        </div>
                        @include('profile.partials.update-password-form')
                    </div>

                    <!-- THẺ 3: XÓA TÀI KHOẢN -->
                    <details class="bg-white border border-rose-100 rounded-2xl p-5 shadow-sm group">
                        <summary class="font-bold text-rose-700 cursor-pointer flex items-center justify-between text-sm">
                            <span class="flex items-center gap-2">
                                <i class="fa-solid fa-triangle-exclamation text-rose-600"></i>
                                <span>Khu vực nguy hiểm: Yêu cầu xóa tài khoản</span>
                            </span>
                            <i class="fa-solid fa-chevron-down text-xs text-gray-400 group-open:rotate-180 transition"></i>
                        </summary>
                        <div class="pt-4 mt-4 border-t border-rose-100 text-xs text-gray-600">
                            @include('profile.partials.delete-user-form')
                        </div>
                    </details>
                </div>

                <!-- CỘT PHẢI: TỔNG QUAN ĐỊNH DANH, HOẠT ĐỘNG & ƯU ĐÃI -->
                <div class="xl:col-span-5 space-y-6">
                    <div class="flex items-center justify-between border-b border-gray-200 pb-3">
                        <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                            <span class="w-7 h-7 rounded-lg bg-blue-100 text-blue-700 inline-flex items-center justify-center text-xs">
                                <i class="fa-solid fa-compass"></i>
                            </span>
                            <span>Tổng quan &amp; Ưu đãi nổi bật</span>
                        </h3>
                    </div>

                    <!-- THẺ VÍ MÃ GIẢM GIÁ NỔI BẬT (ĐƯA LÊN ĐẦU ĐỂ KHÁCH DỄ NHÌN THẤY) -->
                    <div id="promo-wallet" class="bg-white border-2 border-amber-300/80 rounded-2xl overflow-hidden shadow-md scroll-mt-6">
                        <div class="bg-gradient-to-r from-[#0f2942] via-[#1e3a8a] to-[#0284c7] px-5 py-4 text-white flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2.5">
                                <span class="w-9 h-9 rounded-xl bg-amber-400 text-slate-900 inline-flex items-center justify-center text-sm font-extrabold shadow-sm shrink-0">
                                    <i class="fa-solid fa-ticket"></i>
                                </span>
                                <div>
                                    <h4 class="font-extrabold text-sm text-white leading-tight">Ví Mã Giảm Giá Đề Xuất</h4>
                                    <p class="text-[11px] text-blue-100 mt-0.5">Sao chép nhanh hoặc chọn phòng áp mã sẵn</p>
                                </div>
                            </div>
                            <span class="text-[11px] text-slate-900 font-extrabold bg-amber-400 px-2.5 py-1 rounded-full shrink-0 shadow-sm">
                                3 Mã Hot
                            </span>
                        </div>

                        <div class="p-5 space-y-3">
                            @php
                                $profileVouchers = [
                                    ['code' => 'SUMMER20', 'title' => 'Giảm 20% Toàn Bộ Kỳ Nghỉ Hè', 'desc' => 'Áp dụng đơn từ 3 đêm lưu trú', 'badge' => '20% OFF', 'box' => 'bg-blue-50/70 border-blue-200', 'tag' => 'bg-blue-100 text-blue-900', 'btn' => 'text-blue-700 border-blue-200 hover:bg-blue-600 hover:text-white'],
                                    ['code' => 'EARLYBIRD', 'title' => 'Đặt Sớm Tiết Kiệm 15%', 'desc' => 'Áp dụng mọi hạng phòng đặt sớm', 'badge' => '15% OFF', 'box' => 'bg-emerald-50/70 border-emerald-200', 'tag' => 'bg-emerald-100 text-emerald-900', 'btn' => 'text-emerald-700 border-emerald-200 hover:bg-emerald-600 hover:text-white'],
                                    ['code' => 'SWEETLOVE', 'title' => 'Giảm 10% + Gói Lãng Mạn Cặp Đôi', 'desc' => 'Tặng set trà chiều & setup phòng', 'badge' => '10% + QUÀ', 'box' => 'bg-pink-50/70 border-pink-200', 'tag' => 'bg-pink-100 text-pink-900', 'btn' => 'text-pink-700 border-pink-200 hover:bg-pink-600 hover:text-white'],
                                ];
                            @endphp
                            @foreach($profileVouchers as $pv)
                                <div class="p-3 border rounded-xl flex items-center justify-between gap-2.5 {{ $pv['box'] }}">
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="font-mono font-extrabold text-xs px-2 py-0.5 rounded {{ $pv['tag'] }}">{{ $pv['code'] }}</span>
                                            <span class="text-[11px] font-extrabold text-slate-700">{{ $pv['badge'] }}</span>
                                        </div>
                                        <div class="text-xs font-bold text-gray-900 mt-1">{{ $pv['title'] }}</div>
                                        <div class="text-[11px] text-gray-500">{{ $pv['desc'] }}</div>
                                    </div>
                                    <button
                                        type="button"
                                        onclick="copyProfilePromo('{{ $pv['code'] }}', this)"
                                        class="text-[11px] font-bold bg-white border px-2.5 py-1.5 rounded-lg transition shrink-0 shadow-sm {{ $pv['btn'] }}"
                                        title="Sao chép mã {{ $pv['code'] }}"
                                    >
                                        <i class="fa-regular fa-copy mr-1"></i>Copy
                                    </button>
                                </div>
                            @endforeach

                            <a href="{{ route('my.vouchers') }}" class="mt-2 inline-flex items-center justify-center gap-2 w-full py-2.5 px-4 rounded-xl bg-blue-900 hover:bg-blue-800 text-white text-xs font-bold transition shadow-sm">
                                <i class="fa-solid fa-wand-magic-sparkles text-amber-300"></i>
                                <span>Xem Ví Ưu Đãi &amp; Chọn Phòng Áp Mã Ngay</span>
                                <i class="fa-solid fa-arrow-right text-[11px]"></i>
                            </a>
                        </div>
                    </div>

                    <script>
                        function copyProfilePromo(code, button) {
                            const showDone = function () {
                                button.innerHTML = '<i class="fa-solid fa-check mr-1"></i>Đã copy';
                                setTimeout(function () {
                                    button.innerHTML = '<i class="fa-regular fa-copy mr-1"></i>Copy';
                                }, 1800);
                            };
                            if (navigator.clipboard && navigator.clipboard.writeText) {
                                navigator.clipboard.writeText(code).then(showDone).catch(showDone);
                            } else {
                                showDone();
                            }
                        }
                    </script>

                    <!-- THẺ TÓM TẮT HỒ SƠ ĐỊNH DANH & THANH TOÁN -->
                    @php
                        $completion = $user->profile_completion;
                    @endphp
                    <div class="bg-white border border-gray-200/80 rounded-2xl p-6 shadow-sm space-y-4">
                        <div class="flex items-center justify-between">
                            <h4 class="font-bold text-gray-900 text-sm flex items-center gap-2">
                                <span class="w-7 h-7 rounded-lg bg-indigo-50 text-indigo-700 inline-flex items-center justify-center text-xs">
                                    <i class="fa-solid fa-id-card"></i>
                                </span>
                                <span>Tình trạng hồ sơ thành viên</span>
                            </h4>
                            <span class="text-xs font-extrabold px-2.5 py-0.5 rounded-full {{ $completion >= 80 ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                {{ $completion }}% hoàn tất
                            </span>
                        </div>

                        <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-500 {{ $completion >= 80 ? 'bg-emerald-500' : 'bg-blue-600' }}" style="width: {{ $completion }}%"></div>
                        </div>

                        <div class="space-y-2.5 text-xs pt-1">
                            <div class="flex items-center justify-between p-2.5 bg-slate-50 rounded-xl gap-2">
                                <span class="text-gray-600 flex items-center gap-2">
                                    <i class="fa-solid fa-cake-candles text-rose-500 w-4 text-center"></i>
                                    <span>Ngày sinh &amp; Giới tính</span>
                                </span>
                                <span class="font-semibold text-gray-900 text-right">
                                    {{ $user->date_of_birth ? $user->date_of_birth->format('d/m/Y') : 'Chưa nhập' }}
                                    @if(!empty($user->gender))
                                        • {{ $user->gender_label }}
                                    @endif
                                </span>
                            </div>

                            <div class="flex items-center justify-between p-2.5 bg-slate-50 rounded-xl gap-2">
                                <span class="text-gray-600 flex items-center gap-2">
                                    <i class="fa-solid fa-id-card text-amber-600 w-4 text-center"></i>
                                    <span>Số CCCD / CMND</span>
                                </span>
                                @if(!empty($user->cccd))
                                    <span class="font-mono font-bold text-emerald-700 inline-flex items-center gap-1">
                                        <i class="fa-solid fa-circle-check text-[11px]"></i>
                                        <span>{{ strlen($user->cccd) > 4 ? str_repeat('•', strlen($user->cccd) - 4) . substr($user->cccd, -4) : $user->cccd }}</span>
                                    </span>
                                @else
                                    <span class="text-slate-400 font-medium">Chưa bổ sung</span>
                                @endif
                            </div>

                            <div class="flex items-start justify-between p-2.5 bg-slate-50 rounded-xl gap-3">
                                <span class="text-gray-600 flex items-center gap-2 shrink-0">
                                    <i class="fa-solid fa-location-dot text-teal-600 w-4 text-center"></i>
                                    <span>Địa chỉ nhà</span>
                                </span>
                                <span class="font-semibold text-gray-900 text-right line-clamp-2">
                                    {{ $user->address ?: 'Chưa cập nhật địa chỉ' }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between p-2.5 bg-slate-50 rounded-xl gap-2">
                                <span class="text-gray-600 flex items-center gap-2">
                                    <i class="fa-solid {{ ($user->payment_method_type ?? 'bank') === 'card' ? 'fa-credit-card' : 'fa-building-columns' }} text-blue-700 w-4 text-center"></i>
                                    <span>Thẻ / Ngân hàng</span>
                                </span>
                                @if(!empty($user->bank_name) && $user->masked_bank_account)
                                    <span class="font-semibold text-blue-900 text-right">
                                        {{ $user->bank_name }} ({{ $user->masked_bank_account }})
                                    </span>
                                @else
                                    <span class="text-slate-400 font-medium">Chưa liên kết</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- THẺ HOẠT ĐỘNG DU LỊCH: ĐẶT CHỖ CỦA TÔI -->
                    <div class="bg-gradient-to-br from-blue-900 to-indigo-900 text-white rounded-2xl p-6 shadow-md relative overflow-hidden">
                        <div class="absolute -right-4 -bottom-4 w-32 h-32 bg-white/10 rounded-full blur-xl pointer-events-none"></div>
                        <div class="flex items-start justify-between relative z-10 gap-3">
                            <div>
                                <span class="bg-amber-400 text-slate-900 text-[11px] font-extrabold px-2.5 py-0.5 rounded-full uppercase tracking-wider">
                                    Chuyến đi của bạn
                                </span>
                                <h4 class="text-xl font-bold mt-2">Đặt Chỗ Của Tôi</h4>
                                <p class="text-blue-200 text-xs mt-1">Xem chi tiết tình trạng phòng, mã QR VietQR và lịch sử check-in.</p>
                            </div>
                            <span class="w-12 h-12 rounded-2xl bg-white/10 text-amber-300 flex items-center justify-center text-2xl shrink-0">
                                <i class="fa-solid fa-suitcase-rolling"></i>
                            </span>
                        </div>

                        <div class="mt-5 pt-4 border-t border-white/20 flex items-center justify-between relative z-10">
                            <div class="text-xs">
                                <span class="text-blue-200">Đơn đã đặt:</span>
                                <strong class="text-amber-300 font-extrabold text-base ml-1">{{ $bookingCount ?? 0 }}</strong>
                            </div>
                            <a href="{{ route('my.bookings') }}" class="bg-amber-400 hover:bg-amber-300 text-slate-900 font-bold text-xs px-4 py-2 rounded-lg transition inline-flex items-center gap-1.5 shadow">
                                <span>Quản lý đơn phòng</span>
                                <i class="fa-solid fa-arrow-right text-[11px]"></i>
                            </a>
                        </div>
                    </div>

                    <!-- THẺ TRỢ GIÚP & HỖ TRỢ 24/7 -->
                    <div class="bg-white border border-gray-200/80 rounded-2xl p-6 shadow-sm">
                        <h4 class="font-bold text-gray-900 text-sm flex items-center gap-2 mb-3">
                            <span class="w-7 h-7 rounded-lg bg-amber-50 text-amber-600 inline-flex items-center justify-center text-xs">
                                <i class="fa-solid fa-bell-concierge"></i>
                            </span>
                            <span>Trung Tâm Trợ Giúp Khách Hàng</span>
                        </h4>
                        <p class="text-xs text-gray-600 mb-4">Cần thay đổi ngày lưu trú hoặc tìm kiếm phòng gấp? Chúng tôi luôn sẵn sàng hỗ trợ bạn.</p>

                        <div class="space-y-2.5 text-xs">
                            <div class="flex items-center justify-between p-2.5 bg-gray-50 rounded-xl">
                                <span class="font-medium text-gray-700 inline-flex items-center gap-2">
                                    <i class="fa-solid fa-robot text-blue-600 w-4 text-center"></i>
                                    <span>Trợ lý AI Khách Sạn 3 Miền</span>
                                </span>
                                <span class="text-emerald-700 font-bold">Trực tuyến 24/7</span>
                            </div>
                            <div class="flex items-center justify-between p-2.5 bg-gray-50 rounded-xl">
                                <span class="font-medium text-gray-700 inline-flex items-center gap-2">
                                    <i class="fa-solid fa-headset text-indigo-600 w-4 text-center"></i>
                                    <span>Tổng đài chăm sóc khách sạn</span>
                                </span>
                                <strong class="text-blue-900">1900 6868</strong>
                            </div>
                            <div class="flex items-center justify-between p-2.5 bg-gray-50 rounded-xl">
                                <span class="font-medium text-gray-700 inline-flex items-center gap-2">
                                    <i class="fa-solid fa-envelope text-sky-600 w-4 text-center"></i>
                                    <span>Email hỗ trợ trực tiếp</span>
                                </span>
                                <span class="text-gray-800">support@khachsan3mien.com</span>
                            </div>
                        </div>
                    </div>
                </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
