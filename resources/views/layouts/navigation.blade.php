<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 gap-3">
            <div class="flex items-center min-w-0">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo style="height: 36px; width: auto;" class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                <!-- Navigation Links -->
                @php
                    $dashboardUrl = (Auth::user() && Auth::user()->isAdmin()) ? route('admin.dashboard') : route('dashboard');
                @endphp
                <div class="hidden sm:-my-px sm:ms-6 sm:flex items-center space-x-3 lg:space-x-4 xl:space-x-5 overflow-x-auto">
                    <x-nav-link :href="route('home')">
                        <i class="fa-solid fa-house text-slate-500 mr-1.5"></i>{{ __('Trang chủ') }}
                    </x-nav-link>

                    <x-nav-link :href="$dashboardUrl" :active="request()->routeIs('dashboard') || request()->routeIs('admin.dashboard')">
                        <i class="fa-solid fa-gauge-high text-blue-700 mr-1.5"></i>{{ __('Dashboard') }}
                    </x-nav-link>

                    <x-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.*')">
                        <i class="fa-solid fa-user-gear text-indigo-600 mr-1.5"></i>{{ __('Hồ sơ của tôi') }}
                    </x-nav-link>

                    <!-- Link Lịch sử đặt phòng cho khách -->
                    <x-nav-link :href="route('my.bookings')" :active="request()->routeIs('my.bookings*')">
                        <i class="fa-solid fa-suitcase-rolling text-amber-600 mr-1.5"></i>{{ __('Đặt chỗ của tôi') }}
                    </x-nav-link>

                    <!-- Hiện link Admin Panel nếu người dùng là Admin -->
                    @if(Auth::user() && Auth::user()->isAdmin())
                        <x-nav-link :href="route('admin.room-types.index')" :active="request()->routeIs('admin.room-types.*') || request()->routeIs('admin.rooms.*')">
                            {{ __('Phòng & Hạng phòng') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.reservations.index')" :active="request()->routeIs('admin.reservations.*')">
                            {{ __('Đơn đặt phòng') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.reviews.index')" :active="request()->routeIs('admin.reviews.*')">
                            {{ __('Bình luận') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                            {{ __('Tài khoản') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.database.index')" :active="request()->routeIs('admin.database.*')">
                            {{ __('Database') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-4 shrink-0 gap-2.5">
                <x-member-account-menu variant="light" />
                <button type="button" data-portal-theme-btn onclick="togglePortalTheme()" class="portal-theme-btn" title="Chuyển chế độ Nền Tối / Sáng" aria-label="Chuyển chế độ Nền Tối / Sáng">
                    <span data-portal-theme-icon>🌙</span>
                </button>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg style="width: 24px; height: 24px;" class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('home')">
                <i class="fa-solid fa-house text-slate-500 mr-1.5"></i>{{ __('Trang chủ') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="$dashboardUrl" :active="request()->routeIs('dashboard') || request()->routeIs('admin.dashboard')">
                <i class="fa-solid fa-gauge-high text-blue-700 mr-1.5"></i>{{ __('Dashboard') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.*')">
                <i class="fa-solid fa-user-gear text-indigo-600 mr-1.5"></i>{{ __('Hồ sơ của tôi') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('my.bookings')" :active="request()->routeIs('my.bookings*')">
                <i class="fa-solid fa-suitcase-rolling text-amber-600 mr-1.5"></i>{{ __('Đặt chỗ của tôi') }}
            </x-responsive-nav-link>

            <!-- Hiện link Admin Panel trên điện thoại nếu là Admin -->
            @if(Auth::user() && Auth::user()->isAdmin())
                <x-responsive-nav-link :href="route('admin.room-types.index')" :active="request()->routeIs('admin.room-types.*') || request()->routeIs('admin.rooms.*')">
                    {{ __('Phòng & Hạng phòng') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.reservations.index')" :active="request()->routeIs('admin.reservations.*')">
                    {{ __('Đơn đặt phòng') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.reviews.index')" :active="request()->routeIs('admin.reviews.*')">
                    {{ __('Bình luận') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                    {{ __('Tài khoản') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.database.index')" :active="request()->routeIs('admin.database.*')">
                    {{ __('Database') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4 flex items-center gap-3">
                @if(Auth::user()->avatar_url)
                    <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->name }}" class="w-10 h-10 rounded-full object-cover border border-slate-200 shadow-sm">
                @else
                    <div class="w-10 h-10 rounded-full bg-blue-600 text-white font-bold flex items-center justify-center">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                @endif
                <div>
                    <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Hồ sơ của tôi') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Đăng xuất') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
