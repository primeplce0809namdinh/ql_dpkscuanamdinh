<section>
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('patch')

        @if ($errors->any())
            <div class="p-3.5 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-xs space-y-1">
                <div class="font-bold flex items-center gap-1.5">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>Không thể lưu thay đổi, vui lòng kiểm tra lại:</span>
                </div>
                <ul class="list-disc list-inside space-y-0.5 pl-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- KHỐI 1: ẢNH ĐẠI DIỆN -->
        <div class="p-4 sm:p-5 bg-slate-50/90 border border-slate-200/80 rounded-xl">
            <div class="flex items-center gap-2 font-bold text-gray-800 text-sm mb-3">
                <span class="w-7 h-7 rounded-lg bg-blue-100 text-blue-700 inline-flex items-center justify-center text-xs">
                    <i class="fa-solid fa-camera"></i>
                </span>
                <span>Ảnh đại diện (Avatar)</span>
            </div>

            <div class="flex items-center gap-5 flex-wrap">
                <div class="relative w-20 h-20 rounded-full overflow-hidden border-2 border-white shadow-md bg-gradient-to-tr from-amber-400 to-amber-200 flex items-center justify-center text-slate-900 font-extrabold text-2xl flex-shrink-0">
                    @if($user->avatar_url)
                        <img id="avatar_preview" src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                    @else
                        <img id="avatar_preview" src="" alt="Preview" class="w-full h-full object-cover hidden">
                        <span id="avatar_initial">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                    @endif
                </div>

                <div class="flex-1 min-w-[200px]">
                    <input type="file" id="avatar_input" name="avatar" accept="image/png, image/jpeg, image/jpg, image/webp" class="block w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-700 cursor-pointer">
                    <p class="text-[11px] text-gray-500 mt-1.5">Hỗ trợ JPG, PNG, WEBP tối đa 5MB. Ảnh hiển thị ở thanh tài khoản và đánh giá phòng.</p>

                    @if($user->avatar_url)
                        <label class="inline-flex items-center gap-1.5 mt-2 text-xs text-rose-600 cursor-pointer font-medium hover:underline">
                            <input type="checkbox" name="remove_avatar" value="1" class="rounded border-gray-300 text-rose-600 focus:ring-rose-500">
                            <i class="fa-solid fa-trash-can text-[11px]"></i>
                            <span>Xóa ảnh đại diện hiện tại (Dùng chữ cái mặc định)</span>
                        </label>
                    @endif
                </div>
            </div>
            <x-input-error class="mt-2" :messages="$errors->get('avatar')" />
        </div>

        <!-- KHỐI 2: THÔNG TIN CƠ BẢN & ĐỊNH DANH -->
        <div class="p-4 sm:p-5 bg-white border border-slate-200/80 rounded-xl space-y-4">
            <div class="flex items-center justify-between pb-2.5 border-b border-slate-100">
                <div class="flex items-center gap-2 font-bold text-gray-900 text-sm">
                    <span class="w-7 h-7 rounded-lg bg-indigo-50 text-indigo-700 inline-flex items-center justify-center text-xs">
                        <i class="fa-solid fa-address-card"></i>
                    </span>
                    <span>Thông tin cá nhân &amp; Định danh nhận phòng</span>
                </div>
                <span class="text-[11px] font-semibold text-slate-400">Hỗ trợ check-in nhanh tại quầy</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Họ và tên -->
                <div>
                    <label for="name" class="block text-xs font-bold text-gray-700 mb-1.5">
                        <i class="fa-solid fa-user text-blue-600 mr-1.5"></i>Họ và tên <span class="text-rose-500">*</span>
                    </label>
                    <x-text-input id="name" name="name" type="text" class="block w-full text-sm rounded-xl border-slate-300 focus:border-blue-600 focus:ring-blue-600" :value="old('name', $user->name)" required autocomplete="name" placeholder="Nhập họ và tên đầy đủ" />
                    <x-input-error class="mt-1.5" :messages="$errors->get('name')" />
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-xs font-bold text-gray-700 mb-1.5">
                        <i class="fa-solid fa-envelope text-sky-600 mr-1.5"></i>Địa chỉ Email <span class="text-rose-500">*</span>
                    </label>
                    <x-text-input id="email" name="email" type="email" class="block w-full text-sm rounded-xl border-slate-300 focus:border-blue-600 focus:ring-blue-600" :value="old('email', $user->email)" required autocomplete="username" placeholder="email@example.com" />
                    <x-input-error class="mt-1.5" :messages="$errors->get('email')" />
                </div>

                <!-- Số điện thoại -->
                <div>
                    <label for="phone" class="block text-xs font-bold text-gray-700 mb-1.5">
                        <i class="fa-solid fa-phone text-emerald-600 mr-1.5"></i>Số điện thoại liên hệ
                    </label>
                    <x-text-input id="phone" name="phone" type="tel" class="block w-full text-sm rounded-xl border-slate-300 focus:border-blue-600 focus:ring-blue-600" :value="old('phone', $user->phone)" autocomplete="tel" placeholder="VD: 0912 345 678" />
                    <x-input-error class="mt-1.5" :messages="$errors->get('phone')" />
                </div>

                <!-- Ngày sinh -->
                <div>
                    <label for="date_of_birth" class="block text-xs font-bold text-gray-700 mb-1.5">
                        <i class="fa-solid fa-cake-candles text-rose-500 mr-1.5"></i>Ngày sinh
                    </label>
                    <x-text-input id="date_of_birth" name="date_of_birth" type="date" max="{{ date('Y-m-d') }}" class="block w-full text-sm rounded-xl border-slate-300 focus:border-blue-600 focus:ring-blue-600" :value="old('date_of_birth', $user->date_of_birth ? $user->date_of_birth->format('Y-m-d') : '')" />
                    <x-input-error class="mt-1.5" :messages="$errors->get('date_of_birth')" />
                </div>

                <!-- Giới tính -->
                <div>
                    <span class="block text-xs font-bold text-gray-700 mb-1.5">
                        <i class="fa-solid fa-venus-mars text-purple-600 mr-1.5"></i>Giới tính
                    </span>
                    @php
                        $selectedGender = old('gender', $user->gender ?? '');
                        $genderOptions = [
                            'male' => ['label' => 'Nam', 'icon' => 'fa-mars', 'color' => 'text-blue-600'],
                            'female' => ['label' => 'Nữ', 'icon' => 'fa-venus', 'color' => 'text-pink-600'],
                            'other' => ['label' => 'Khác', 'icon' => 'fa-genderless', 'color' => 'text-slate-600'],
                        ];
                    @endphp
                    <div class="grid grid-cols-3 gap-2">
                        @foreach($genderOptions as $val => $opt)
                            <label class="cursor-pointer">
                                <input type="radio" name="gender" value="{{ $val }}" class="peer sr-only" {{ $selectedGender === $val ? 'checked' : '' }}>
                                <span class="flex items-center justify-center gap-1.5 py-2 px-2.5 text-xs font-semibold rounded-xl border border-slate-300 bg-slate-50 text-slate-700 peer-checked:bg-blue-600 peer-checked:text-white peer-checked:border-blue-600 transition shadow-sm">
                                    <i class="fa-solid {{ $opt['icon'] }}"></i>
                                    <span>{{ $opt['label'] }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    <x-input-error class="mt-1.5" :messages="$errors->get('gender')" />
                </div>

                <!-- Số CCCD / CMND -->
                <div>
                    <label for="cccd" class="block text-xs font-bold text-gray-700 mb-1.5">
                        <i class="fa-solid fa-id-card text-amber-600 mr-1.5"></i>Số CCCD / CMND
                    </label>
                    <x-text-input id="cccd" name="cccd" type="text" maxlength="12" inputmode="numeric" class="block w-full text-sm rounded-xl border-slate-300 focus:border-blue-600 focus:ring-blue-600 font-mono" :value="old('cccd', $user->cccd)" placeholder="VD: 079200012345 (9-12 số)" />
                    <x-input-error class="mt-1.5" :messages="$errors->get('cccd')" />
                </div>
            </div>

            <!-- Địa chỉ nhà -->
            <div>
                <label for="address" class="block text-xs font-bold text-gray-700 mb-1.5">
                    <i class="fa-solid fa-house-chimney text-teal-600 mr-1.5"></i>Địa chỉ nhà / Nơi cư trú
                </label>
                <x-text-input id="address" name="address" type="text" class="block w-full text-sm rounded-xl border-slate-300 focus:border-blue-600 focus:ring-blue-600" :value="old('address', $user->address)" autocomplete="street-address" placeholder="Số nhà, tên đường, phường/xã, quận/huyện, tỉnh/thành phố..." />
                <x-input-error class="mt-1.5" :messages="$errors->get('address')" />
            </div>

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="p-3 bg-amber-50 border border-amber-200 rounded-xl">
                    <p class="text-xs text-amber-900">
                        <i class="fa-solid fa-circle-exclamation mr-1"></i>
                        {{ __('Địa chỉ email của bạn chưa được xác thực.') }}

                        <button form="send-verification" class="underline font-semibold text-blue-700 hover:text-blue-900 ml-1">
                            {{ __('Bấm vào đây để gửi lại email xác thực.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-1.5 font-semibold text-xs text-emerald-700">
                            {{ __('Liên kết xác thực mới đã được gửi tới hòm thư của bạn.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <!-- KHỐI 3: THẺ & TÀI KHOẢN NGÂN HÀNG -->
        <div id="payment-card-section" class="p-4 sm:p-5 bg-white border border-slate-200/80 rounded-xl space-y-4 scroll-mt-6">
            <div class="flex items-center justify-between pb-2.5 border-b border-slate-100 flex-wrap gap-2">
                <div class="flex items-center gap-2 font-bold text-gray-900 text-sm">
                    <span class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-700 inline-flex items-center justify-center text-xs">
                        <i class="fa-solid fa-building-columns"></i>
                    </span>
                    <span>Thẻ &amp; Tài khoản ngân hàng liên kết</span>
                </div>
                <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-full">
                    <i class="fa-solid fa-shield-halved"></i> Dùng để hoàn tiền &amp; thanh toán nhanh
                </span>
            </div>

            <!-- Khung mô phỏng thẻ/tài khoản trực quan -->
            @php
                $selectedPayType = old('payment_method_type', $user->payment_method_type ?? 'bank');
                $previewBankName = old('bank_name', $user->bank_name) ?: 'Chưa liên kết ngân hàng / thẻ';
                $previewNumber = old('bank_account_number', $user->bank_account_number) ?: '•••• •••• •••• ••••';
                $previewHolder = old('bank_account_holder', $user->bank_account_holder) ?: strtoupper($user->name ?? 'CHỦ TÀI KHOẢN');
            @endphp
            <div class="rounded-2xl p-4 bg-gradient-to-br from-slate-900 via-[#1e3a8a] to-blue-700 text-white shadow-md relative overflow-hidden">
                <div class="absolute -right-6 -top-6 w-28 h-28 bg-white/10 rounded-full blur-xl pointer-events-none"></div>
                <div class="flex items-center justify-between text-xs opacity-90 mb-3">
                    <span id="preview_pay_badge" class="inline-flex items-center gap-1.5 bg-white/15 px-2.5 py-0.5 rounded-full font-semibold">
                        <i class="fa-solid {{ $selectedPayType === 'card' ? 'fa-credit-card' : 'fa-building-columns' }}"></i>
                        <span>{{ $selectedPayType === 'card' ? 'Thẻ thanh toán' : 'Tài khoản ngân hàng' }}</span>
                    </span>
                    <i class="fa-solid fa-wifi rotate-90 text-amber-300"></i>
                </div>
                <div id="preview_bank_name" class="text-sm font-bold text-amber-200 tracking-wide">
                    {{ $previewBankName }}
                </div>
                <div id="preview_bank_number" class="text-base sm:text-lg font-mono font-bold tracking-widest mt-1">
                    {{ $previewNumber }}
                </div>
                <div class="flex items-center justify-between mt-3 pt-2 border-t border-white/15 text-[11px] text-blue-100">
                    <span>CHỦ TÀI KHOẢN / THẺ</span>
                    <strong id="preview_bank_holder" class="text-white uppercase tracking-wider">{{ $previewHolder }}</strong>
                </div>
            </div>

            <!-- Chọn loại liên kết -->
            <div>
                <span class="block text-xs font-bold text-gray-700 mb-1.5">
                    <i class="fa-solid fa-wallet text-indigo-600 mr-1.5"></i>Loại phương thức liên kết
                </span>
                <div class="grid grid-cols-2 gap-2.5">
                    <label class="cursor-pointer">
                        <input type="radio" name="payment_method_type" value="bank" class="peer sr-only" {{ $selectedPayType !== 'card' ? 'checked' : '' }} onchange="updateBankCardPreview()">
                        <span class="flex items-center justify-center gap-2 py-2.5 px-3 text-xs font-bold rounded-xl border border-slate-300 bg-slate-50 text-slate-700 peer-checked:bg-blue-900 peer-checked:text-white peer-checked:border-blue-900 transition">
                            <i class="fa-solid fa-building-columns"></i>
                            <span>Tài khoản ngân hàng</span>
                        </span>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="payment_method_type" value="card" class="peer sr-only" {{ $selectedPayType === 'card' ? 'checked' : '' }} onchange="updateBankCardPreview()">
                        <span class="flex items-center justify-center gap-2 py-2.5 px-3 text-xs font-bold rounded-xl border border-slate-300 bg-slate-50 text-slate-700 peer-checked:bg-blue-900 peer-checked:text-white peer-checked:border-blue-900 transition">
                            <i class="fa-solid fa-credit-card"></i>
                            <span>Thẻ tín dụng / Ghi nợ</span>
                        </span>
                    </label>
                </div>
                <x-input-error class="mt-1.5" :messages="$errors->get('payment_method_type')" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Tên ngân hàng / Loại thẻ -->
                <div>
                    <label for="bank_name" class="block text-xs font-bold text-gray-700 mb-1.5">
                        <i class="fa-solid fa-landmark text-blue-700 mr-1.5"></i>Ngân hàng / Tổ chức thẻ
                    </label>
                    <x-text-input id="bank_name" name="bank_name" list="vn_bank_options" type="text" class="block w-full text-sm rounded-xl border-slate-300 focus:border-blue-600 focus:ring-blue-600" :value="old('bank_name', $user->bank_name)" placeholder="VD: TPBank, Vietcombank, Visa..." oninput="updateBankCardPreview()" />
                    <datalist id="vn_bank_options">
                        <option value="TPBank (Ngân hàng Tiên Phong)"></option>
                        <option value="Vietcombank"></option>
                        <option value="MB Bank"></option>
                        <option value="Techcombank"></option>
                        <option value="BIDV"></option>
                        <option value="VietinBank"></option>
                        <option value="ACB"></option>
                        <option value="VPBank"></option>
                        <option value="Sacombank"></option>
                        <option value="Agribank"></option>
                        <option value="Thẻ Visa Quốc Tế"></option>
                        <option value="Thẻ Mastercard"></option>
                    </datalist>
                    <x-input-error class="mt-1.5" :messages="$errors->get('bank_name')" />
                </div>

                <!-- Số tài khoản / Số thẻ -->
                <div>
                    <label for="bank_account_number" class="block text-xs font-bold text-gray-700 mb-1.5">
                        <i class="fa-solid fa-hashtag text-emerald-700 mr-1.5"></i>Số tài khoản / Số thẻ
                    </label>
                    <x-text-input id="bank_account_number" name="bank_account_number" type="text" class="block w-full text-sm rounded-xl border-slate-300 focus:border-blue-600 focus:ring-blue-600 font-mono" :value="old('bank_account_number', $user->bank_account_number)" placeholder="VD: 1000 2046 759" oninput="updateBankCardPreview()" />
                    <x-input-error class="mt-1.5" :messages="$errors->get('bank_account_number')" />
                </div>
            </div>

            <!-- Tên chủ tài khoản / Tên trên thẻ -->
            <div>
                <label for="bank_account_holder" class="block text-xs font-bold text-gray-700 mb-1.5">
                    <i class="fa-solid fa-user-check text-indigo-700 mr-1.5"></i>Tên chủ tài khoản / In trên thẻ (Không dấu)
                </label>
                <x-text-input id="bank_account_holder" name="bank_account_holder" type="text" class="block w-full text-sm rounded-xl border-slate-300 focus:border-blue-600 focus:ring-blue-600 uppercase font-semibold" :value="old('bank_account_holder', $user->bank_account_holder)" placeholder="VD: NGUYEN VAN A" oninput="updateBankCardPreview()" />
                <x-input-error class="mt-1.5" :messages="$errors->get('bank_account_holder')" />
            </div>
        </div>

        <div class="flex items-center gap-4 flex-wrap pt-1">
            <button type="submit" class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-900 to-blue-700 hover:from-blue-800 hover:to-blue-600 text-white font-bold text-xs uppercase tracking-wider px-6 py-3 rounded-xl shadow-md transition cursor-pointer">
                <i class="fa-solid fa-floppy-disk"></i>
                <span>Lưu toàn bộ thay đổi</span>
            </button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 3500)"
                    class="text-sm font-bold text-emerald-600 inline-flex items-center gap-1.5"
                >
                    <i class="fa-solid fa-circle-check"></i>
                    <span>Đã cập nhật hồ sơ thành công!</span>
                </p>
            @endif
        </div>
    </form>

    <script>
        document.getElementById('avatar_input')?.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const removeCheckbox = document.querySelector('input[name="remove_avatar"]');
                if (removeCheckbox) {
                    removeCheckbox.checked = false;
                }
                const reader = new FileReader();
                reader.onload = function(evt) {
                    const img = document.getElementById('avatar_preview');
                    const initial = document.getElementById('avatar_initial');
                    if (img) {
                        img.src = evt.target.result;
                        img.classList.remove('hidden');
                    }
                    if (initial) {
                        initial.classList.add('hidden');
                    }
                };
                reader.readAsDataURL(file);
            }
        });

        function updateBankCardPreview() {
            const payType = document.querySelector('input[name="payment_method_type"]:checked')?.value || 'bank';
            const bankName = (document.getElementById('bank_name')?.value || '').trim();
            const bankNum = (document.getElementById('bank_account_number')?.value || '').trim();
            const holderInput = document.getElementById('bank_account_holder');
            const holder = (holderInput?.value || '').trim().toUpperCase();
            const userName = @json(strtoupper($user->name ?? 'CHỦ TÀI KHOẢN'));

            const badgeEl = document.getElementById('preview_pay_badge');
            const bankNameEl = document.getElementById('preview_bank_name');
            const bankNumEl = document.getElementById('preview_bank_number');
            const holderEl = document.getElementById('preview_bank_holder');

            if (badgeEl) {
                badgeEl.innerHTML = payType === 'card'
                    ? '<i class="fa-solid fa-credit-card"></i><span>Thẻ thanh toán</span>'
                    : '<i class="fa-solid fa-building-columns"></i><span>Tài khoản ngân hàng</span>';
            }
            if (bankNameEl) {
                bankNameEl.textContent = bankName || 'Chưa liên kết ngân hàng / thẻ';
            }
            if (bankNumEl) {
                bankNumEl.textContent = bankNum || '•••• •••• •••• ••••';
            }
            if (holderEl) {
                holderEl.textContent = holder || userName;
            }
        }
    </script>
</section>
