@props([
    'variant' => 'dark',
    'mode' => 'dropdown',
])

@php
    $user = Auth::user();
    $loyalty = $user ? $user->getLoyaltyStats() : [
        'bookings' => 0,
        'points' => 0,
        'tier_key' => 'bronze',
        'tier_name' => 'Đồng',
        'priority_label' => 'Thành viên Đồng Priority',
        'next_tier_name' => 'Bạc Priority',
        'remaining_to_next' => 2,
        'banner_gradient' => 'linear-gradient(135deg, #be8a5e 0%, #a47147 55%, #845430 100%)',
        'medal_bg' => 'rgba(255, 247, 237, 0.24)',
        'badge_accent' => '#fde68a',
    ];
    $menuId = 'mam-menu-' . \Illuminate\Support\Str::random(6);
    $isSidebar = $mode === 'sidebar';
@endphp

@once
<style>
    .mam-wrapper {
        position: relative;
        display: inline-flex;
        align-items: center;
        font-family: 'Montserrat', sans-serif;
    }

    .mam-trigger {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 5px 12px 5px 6px;
        border-radius: 9999px;
        cursor: pointer;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        transition: all 0.2s ease;
        white-space: nowrap;
        max-width: 100%;
    }

    .mam-trigger--dark {
        background: rgba(15, 23, 42, 0.42);
        border: 1px solid rgba(255, 255, 255, 0.28);
        color: #ffffff;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.18);
    }

    .mam-trigger--dark:hover,
    .mam-trigger--dark[aria-expanded="true"] {
        background: rgba(15, 23, 42, 0.72);
        border-color: rgba(255, 255, 255, 0.52);
    }

    .mam-trigger--light {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #1e293b;
        box-shadow: 0 1px 4px rgba(15, 23, 42, 0.08);
    }

    .mam-trigger--light:hover,
    .mam-trigger--light[aria-expanded="true"] {
        background: #f8fafc;
        border-color: #94a3b8;
    }

    .mam-avatar {
        width: 28px;
        height: 28px;
        border-radius: 9999px;
        object-fit: cover;
        border: 1.5px solid #eab308;
        flex-shrink: 0;
        background: #0284c7;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 700;
    }

    .mam-name {
        max-width: 120px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        font-weight: 600;
    }

    .mam-divider {
        opacity: 0.45;
        font-weight: 400;
    }

    .mam-points-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-weight: 700;
        font-size: 12.5px;
    }

    .mam-coin-icon {
        width: 18px;
        height: 18px;
        border-radius: 9999px;
        background: linear-gradient(135deg, #facc15 0%, #eab308 100%);
        color: #713f12;
        font-size: 10px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.25);
        flex-shrink: 0;
    }

    .mam-chevron {
        font-size: 11px;
        opacity: 0.85;
        transition: transform 0.2s ease;
    }

    .mam-trigger[aria-expanded="true"] .mam-chevron {
        transform: rotate(180deg);
    }

    .mam-panel {
        background: #ffffff;
        border-radius: 14px;
        box-shadow: 0 18px 45px rgba(15, 23, 42, 0.22), 0 0 0 1px rgba(15, 23, 42, 0.06);
        overflow: hidden;
        color: #1e293b;
        text-align: left;
    }

    .mam-panel--dropdown {
        position: absolute;
        top: calc(100% + 10px);
        right: 0;
        width: 300px;
        max-width: calc(100vw - 24px);
        z-index: 9999;
        opacity: 0;
        visibility: hidden;
        transform: translateY(-6px) scale(0.98);
        transform-origin: top right;
        transition: opacity 0.18s ease, transform 0.18s ease, visibility 0.18s ease;
        max-height: calc(100vh - 96px);
        overflow-y: auto;
    }

    .mam-panel--dropdown.is-open {
        opacity: 1;
        visibility: visible;
        transform: translateY(0) scale(1);
    }

    .mam-panel--sidebar {
        width: 100%;
        box-shadow: 0 6px 24px rgba(15, 23, 42, 0.08), 0 0 0 1px rgba(226, 232, 240, 0.9);
    }

    .mam-tier-header {
        display: block;
        padding: 16px 18px 15px;
        color: #ffffff;
        text-decoration: none;
        transition: filter 0.2s ease;
    }

    .mam-tier-header:hover {
        filter: brightness(1.05);
    }

    .mam-tier-username {
        font-size: 17px;
        font-weight: 700;
        color: #ffffff;
        margin: 0 0 6px;
        line-height: 1.25;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .mam-tier-profile-row {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
    }

    .mam-tier-avatar {
        width: 46px;
        height: 46px;
        border-radius: 9999px;
        object-fit: cover;
        border: 2px solid rgba(255, 255, 255, 0.85);
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.28);
        background: rgba(15, 23, 42, 0.35);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        font-weight: 800;
        flex-shrink: 0;
    }

    .mam-tier-meta {
        min-width: 0;
        flex: 1;
    }

    .mam-tier-username {
        font-size: 16px;
        font-weight: 700;
        color: #ffffff;
        margin: 0 0 2px;
        line-height: 1.25;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
    }

    .mam-tier-phone {
        font-size: 12px;
        color: rgba(255, 255, 255, 0.9);
        display: flex;
        align-items: center;
        gap: 5px;
        margin-bottom: 4px;
        font-weight: 500;
    }

    .mam-tier-badge-row {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        color: rgba(255, 255, 255, 0.96);
        font-weight: 500;
    }

    .mam-tier-balance-box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 8px 11px;
        border-radius: 10px;
        background: rgba(15, 23, 42, 0.28);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .mam-tier-balance-label {
        font-size: 11.5px;
        color: rgba(255, 255, 255, 0.85);
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .mam-tier-balance-amount {
        font-size: 14px;
        font-weight: 800;
        color: #fde68a;
        letter-spacing: 0.2px;
    }

    .mam-tier-medal {
        width: 20px;
        height: 20px;
        border-radius: 9999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        flex-shrink: 0;
    }

    .mam-menu-list {
        padding: 8px 0;
        background: #ffffff;
    }

    .mam-menu-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 18px;
        color: #1e293b;
        text-decoration: none;
        font-size: 13.5px;
        font-weight: 500;
        transition: background-color 0.15s ease, color 0.15s ease;
        border: none;
        background: transparent;
        width: 100%;
        text-align: left;
        cursor: pointer;
        font-family: inherit;
    }

    .mam-menu-item:hover,
    .mam-menu-item.is-active {
        background: #f0f9ff;
        color: #0369a1;
    }

    .mam-menu-icon {
        width: 20px;
        text-align: center;
        font-size: 15px;
        color: #0284c7;
        flex-shrink: 0;
    }

    .mam-menu-item--danger .mam-menu-icon {
        color: #0284c7;
    }

    .mam-menu-item--danger:hover {
        background: #fef2f2;
        color: #b91c1c;
    }

    .mam-menu-item--danger:hover .mam-menu-icon {
        color: #b91c1c;
    }

    .mam-menu-label {
        flex: 1;
        min-width: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .mam-badge-new {
        background: #fef3c7;
        color: #b45309;
        font-size: 10.5px;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 6px;
        line-height: 1.2;
        flex-shrink: 0;
    }

    .mam-badge-count {
        background: #e0f2fe;
        color: #0369a1;
        font-size: 11px;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 9999px;
        line-height: 1.2;
        flex-shrink: 0;
    }

    .mam-separator {
        height: 1px;
        background: #f1f5f9;
        margin: 5px 0;
    }

    @media (max-width: 640px) {
        .mam-divider,
        .mam-points-pill {
            display: none;
        }
        .mam-name {
            max-width: 90px;
        }
    }

    html.ks3m-portal-dark .mam-trigger--light,
    html.dark .mam-trigger--light {
        background: #1e293b;
        border-color: #334155;
        color: #f8fafc;
    }

    html.ks3m-portal-dark .mam-trigger--light:hover,
    html.dark .mam-trigger--light:hover {
        background: #334155;
    }

    html.ks3m-portal-dark .mam-panel,
    html.ks3m-site-dark .mam-panel,
    body.room-dark-active .mam-panel,
    html.dark .mam-panel {
        background: #111f38;
        box-shadow: 0 18px 45px rgba(2, 6, 23, 0.55), 0 0 0 1px rgba(51, 65, 85, 0.75);
        color: #e2e8f0;
    }

    html.ks3m-portal-dark .mam-menu-list,
    html.ks3m-site-dark .mam-menu-list,
    body.room-dark-active .mam-menu-list,
    html.dark .mam-menu-list {
        background: #111f38;
    }

    html.ks3m-portal-dark .mam-menu-item,
    html.ks3m-site-dark .mam-menu-item,
    body.room-dark-active .mam-menu-item,
    html.dark .mam-menu-item {
        color: #e2e8f0;
    }

    html.ks3m-portal-dark .mam-menu-item:hover,
    html.ks3m-portal-dark .mam-menu-item.is-active,
    html.ks3m-site-dark .mam-menu-item:hover,
    html.ks3m-site-dark .mam-menu-item.is-active,
    body.room-dark-active .mam-menu-item:hover,
    body.room-dark-active .mam-menu-item.is-active,
    html.dark .mam-menu-item:hover,
    html.dark .mam-menu-item.is-active {
        background: #1a2f52;
        color: #7dd3fc;
    }

    html.ks3m-portal-dark .mam-menu-icon,
    html.ks3m-site-dark .mam-menu-icon,
    body.room-dark-active .mam-menu-icon,
    html.dark .mam-menu-icon {
        color: #38bdf8;
    }

    html.ks3m-portal-dark .mam-separator,
    html.ks3m-site-dark .mam-separator,
    body.room-dark-active .mam-separator,
    html.dark .mam-separator {
        background: #1e3357;
    }
</style>

<script>
    if (!window.__mamInit) {
        window.__mamInit = true;

        window.toggleMemberAccountMenu = function (menuId, event) {
            if (event) {
                event.stopPropagation();
            }
            const panel = document.getElementById(menuId);
            const trigger = document.querySelector('[aria-controls="' + menuId + '"]');
            if (!panel || !trigger) {
                return;
            }
            const willOpen = !panel.classList.contains('is-open');

            document.querySelectorAll('.mam-panel--dropdown.is-open').forEach(function (el) {
                el.classList.remove('is-open');
            });
            document.querySelectorAll('.mam-trigger[aria-expanded="true"]').forEach(function (btn) {
                btn.setAttribute('aria-expanded', 'false');
            });

            if (willOpen) {
                panel.classList.add('is-open');
                trigger.setAttribute('aria-expanded', 'true');
            }
        };

        document.addEventListener('click', function (event) {
            if (!event.target.closest('.mam-wrapper')) {
                document.querySelectorAll('.mam-panel--dropdown.is-open').forEach(function (el) {
                    el.classList.remove('is-open');
                });
                document.querySelectorAll('.mam-trigger[aria-expanded="true"]').forEach(function (btn) {
                    btn.setAttribute('aria-expanded', 'false');
                });
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                document.querySelectorAll('.mam-panel--dropdown.is-open').forEach(function (el) {
                    el.classList.remove('is-open');
                });
                document.querySelectorAll('.mam-trigger[aria-expanded="true"]').forEach(function (btn) {
                    btn.setAttribute('aria-expanded', 'false');
                });
            }
        });
    }
</script>
@endonce

@if($user)
    @if(! $isSidebar)
    <div class="mam-wrapper">
        <button
            type="button"
            class="mam-trigger {{ $variant === 'light' ? 'mam-trigger--light' : 'mam-trigger--dark' }}"
            aria-expanded="false"
            aria-controls="{{ $menuId }}"
            onclick="toggleMemberAccountMenu('{{ $menuId }}', event)"
        >
            @if($user->avatar_url)
                <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="mam-avatar">
            @else
                <span class="mam-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
            @endif
            <span class="mam-name" title="{{ $user->name }}">{{ $user->name }}</span>
            <span class="mam-divider">|</span>
            <span class="mam-points-pill" title="Điểm thưởng thành viên">
                <span class="mam-coin-icon">P</span>
                <span>{{ number_format($loyalty['points']) }} Điểm</span>
            </span>
            <i class="fa-solid fa-chevron-down mam-chevron"></i>
        </button>

        <div id="{{ $menuId }}" class="mam-panel mam-panel--dropdown" role="menu">
    @else
        <div class="mam-panel mam-panel--sidebar">
    @endif
            <a href="{{ route('profile.edit') }}#member-tier" class="mam-tier-header" style="background: {{ $loyalty['banner_gradient'] }};">
                <div class="mam-tier-profile-row">
                    @if($user->avatar_url)
                        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="mam-tier-avatar">
                    @else
                        <span class="mam-tier-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                    @endif

                    <div class="mam-tier-meta">
                        <div class="mam-tier-username">
                            <span style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $user->name }}</span>
                            <i class="fa-solid fa-chevron-right" style="font-size: 11px; opacity: 0.9; flex-shrink: 0;"></i>
                        </div>
                        <div class="mam-tier-phone">
                            <i class="fa-solid fa-phone" style="font-size: 10.5px;"></i>
                            <span>{{ $user->phone ?: 'Chưa cập nhật SĐT' }}</span>
                        </div>
                        <div class="mam-tier-badge-row">
                            <span class="mam-tier-medal" style="background: {{ $loyalty['medal_bg'] }}; color: {{ $loyalty['badge_accent'] }};">
                                <i class="fa-solid fa-medal"></i>
                            </span>
                            <span><strong>{{ $loyalty['priority_label'] }}</strong></span>
                        </div>
                    </div>
                </div>

                <div class="mam-tier-balance-box">
                    <span class="mam-tier-balance-label">
                        <i class="fa-solid fa-wallet" style="color: #fde68a;"></i>
                        <span>Số dư ví:</span>
                    </span>
                    <span class="mam-tier-balance-amount">{{ number_format((float) ($user->wallet_balance ?? 0), 0, ',', '.') }}đ</span>
                </div>
            </a>

            <div class="mam-menu-list">
                <a href="{{ route('profile.edit') }}#member-tier" class="mam-menu-item">
                    <span class="mam-menu-icon"><i class="fa-solid fa-coins"></i></span>
                    <span class="mam-menu-label">{{ number_format($loyalty['points']) }} Điểm thưởng</span>
                </a>

                <a href="{{ route('profile.edit') }}#profile-info" class="mam-menu-item {{ request()->routeIs('profile.edit') ? 'is-active' : '' }}">
                    <span class="mam-menu-icon"><i class="fa-regular fa-user"></i></span>
                    <span class="mam-menu-label">Chỉnh sửa hồ sơ</span>
                </a>

                @if($user->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="mam-menu-item {{ request()->routeIs('admin.*') ? 'is-active' : '' }}">
                        <span class="mam-menu-icon"><i class="fa-solid fa-gauge-high"></i></span>
                        <span class="mam-menu-label">Trang quản trị PMS</span>
                    </a>
                @endif

                <a href="{{ route('profile.edit') }}#payment-card-section" class="mam-menu-item">
                    <span class="mam-menu-icon"><i class="fa-regular fa-credit-card"></i></span>
                    <span class="mam-menu-label">Thẻ &amp; Ngân hàng của tôi</span>
                </a>

                <a href="{{ route('my.transactions') }}" class="mam-menu-item {{ request()->routeIs('my.transactions*') ? 'is-active' : '' }}">
                    <span class="mam-menu-icon"><i class="fa-solid fa-receipt"></i></span>
                    <span class="mam-menu-label">Lịch sử giao dịch</span>
                </a>

                <a href="{{ route('my.bookings') }}" class="mam-menu-item {{ request()->routeIs('my.bookings*') ? 'is-active' : '' }}">
                    <span class="mam-menu-icon"><i class="fa-regular fa-calendar-check"></i></span>
                    <span class="mam-menu-label">Đặt chỗ của tôi</span>
                    @if($loyalty['bookings'] > 0)
                        <span class="mam-badge-count">{{ $loyalty['bookings'] }}</span>
                    @endif
                </a>

                <a href="{{ route('my.refunds') }}" class="mam-menu-item {{ request()->routeIs('my.refunds*') ? 'is-active' : '' }}">
                    <span class="mam-menu-icon"><i class="fa-solid fa-money-bill-transfer"></i></span>
                    <span class="mam-menu-label">Hoàn tiền &amp; Hủy phòng</span>
                    <span class="mam-badge-new">Mới!</span>
                </a>

                <a href="{{ route('my.vouchers') }}" class="mam-menu-item {{ request()->routeIs('my.vouchers*') ? 'is-active' : '' }}">
                    <span class="mam-menu-icon"><i class="fa-solid fa-ticket"></i></span>
                    <span class="mam-menu-label">Ưu đãi &amp; Mã giảm giá</span>
                    <span class="mam-badge-new" style="background: #dbeafe; color: #1d4ed8;">3 Mã</span>
                </a>

                <a href="{{ route('profile.edit') }}#security-section" class="mam-menu-item">
                    <span class="mam-menu-icon"><i class="fa-solid fa-shield-halved"></i></span>
                    <span class="mam-menu-label">Bảo mật &amp; Mật khẩu</span>
                </a>

                <div class="mam-separator"></div>

                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" class="mam-menu-item mam-menu-item--danger">
                        <span class="mam-menu-icon"><i class="fa-solid fa-power-off"></i></span>
                        <span class="mam-menu-label">Đăng xuất</span>
                    </button>
                </form>
            </div>
        </div>
    @if(! $isSidebar)
    </div>
    @endif
@endif
