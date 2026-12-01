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
            <div class="hidden sm:flex sm:items-center sm:ms-4 shrink-0">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-1.5 border border-slate-200 text-sm leading-4 font-medium rounded-full text-gray-700 bg-white hover:bg-slate-50 focus:outline-none transition ease-in-out duration-150 shadow-sm whitespace-nowrap">
                            @if(Auth::user()->avatar_url)
                                <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->name }}" class="w-7 h-7 rounded-full object-cover me-2 border border-slate-200 shrink-0">
                            @else
                                <div class="w-7 h-7 rounded-full bg-blue-600 text-white text-xs font-bold flex items-center justify-center me-2 shrink-0">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                            @endif
                            <div class="whitespace-nowrap">{{ Auth::user()->name }}</div>

                            <div class="ms-1.5">
                                <svg style="width: 16px; height: 16px; display: inline-block;" class="fill-current h-4 w-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Hồ sơ của tôi') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Đăng xuất') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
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
