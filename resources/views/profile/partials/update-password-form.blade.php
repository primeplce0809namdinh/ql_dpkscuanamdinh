<section>
    <form method="post" action="{{ route('password.update') }}" class="space-y-4">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="block text-xs font-bold text-gray-700 mb-1.5">
                <i class="fa-solid fa-key text-slate-500 mr-1.5"></i>Mật khẩu hiện tại
            </label>
            <x-text-input id="update_password_current_password" name="current_password" type="password" class="block w-full text-sm rounded-xl border-slate-300 focus:border-emerald-600 focus:ring-emerald-600" autocomplete="current-password" placeholder="Nhập mật khẩu đang sử dụng" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-1.5" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="update_password_password" class="block text-xs font-bold text-gray-700 mb-1.5">
                    <i class="fa-solid fa-lock text-emerald-600 mr-1.5"></i>Mật khẩu mới
                </label>
                <x-text-input id="update_password_password" name="password" type="password" class="block w-full text-sm rounded-xl border-slate-300 focus:border-emerald-600 focus:ring-emerald-600" autocomplete="new-password" placeholder="Tối thiểu 8 ký tự" />
                <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-1.5" />
            </div>

            <div>
                <label for="update_password_password_confirmation" class="block text-xs font-bold text-gray-700 mb-1.5">
                    <i class="fa-solid fa-shield-halved text-emerald-600 mr-1.5"></i>Xác nhận mật khẩu mới
                </label>
                <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="block w-full text-sm rounded-xl border-slate-300 focus:border-emerald-600 focus:ring-emerald-600" autocomplete="new-password" placeholder="Nhập lại mật khẩu mới" />
                <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-1.5" />
            </div>
        </div>

        <div class="flex items-center gap-4 pt-1">
            <button type="submit" class="inline-flex items-center gap-2 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs uppercase tracking-wider px-5 py-2.5 rounded-xl shadow-sm transition cursor-pointer">
                <i class="fa-solid fa-shield-halved"></i>
                <span>Cập nhật mật khẩu</span>
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2500)"
                    class="text-sm font-bold text-emerald-600 inline-flex items-center gap-1.5"
                >
                    <i class="fa-solid fa-circle-check"></i>
                    <span>Đã đổi mật khẩu thành công!</span>
                </p>
            @endif
        </div>
    </form>
</section>
