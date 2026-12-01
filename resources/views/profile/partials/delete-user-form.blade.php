<section class="space-y-4">
    <p class="text-xs text-gray-600 leading-relaxed">
        Khi bạn xóa tài khoản, toàn bộ thông tin hồ sơ, thông tin định danh và các dữ liệu liên kết sẽ bị xóa vĩnh viễn khỏi hệ thống. Vui lòng cân nhắc kỹ trước khi thực hiện.
    </p>

    <button
        type="button"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="inline-flex items-center gap-2 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs uppercase tracking-wider px-4 py-2.5 rounded-xl transition cursor-pointer"
    >
        <i class="fa-solid fa-trash-can"></i>
        <span>Xóa tài khoản vĩnh viễn</span>
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                <i class="fa-solid fa-triangle-exclamation text-rose-600"></i>
                <span>Bạn có chắc chắn muốn xóa tài khoản?</span>
            </h2>

            <p class="mt-2 text-sm text-gray-600">
                Hành động này không thể hoàn tác. Vui lòng nhập mật khẩu hiện tại để xác nhận xóa vĩnh viễn tài khoản của bạn.
            </p>

            <div class="mt-5">
                <x-input-label for="password" value="Mật khẩu xác nhận" class="sr-only" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-full sm:w-3/4 rounded-xl"
                    placeholder="Nhập mật khẩu để xác nhận..."
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <x-secondary-button x-on:click="$dispatch('close')">
                    Hủy bỏ
                </x-secondary-button>

                <x-danger-button>
                    <i class="fa-solid fa-trash-can mr-1.5"></i>Xác nhận xóa
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
