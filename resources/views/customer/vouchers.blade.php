<x-customer-portal-layout title="Ví Ưu Đãi & Mã Giảm Giá - Khách sạn 3 miền">
    <!-- Banner nổi bật đầu trang -->
    <div class="rounded-2xl bg-gradient-to-r from-[#0f2942] via-[#1e3a8a] to-[#0284c7] text-white p-6 sm:p-7 mb-8 shadow-lg relative overflow-hidden">
        <div class="absolute -right-8 -top-8 w-44 h-44 rounded-full bg-amber-400/20 blur-2xl pointer-events-none"></div>
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-5">
            <div>
                <div class="inline-flex items-center gap-2 bg-amber-400 text-slate-900 text-[11px] font-extrabold px-3 py-1 rounded-full uppercase tracking-wider mb-2.5 shadow-sm">
                    <i class="fa-solid fa-gift"></i>
                    <span>3 Mã Giảm Giá Đang Khả Dụng</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold serif-font tracking-tight">Ví Ưu Đãi &amp; Mã Giảm Giá Thành Viên</h1>
                <p class="text-blue-100 text-xs sm:text-sm mt-1.5 max-w-2xl">
                    Dành riêng cho <strong class="text-amber-300">{{ $loyalty['priority_label'] }}</strong> ({{ number_format($loyalty['points']) }} Điểm). Sao chép mã hoặc bấm <strong>Áp mã &amp; Đặt phòng</strong> để hệ thống tự điền sẵn cho bạn!
                </p>
            </div>
            <a href="{{ route('home') }}#offers-section" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-900 font-bold text-xs sm:text-sm transition shadow shrink-0">
                <i class="fa-solid fa-hotel"></i>
                <span>Khám phá tất cả phòng</span>
            </a>
        </div>
    </div>

    <!-- Danh sách Voucher dạng Vé (E-Voucher Cards) -->
    <div class="space-y-6">
        @foreach($vouchers as $voucher)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden hover:shadow-md transition">
                <div class="grid grid-cols-1 md:grid-cols-12">
                    <!-- Cột trái: Phần mệnh giá ưu đãi nổi bật -->
                    <div class="md:col-span-4 bg-gradient-to-br {{ $voucher['gradient'] }} text-white p-6 flex flex-col justify-between relative">
                        <div>
                            <span class="inline-block bg-white/20 backdrop-blur-sm text-white text-[11px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">
                                Mã thành viên
                            </span>
                            <div class="text-3xl sm:text-4xl font-extrabold mt-3 tracking-tight">
                                {{ $voucher['badge'] }}
                            </div>
                            <div class="text-xs text-white/85 mt-1">{{ $voucher['condition'] }}</div>
                        </div>

                        <div class="mt-5 pt-4 border-t border-white/20 flex items-center justify-between gap-2">
                            <div>
                                <div class="text-[10px] uppercase tracking-wider text-white/75">Mã áp dụng</div>
                                <div class="font-mono font-extrabold text-lg tracking-wider">{{ $voucher['code'] }}</div>
                            </div>
                            <button
                                type="button"
                                onclick="copyPromoCode('{{ $voucher['code'] }}', this)"
                                class="px-3.5 py-2 rounded-xl bg-white text-slate-900 hover:bg-amber-300 font-bold text-xs transition inline-flex items-center gap-1.5 shadow-sm shrink-0"
                            >
                                <i class="fa-regular fa-copy"></i>
                                <span>Sao chép mã</span>
                            </button>
                        </div>
                    </div>

                    <!-- Cột phải: Chi tiết & danh sách phòng áp dụng nhanh -->
                    <div class="md:col-span-8 p-6 flex flex-col justify-between gap-4">
                        <div>
                            <div class="flex items-center justify-between gap-2 flex-wrap">
                                <h2 class="text-lg font-extrabold text-slate-900">{{ $voucher['title'] }}</h2>
                                <span class="font-mono font-bold text-xs px-2.5 py-1 rounded-lg {{ $voucher['tag_cls'] }}">
                                    {{ $voucher['code'] }}
                                </span>
                            </div>
                            <p class="text-xs sm:text-sm text-slate-600 mt-1.5">
                                <i class="fa-solid fa-circle-check text-emerald-600 mr-1.5"></i>{{ $voucher['perks'] }}
                            </p>
                        </div>

                        @if($voucher['rooms']->isNotEmpty())
                            <div class="pt-3 border-t border-slate-100">
                                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-2.5">
                                    Chọn phòng áp dụng sẵn mã {{ $voucher['code'] }}:
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                    @foreach($voucher['rooms'] as $roomType)
                                        <a href="{{ route('rooms.show', [$roomType->id, 'voucher' => $voucher['code']]) }}#booking-form-card"
                                           class="p-2.5 rounded-xl border {{ $voucher['soft_bg'] }} hover:shadow-sm transition flex items-center justify-between gap-2 group">
                                            <div class="min-w-0">
                                                <div class="text-xs font-bold text-slate-900 truncate group-hover:text-blue-700">{{ $roomType->name }}</div>
                                                <div class="text-[11px] text-slate-500">Từ {{ number_format((float) $roomType->price_per_day, 0, ',', '.') }}đ / đêm</div>
                                            </div>
                                            <span class="text-[11px] font-bold px-2.5 py-1 rounded-lg bg-white border {{ $voucher['badge_cls'] }} shrink-0 whitespace-nowrap">
                                                Áp mã &rarr;
                                            </span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <script>
        function copyPromoCode(code, button) {
            const resetBtn = function () {
                button.innerHTML = '<i class="fa-regular fa-copy"></i><span>Sao chép mã</span>';
            };
            const showCopied = function () {
                button.innerHTML = '<i class="fa-solid fa-check text-emerald-600"></i><span>Đã sao chép!</span>';
                setTimeout(resetBtn, 2000);
            };

            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(code).then(showCopied).catch(showCopied);
            } else {
                const tmp = document.createElement('input');
                tmp.value = code;
                document.body.appendChild(tmp);
                tmp.select();
                document.execCommand('copy');
                document.body.removeChild(tmp);
                showCopied();
            }
        }
    </script>
</x-customer-portal-layout>
