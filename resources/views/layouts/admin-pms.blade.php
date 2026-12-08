<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Montserrat', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    },
                    colors: {
                        navy: {
                            900: '#09172e',
                            800: '#0f2447',
                            700: '#163362',
                        },
                        champagne: {
                            400: '#e5c158',
                            500: '#d4af37',
                            600: '#b8921f',
                        },
                    },
                },
            },
        };
    </script>
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            overflow-x: hidden;
        }
        .pms-sidebar {
            width: 268px;
            transition: width 0.25s cubic-bezier(0.4, 0, 0.2, 1), transform 0.25s ease;
        }
        .pms-sidebar.is-collapsed {
            width: 78px;
        }
        .pms-sidebar.is-collapsed .sidebar-text,
        .pms-sidebar.is-collapsed .sidebar-group-title,
        .pms-sidebar.is-collapsed .sidebar-badge,
        .pms-sidebar.is-collapsed .brand-subtitle {
            display: none !important;
        }
        .pms-sidebar.is-collapsed .sidebar-item {
            justify-content: center;
            padding-left: 0;
            padding-right: 0;
        }
        .pms-sidebar.is-collapsed .brand-wrap {
            justify-content: center;
            padding-left: 0.75rem;
            padding-right: 0.75rem;
        }
        a.sidebar-item {
            transition: transform 0.34s cubic-bezier(0.34, 1.56, 0.64, 1),
                        background-color 0.2s ease,
                        color 0.2s ease,
                        box-shadow 0.24s ease;
            will-change: transform;
        }
        a.sidebar-item:hover {
            transform: translateX(6px) scale(1.015);
            box-shadow: 0 6px 16px -6px rgba(15, 23, 42, 0.55);
        }
        .pms-sidebar.is-collapsed a.sidebar-item:hover {
            transform: translateY(-2px) scale(1.08);
        }
        a.sidebar-item:active {
            transform: translateX(2px) scale(0.97);
            transition-duration: 0.1s;
        }
        a.sidebar-item svg,
        a.sidebar-item i {
            transition: transform 0.36s cubic-bezier(0.34, 1.56, 0.64, 1);
            transform-origin: center;
        }
        a.sidebar-item:hover svg,
        a.sidebar-item:hover i {
            animation: pmsSidebarIconBounce 0.52s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
        }
        @keyframes pmsSidebarIconBounce {
            0% { transform: translateY(0) scale(1) rotate(0deg); }
            35% { transform: translateY(-4px) scale(1.22) rotate(-6deg); }
            65% { transform: translateY(1px) scale(0.96) rotate(3deg); }
            100% { transform: translateY(-1px) scale(1.12) rotate(0deg); }
        }
        @media (prefers-reduced-motion: reduce) {
            a.sidebar-item,
            a.sidebar-item svg,
            a.sidebar-item i {
                transition: none !important;
                animation: none !important;
                transform: none !important;
            }
        }
        .pms-main-wrap {
            background: linear-gradient(180deg, #f8fafc 0%, #eef3fb 100%);
        }
        .dark .pms-main-wrap {
            background: linear-gradient(180deg, #0b1324 0%, #0f172a 100%);
        }
        .pms-card {
            background: #ffffff;
            border: 1px solid rgba(203, 213, 225, 0.75);
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
            transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease, border-color 0.2s ease;
        }
        .pms-card:hover {
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.07);
        }
        .dark .pms-card {
            background: #111c33;
            border-color: rgba(71, 85, 105, 0.55);
            box-shadow: 0 6px 24px rgba(0, 0, 0, 0.35);
        }

        /* Đảm bảo input/select luôn rõ chữ trên cả nền Sáng và Tối */
        html:not(.dark) .pms-main-wrap input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):not([type="submit"]),
        html:not(.dark) .pms-main-wrap select,
        html:not(.dark) .pms-main-wrap textarea {
            background-color: #ffffff;
            color: #0f172a;
            border-color: #cbd5e1;
        }
        html:not(.dark) .pms-main-wrap input::placeholder,
        html:not(.dark) .pms-main-wrap textarea::placeholder {
            color: #64748b;
        }

        /* Tự động chuyển đổi các khối .bg-white, bảng, form trong trang con khi bật Dark Mode */
        .dark .pms-main-wrap main .bg-white {
            background-color: #111c33 !important;
            color: #e2e8f0;
        }
        .dark .pms-main-wrap main .bg-gray-50,
        .dark .pms-main-wrap main .bg-slate-50 {
            background-color: #172542 !important;
        }
        .dark .pms-main-wrap main .bg-gray-100,
        .dark .pms-main-wrap main .bg-slate-100 {
            background-color: #1e293b !important;
            color: #e2e8f0 !important;
        }
        .dark .pms-main-wrap main .border-gray-100,
        .dark .pms-main-wrap main .border-gray-200,
        .dark .pms-main-wrap main .border-slate-100,
        .dark .pms-main-wrap main .border-slate-200,
        .dark .pms-main-wrap main .border-slate-300 {
            border-color: rgba(71, 85, 105, 0.55) !important;
        }
        .dark .pms-main-wrap main .divide-gray-100 > :not([hidden]) ~ :not([hidden]),
        .dark .pms-main-wrap main .divide-slate-100 > :not([hidden]) ~ :not([hidden]) {
            border-color: rgba(71, 85, 105, 0.45) !important;
        }
        .dark .pms-main-wrap main .text-gray-900,
        .dark .pms-main-wrap main .text-gray-800,
        .dark .pms-main-wrap main .text-slate-900,
        .dark .pms-main-wrap main .text-slate-800 {
            color: #f1f5f9 !important;
        }
        .dark .pms-main-wrap main .text-gray-700,
        .dark .pms-main-wrap main .text-gray-600,
        .dark .pms-main-wrap main .text-slate-700,
        .dark .pms-main-wrap main .text-slate-600 {
            color: #cbd5e1 !important;
        }
        .dark .pms-main-wrap main .text-gray-500,
        .dark .pms-main-wrap main .text-slate-500 {
            color: #94a3b8 !important;
        }
        .dark .pms-main-wrap main .text-blue-900:not(.bg-blue-900),
        .dark .pms-main-wrap main .text-indigo-700,
        .dark .pms-main-wrap main .text-blue-800:not(.bg-blue-800) {
            color: #7dd3fc !important;
        }
        .dark .pms-main-wrap main .bg-blue-50 { background-color: rgba(30, 58, 138, 0.28) !important; color: #bfdbfe !important; }
        .dark .pms-main-wrap main .bg-indigo-50 { background-color: rgba(49, 46, 129, 0.28) !important; color: #c7d2fe !important; }
        .dark .pms-main-wrap main .bg-emerald-50 { background-color: rgba(6, 78, 59, 0.28) !important; color: #a7f3d0 !important; }
        .dark .pms-main-wrap main .bg-amber-50 { background-color: rgba(120, 53, 15, 0.28) !important; color: #fde68a !important; }
        .dark .pms-main-wrap main .bg-rose-50 { background-color: rgba(136, 19, 55, 0.28) !important; color: #fecdd3 !important; }
        .dark .pms-main-wrap main .bg-purple-50 { background-color: rgba(88, 28, 135, 0.28) !important; color: #e9d5ff !important; }
        .dark .pms-main-wrap main .text-emerald-800,
        .dark .pms-main-wrap main .text-emerald-700 { color: #6ee7b7 !important; }
        .dark .pms-main-wrap main .text-amber-800,
        .dark .pms-main-wrap main .text-amber-700,
        .dark .pms-main-wrap main .text-amber-950 { color: #fcd34d !important; }
        .dark .pms-main-wrap main .text-rose-800,
        .dark .pms-main-wrap main .text-rose-700 { color: #fda4af !important; }
        .dark .pms-main-wrap main .text-indigo-950 { color: #c7d2fe !important; }
        .dark .pms-main-wrap main button.bg-gray-800 { background-color: #2563eb !important; color: #ffffff !important; }
        .dark .pms-main-wrap main .hover\:bg-gray-50:hover,
        .dark .pms-main-wrap main .hover\:bg-slate-50:hover {
            background-color: rgba(30, 41, 59, 0.72) !important;
        }
        .dark .pms-main-wrap main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):not([type="submit"]),
        .dark .pms-main-wrap main select,
        .dark .pms-main-wrap main textarea {
            background-color: #1e293b !important;
            color: #f8fafc !important;
            border-color: #334155 !important;
        }
        .dark .pms-main-wrap main input::placeholder,
        .dark .pms-main-wrap main textarea::placeholder {
            color: #94a3b8 !important;
        }
        .dark .pms-main-wrap main select option {
            background-color: #0f172a;
            color: #f8fafc;
        }
        .dark .pms-main-wrap main .bg-emerald-100,
        .dark .pms-main-wrap main .bg-emerald-100.text-emerald-800,
        .dark .pms-main-wrap main .bg-emerald-100 .text-emerald-800 { color: #065f46 !important; }
        .dark .pms-main-wrap main .bg-amber-100,
        .dark .pms-main-wrap main .bg-amber-100.text-amber-800,
        .dark .pms-main-wrap main .bg-amber-100 .text-amber-800 { color: #92400e !important; }
        .dark .pms-main-wrap main .bg-blue-100,
        .dark .pms-main-wrap main .bg-blue-100.text-blue-800,
        .dark .pms-main-wrap main .bg-blue-100 .text-blue-800 { color: #1e40af !important; }
        .dark .pms-main-wrap main .bg-rose-100,
        .dark .pms-main-wrap main .bg-rose-100.text-rose-800,
        .dark .pms-main-wrap main .bg-rose-100 .text-rose-800 { color: #9f1239 !important; }
        .pms-skeleton {
            background: linear-gradient(90deg, #e2e8f0 25%, #f1f5f9 50%, #e2e8f0 75%);
            background-size: 200% 100%;
            animation: pmsShimmer 1.3s infinite;
        }
        .dark .pms-skeleton {
            background: linear-gradient(90deg, #1e293b 25%, #334155 50%, #1e293b 75%);
            background-size: 200% 100%;
        }
        @keyframes pmsShimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
        @media print {
            .pms-sidebar, .pms-topbar, .no-print {
                display: none !important;
            }
            .pms-main-wrap {
                margin-left: 0 !important;
                width: 100% !important;
            }
            body {
                background: #ffffff !important;
                color: #0f172a !important;
            }
            .pms-card {
                box-shadow: none !important;
                border: 1px solid #cbd5e1 !important;
                break-inside: avoid;
            }
        }
    </style>
    <script>
        if (localStorage.getItem('ks3m_pms_dark') === '1') {
            document.documentElement.classList.add('dark');
        }
    </script>
</head>
<body class="bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-100 antialiased min-h-screen">
    <div id="pms-mobile-backdrop" class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm z-40 hidden lg:hidden" onclick="toggleMobileSidebar(false)"></div>

    <div class="flex min-h-screen w-full">
        <!-- SIDEBAR BÊN TRÁI (NAVY & CHAMPAGNE) -->
        <aside id="pms-sidebar" class="pms-sidebar fixed lg:sticky top-0 left-0 z-50 h-screen bg-gradient-to-b from-[#09172e] via-[#0c1f3d] to-[#081326] text-slate-200 border-r border-slate-800/80 flex flex-col shrink-0 -translate-x-full lg:translate-x-0">
            <!-- Thương hiệu -->
            <div class="brand-wrap flex items-center justify-between px-4 py-4 border-b border-white/10">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-white/10 border border-amber-400/40 flex items-center justify-center overflow-hidden shrink-0 shadow-sm">
                        <img src="{{ asset('images/logo-ks3m-cropped.png') }}" alt="Khách Sạn 3 Miền" class="w-8 h-8 object-contain" onerror="this.style.display='none';">
                    </div>
                    <div class="sidebar-text min-w-0">
                        <div class="font-serif font-bold text-sm text-white tracking-wide truncate">Khách Sạn 3 Miền</div>
                        <div class="brand-subtitle text-[10.5px] text-amber-300 font-semibold flex items-center gap-1.5">
                            <span>Quản lý khách sạn</span>
                            <span class="bg-amber-400/20 border border-amber-400/30 px-1.5 py-0.2 rounded text-[9px]">PMS v2.0</span>
                        </div>
                    </div>
                </a>
                <button type="button" onclick="toggleMobileSidebar(false)" class="lg:hidden text-slate-400 hover:text-white p-1">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Danh mục điều hướng -->
            <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-5 text-xs">
                <!-- Nhóm 1: Tổng quan -->
                <div>
                    <div class="sidebar-group-title px-3 mb-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">Tổng quan</div>
                    <div class="space-y-1">
                        <a href="{{ route('admin.dashboard') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-blue-600/90 to-blue-700/80 text-white shadow-md ring-1 ring-amber-400/30' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}" title="Dashboard">
                            <i data-lucide="layout-dashboard" class="w-4 h-4 text-amber-300 shrink-0"></i>
                            <span class="sidebar-text truncate">Dashboard</span>
                        </a>
                    </div>
                </div>

                <!-- Nhóm 2: Quản lý đặt phòng -->
                <div>
                    <div class="sidebar-group-title px-3 mb-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">Quản lý đặt phòng</div>
                    <div class="space-y-1">
                        <a href="{{ route('admin.reservations.index') }}" class="sidebar-item flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition {{ request()->routeIs('admin.reservations.*') ? 'bg-blue-600/80 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}" title="Danh sách đặt phòng">
                            <i data-lucide="calendar-check-2" class="w-4 h-4 text-emerald-300 shrink-0"></i>
                            <span class="sidebar-text truncate">Danh sách đặt phòng</span>
                        </a>
                        <a href="{{ route('home') }}#rooms-section" target="_blank" class="sidebar-item flex items-center gap-3 px-3 py-2 rounded-xl font-medium text-slate-300 hover:bg-white/10 hover:text-white transition" title="Tạo đặt phòng mới trên trang chủ">
                            <i data-lucide="calendar-plus" class="w-4 h-4 text-amber-300 shrink-0"></i>
                            <span class="sidebar-text truncate">Tạo đặt phòng mới</span>
                        </a>
                        <a href="{{ route('admin.checkin-out.index') }}" class="sidebar-item flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition {{ request()->routeIs('admin.checkin-out.*') ? 'bg-blue-600/80 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}" title="Check-in / Check-out hôm nay">
                            <i data-lucide="arrow-left-right" class="w-4 h-4 text-sky-300 shrink-0"></i>
                            <span class="sidebar-text truncate">Check-in &amp; Check-out</span>
                        </a>
                        <a href="{{ route('admin.staying-guests.index') }}" class="sidebar-item flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition {{ request()->routeIs('admin.staying-guests.*') ? 'bg-blue-600/80 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}" title="Khách đang lưu trú">
                            <i data-lucide="user-check" class="w-4 h-4 text-teal-300 shrink-0"></i>
                            <span class="sidebar-text truncate">Quản lý khách lưu trú</span>
                        </a>
                        <div class="sidebar-item flex items-center justify-between gap-2 px-3 py-2 rounded-xl text-slate-500 cursor-not-allowed select-none" title="Module lịch Gantt đang phát triển">
                            <span class="flex items-center gap-3 min-w-0">
                                <i data-lucide="calendar-range" class="w-4 h-4 shrink-0"></i>
                                <span class="sidebar-text truncate">Lịch đặt phòng</span>
                            </span>
                            <span class="sidebar-badge text-[9px] px-1.5 py-0.5 rounded bg-slate-800 text-slate-400">Sắp có</span>
                        </div>
                    </div>
                </div>

                <!-- Nhóm 3: Quản lý phòng -->
                <div>
                    <div class="sidebar-group-title px-3 mb-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">Quản lý phòng</div>
                    <div class="space-y-1">
                        <a href="{{ route('admin.room-types.index') }}" class="sidebar-item flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition {{ request()->routeIs('admin.room-types.*') ? 'bg-blue-600/80 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}" title="Hạng phòng & Sơ đồ hợp nhất">
                            <i data-lucide="building-2" class="w-4 h-4 text-blue-300 shrink-0"></i>
                            <span class="sidebar-text truncate">Loại phòng &amp; Giá</span>
                        </a>
                        <a href="{{ route('admin.rooms.index') }}" class="sidebar-item flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition {{ request()->routeIs('admin.rooms.*') ? 'bg-blue-600/80 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}" title="Danh sách phòng vật lý & Tầng">
                            <i data-lucide="door-open" class="w-4 h-4 text-emerald-300 shrink-0"></i>
                            <span class="sidebar-text truncate">Danh sách phòng &amp; Tầng</span>
                        </a>
                        <a href="{{ route('admin.room-status.index') }}" class="sidebar-item flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition {{ request()->routeIs('admin.room-status.*') ? 'bg-blue-600/80 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}" title="Sơ đồ tình trạng phòng">
                            <i data-lucide="grid-2x2" class="w-4 h-4 text-amber-300 shrink-0"></i>
                            <span class="sidebar-text truncate">Sơ đồ tình trạng phòng</span>
                        </a>
                    </div>
                </div>

                <!-- Nhóm 4: Khách hàng, Dịch vụ & Tài chính -->
                <div>
                    <div class="sidebar-group-title px-3 mb-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">Khách hàng &amp; Dịch vụ</div>
                    <div class="space-y-1">
                        <a href="{{ route('admin.users.index') }}" class="sidebar-item flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition {{ request()->routeIs('admin.users.*') ? 'bg-blue-600/80 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}" title="Tài khoản, khách hàng & phân quyền">
                            <i data-lucide="users" class="w-4 h-4 text-indigo-300 shrink-0"></i>
                            <span class="sidebar-text truncate">Khách hàng &amp; Phân quyền</span>
                        </a>
                        <a href="{{ route('admin.reviews.index') }}" class="sidebar-item flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition {{ request()->routeIs('admin.reviews.*') ? 'bg-blue-600/80 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}" title="Đánh giá & Bình luận">
                            <i data-lucide="star" class="w-4 h-4 text-amber-300 shrink-0"></i>
                            <span class="sidebar-text truncate">Đánh giá &amp; Bình luận</span>
                        </a>
                        <a href="{{ route('admin.services-invoices.index') }}" class="sidebar-item flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition {{ request()->routeIs('admin.services-invoices.*') ? 'bg-blue-600/80 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}" title="Dịch vụ & Hóa đơn trong CSDL">
                            <i data-lucide="concierge-bell" class="w-4 h-4 text-pink-300 shrink-0"></i>
                            <span class="sidebar-text truncate">Dịch vụ &amp; Hóa đơn</span>
                        </a>
                        @php
                            $pendingRefundBadge = 0;
                            try {
                                if (\Illuminate\Support\Facades\Schema::hasTable('refund_requests')) {
                                    $pendingRefundBadge = \App\Models\RefundRequest::where('status', \App\Models\RefundRequest::STATUS_PENDING)->count();
                                }
                            } catch (\Throwable $e) {
                                $pendingRefundBadge = 0;
                            }
                        @endphp
                        <a href="{{ route('admin.refunds.index') }}" class="sidebar-item flex items-center justify-between gap-2 px-3 py-2 rounded-xl font-medium transition {{ request()->routeIs('admin.refunds.*') ? 'bg-blue-600/80 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}" title="Quản lý Hoàn tiền & Giao dịch">
                            <span class="flex items-center gap-3 min-w-0">
                                <i data-lucide="rotate-ccw" class="w-4 h-4 text-rose-300 shrink-0"></i>
                                <span class="sidebar-text truncate">Hoàn tiền &amp; Giao dịch</span>
                            </span>
                            @if($pendingRefundBadge > 0)
                                <span class="sidebar-badge text-[10px] font-bold px-1.5 py-0.5 rounded-full bg-amber-400 text-slate-900">{{ $pendingRefundBadge }}</span>
                            @endif
                        </a>
                        <div class="sidebar-item flex items-center justify-between gap-2 px-3 py-2 rounded-xl text-slate-500 cursor-not-allowed select-none" title="Module chi phí chưa kích hoạt bảng dữ liệu">
                            <span class="flex items-center gap-3 min-w-0">
                                <i data-lucide="receipt" class="w-4 h-4 shrink-0"></i>
                                <span class="sidebar-text truncate">Chi phí vận hành</span>
                            </span>
                            <span class="sidebar-badge text-[9px] px-1.5 py-0.5 rounded bg-slate-800 text-slate-400">Sắp có</span>
                        </div>
                    </div>
                </div>

                <!-- Nhóm 5: Báo cáo & Hệ thống -->
                <div>
                    <div class="sidebar-group-title px-3 mb-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">Báo cáo &amp; Hệ thống</div>
                    <div class="space-y-1">
                        <a href="{{ route('admin.database.index') }}" class="sidebar-item flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition {{ request()->routeIs('admin.database.*') ? 'bg-blue-600/80 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}" title="Tổng quan Cơ sở dữ liệu">
                            <i data-lucide="database" class="w-4 h-4 text-emerald-300 shrink-0"></i>
                            <span class="sidebar-text truncate">Cơ sở dữ liệu (DB)</span>
                        </a>
                        <a href="{{ route('admin.media.index') }}" class="sidebar-item flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition {{ request()->routeIs('admin.media.*') ? 'bg-blue-600/80 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}" title="Kho ảnh Media">
                            <i data-lucide="images" class="w-4 h-4 text-sky-300 shrink-0"></i>
                            <span class="sidebar-text truncate">Thư viện ảnh Media</span>
                        </a>
                        <a href="{{ route('admin.dashboard.export', request()->only(['period', 'start_date', 'end_date', 'booking_status', 'search'])) }}" class="sidebar-item flex items-center gap-3 px-3 py-2 rounded-xl font-medium text-slate-300 hover:bg-white/10 hover:text-white transition" title="Xuất báo cáo Excel/CSV">
                            <i data-lucide="file-down" class="w-4 h-4 text-amber-300 shrink-0"></i>
                            <span class="sidebar-text truncate">Xuất báo cáo CSV</span>
                        </a>
                        <a href="{{ route('admin.activities.index') }}" class="sidebar-item flex items-center gap-3 px-3 py-2 rounded-xl font-medium transition {{ request()->routeIs('admin.activities.*') ? 'bg-blue-600/80 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}" title="Nhật ký hoạt động">
                            <i data-lucide="history" class="w-4 h-4 text-purple-300 shrink-0"></i>
                            <span class="sidebar-text truncate">Nhật ký hoạt động</span>
                        </a>
                    </div>
                </div>
            </nav>

            <!-- Chân Sidebar -->
            <div class="p-3 border-t border-white/10 text-[11px] text-slate-400">
                <a href="{{ route('home') }}" class="sidebar-item flex items-center gap-2.5 px-3 py-2 rounded-xl bg-amber-400/15 hover:bg-amber-400/25 border border-amber-400/30 text-amber-200 font-semibold transition" title="Quay về trang chủ website">
                    <i data-lucide="home" class="w-4 h-4 text-amber-300 shrink-0"></i>
                    <span class="sidebar-text truncate">Quay về Trang chủ</span>
                </a>
            </div>
        </aside>

        <!-- KHỐI NỘI DUNG PHẢI -->
        <div class="pms-main-wrap flex-1 min-w-0 flex flex-col">
            <!-- TOPBAR -->
            <header class="pms-topbar sticky top-0 z-30 bg-white/95 dark:bg-slate-900/95 backdrop-blur-md border-b border-slate-200/80 dark:border-slate-800 px-4 sm:px-6 py-3">
                <div class="flex items-center justify-between gap-3 flex-wrap">
                    <!-- Trái: Nút thu gọn + Breadcrumb -->
                    <div class="flex items-center gap-3 min-w-0">
                        <button type="button" onclick="toggleMobileSidebar(true)" class="lg:hidden p-2 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800">
                            <i data-lucide="menu" class="w-5 h-5"></i>
                        </button>
                        <button type="button" onclick="toggleDesktopSidebar()" class="hidden lg:inline-flex p-2 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition" title="Thu gọn / Mở rộng thanh điều hướng">
                            <i data-lucide="panel-left" class="w-4 h-4"></i>
                        </button>

                        <div class="min-w-0">
                            <nav class="flex items-center gap-1.5 text-[11px] font-semibold text-slate-400">
                                <a href="{{ route('home') }}" class="hover:text-blue-700 dark:hover:text-sky-400">Khách Sạn 3 Miền</a>
                                <i data-lucide="chevron-right" class="w-3 h-3"></i>
                                <span>Quản trị PMS</span>
                                <i data-lucide="chevron-right" class="w-3 h-3"></i>
                                <span class="text-blue-800 dark:text-amber-300 truncate">{{ $breadcrumb }}</span>
                            </nav>
                            <div class="text-sm font-extrabold text-slate-900 dark:text-white truncate">
                                {{ $breadcrumb }}
                            </div>
                        </div>
                    </div>

                    <!-- Phải: Về trang chủ + Tìm nhanh + Chuông cảnh báo + Dark Mode + Tài khoản -->
                    <div class="flex items-center gap-2.5 sm:gap-3 ml-auto">
                        <a href="{{ route('home') }}"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-navy-900 hover:bg-navy-800 dark:bg-amber-400 dark:hover:bg-amber-300 text-white dark:text-slate-900 text-xs font-bold shadow-sm transition shrink-0"
                           title="Quay về trang chủ website">
                            <i data-lucide="home" class="w-3.5 h-3.5 text-amber-300 dark:text-slate-900"></i>
                            <span class="hidden sm:inline">Về Trang chủ</span>
                        </a>

                        <!-- Ô tìm kiếm nhanh -->
                        <form method="GET" action="{{ route('admin.dashboard') }}" class="hidden md:flex items-center relative">
                            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 pointer-events-none"></i>
                            <input type="text"
                                   name="search"
                                   value="{{ $searchQuery }}"
                                   placeholder="Tìm mã đơn, tên khách, SĐT, phòng..."
                                   class="pl-9 pr-3 py-1.5 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-600 w-56 lg:w-64">
                        </form>

                        <!-- Nút thông báo -->
                        <div class="relative" x-data="{ openAlert: false }">
                            @php $alertCount = is_countable($alerts) ? count($alerts) : 0; @endphp
                            <button type="button" @click="openAlert = !openAlert" class="relative p-2 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition" title="Cảnh báo vận hành">
                                <i data-lucide="bell" class="w-4 h-4"></i>
                                @if($alertCount > 0)
                                    <span class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-rose-600 text-white text-[10px] font-bold flex items-center justify-center">{{ $alertCount }}</span>
                                @endif
                            </button>

                            <div x-show="openAlert" @click.away="openAlert = false" x-transition style="display: none;" class="absolute right-0 mt-2 w-80 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-xl z-50 overflow-hidden">
                                <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                                    <span class="text-xs font-bold text-slate-900 dark:text-white">Thông báo &amp; Cảnh báo PMS</span>
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-blue-50 dark:bg-blue-900/40 text-blue-700 dark:text-sky-300">{{ $alertCount }} mục</span>
                                </div>
                                <div class="max-h-72 overflow-y-auto divide-y divide-slate-100 dark:divide-slate-800">
                                    @forelse($alerts as $al)
                                        <a href="{{ $al['url'] }}" @click="openAlert = false" class="block px-4 py-3 hover:bg-slate-50 dark:hover:bg-slate-800/70 transition">
                                            <div class="text-xs font-bold text-slate-900 dark:text-white">{{ $al['title'] }}</div>
                                            <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">{{ $al['desc'] }}</div>
                                        </a>
                                    @empty
                                        <div class="px-4 py-6 text-center text-xs text-slate-400">
                                            Hiện không có cảnh báo vận hành nào.
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        <!-- Dark Mode Toggle -->
                        <button type="button" onclick="togglePmsDarkMode()" class="p-2 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-amber-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition" title="Bật / Tắt chế độ tối (Dark Mode)">
                            <i id="pms-dark-icon" data-lucide="moon" class="w-4 h-4"></i>
                        </button>

                        <!-- Dropdown tài khoản -->
                        <div class="relative" x-data="{ openUser: false }">
                            <button type="button" @click="openUser = !openUser" class="flex items-center gap-2.5 pl-1.5 pr-2.5 py-1 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 transition">
                                @if(Auth::user()->avatar_url)
                                    <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->name }}" class="w-7 h-7 rounded-full object-cover border border-amber-400">
                                @else
                                    <span class="w-7 h-7 rounded-full bg-navy-900 text-amber-300 text-xs font-extrabold flex items-center justify-center">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </span>
                                @endif
                                <div class="hidden sm:block text-left leading-tight">
                                    <div class="text-xs font-bold text-slate-900 dark:text-white max-w-[120px] truncate">{{ Auth::user()->name }}</div>
                                    <div class="text-[10px] font-semibold text-amber-600 dark:text-amber-400">
                                        {{ Auth::user()->isAdmin() ? 'Quản trị viên' : 'Nhân viên' }}
                                    </div>
                                </div>
                                <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400"></i>
                            </button>

                            <div x-show="openUser" @click.away="openUser = false" x-transition style="display: none;" class="absolute right-0 mt-2 w-56 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-xl z-50 py-1.5 text-xs">
                                <div class="px-4 py-2 border-b border-slate-100 dark:border-slate-800">
                                    <div class="font-bold text-slate-900 dark:text-white truncate">{{ Auth::user()->name }}</div>
                                    <div class="text-[11px] text-slate-500 truncate">{{ Auth::user()->email }}</div>
                                </div>
                                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-2 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800">
                                    <i data-lucide="user-cog" class="w-3.5 h-3.5 text-blue-600"></i>
                                    <span>Hồ sơ cá nhân</span>
                                </a>
                                <a href="{{ route('admin.database.index') }}" class="flex items-center gap-2 px-4 py-2 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800">
                                    <i data-lucide="database" class="w-3.5 h-3.5 text-emerald-600"></i>
                                    <span>Tổng quan Database</span>
                                </a>
                                <a href="{{ route('home') }}" class="flex items-center gap-2 px-4 py-2 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800">
                                    <i data-lucide="globe" class="w-3.5 h-3.5 text-amber-600"></i>
                                    <span>Trang chủ đặt phòng</span>
                                </a>
                                <div class="border-t border-slate-100 dark:border-slate-800 my-1"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40 font-semibold text-left">
                                        <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                                        <span>Đăng xuất</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- NỘI DUNG CHÍNH -->
            <main class="flex-1 p-4 sm:p-6 lg:p-7 space-y-6 max-w-[1600px] w-full mx-auto">
                @if(session('success'))
                    <div class="p-4 bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-200 rounded-2xl text-xs sm:text-sm font-semibold flex items-center gap-2.5 shadow-sm">
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="p-4 bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-200 rounded-2xl text-xs sm:text-sm font-semibold flex items-center gap-2.5 shadow-sm">
                        <i data-lucide="alert-triangle" class="w-4 h-4 text-rose-600 shrink-0"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>

    <script>
        function refreshLucideIcons() {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        }

        function toggleDesktopSidebar() {
            const sidebar = document.getElementById('pms-sidebar');
            if (!sidebar) return;
            const collapsed = sidebar.classList.toggle('is-collapsed');
            localStorage.setItem('ks3m_pms_sidebar_collapsed', collapsed ? '1' : '0');
        }

        function toggleMobileSidebar(open) {
            const sidebar = document.getElementById('pms-sidebar');
            const backdrop = document.getElementById('pms-mobile-backdrop');
            if (!sidebar || !backdrop) return;
            if (open) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }
        }

        function syncDarkModeIcon() {
            const iconEl = document.getElementById('pms-dark-icon');
            if (!iconEl) return;
            const isDark = document.documentElement.classList.contains('dark');
            iconEl.setAttribute('data-lucide', isDark ? 'sun' : 'moon');
            refreshLucideIcons();
        }

        function togglePmsDarkMode() {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('ks3m_pms_dark', isDark ? '1' : '0');
            syncDarkModeIcon();
            window.dispatchEvent(new CustomEvent('pms-theme-changed', { detail: { dark: isDark } }));
        }

        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('pms-sidebar');
            if (sidebar && localStorage.getItem('ks3m_pms_sidebar_collapsed') === '1') {
                sidebar.classList.add('is-collapsed');
            }
            syncDarkModeIcon();
            refreshLucideIcons();
        });
    </script>
</body>
</html>
