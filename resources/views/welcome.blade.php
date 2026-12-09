<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Khách sạn 3 miền - Đặt phòng Khách sạn & Nghỉ dưỡng Cao cấp</title>
    <script>
        try {
            if (localStorage.getItem('ql_dpks_cards_theme') === 'dark') {
                document.documentElement.classList.add('ks3m-site-dark');
            }
        } catch (e) {}
    </script>
    <!-- Google Fonts: Playfair Display & Montserrat -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Playfair+Display:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    
    <!-- Flatpickr (Lịch chọn ngày dd/mm/yyyy chuẩn Tiếng Việt) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/airbnb.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/vn.js"></script>

    <!-- Vite CSS/JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        /* NỀN TRANG CHỦ: HÌNH ẢNH MÀU LAI GIỮA XANH DƯƠNG ĐẬM VÀ TRẮNG */
        body {
            background-color: #0b1a30;
            background-image: 
                radial-gradient(at 15% 15%, rgba(30, 58, 138, 0.45) 0px, transparent 55%),
                radial-gradient(at 85% 85%, rgba(255, 255, 255, 0.65) 0px, transparent 60%),
                linear-gradient(180deg, 
                    rgba(11, 26, 48, 0.5) 0%, 
                    rgba(15, 30, 66, 0.25) 25%, 
                    rgba(235, 243, 255, 0.55) 60%, 
                    rgba(248, 250, 252, 0.85) 100%
                ),
                url('/images/home-navy-white-bg.jpg');
            background-attachment: fixed;
            background-size: cover;
            background-position: center top;
            background-repeat: no-repeat;
            color: #1e293b;
            min-height: 100vh;
        }

        /* -------------------------------------------------------------
           HERO SECTION: HÌNH ẢNH KHÁCH SẠN NGHỈ DƯỠNG 5 SAO CAO CẤP
           DIOR / CHANEL EDITORIAL KEN BURNS SLIDESHOW (10s MỖI ẢNH)
        ------------------------------------------------------------- */
        .hero {
            position: relative;
            height: 90vh;
            min-height: 640px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #0b1a30;
            overflow: hidden;
            text-align: center;
        }

        .hero-slideshow {
            position: absolute;
            inset: 0;
            z-index: 1;
            overflow: hidden;
            pointer-events: none;
        }

        .hero-slide {
            position: absolute;
            inset: -2%;
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
            opacity: 0;
            transform: scale(1.08);
            transition: opacity 2.2s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: opacity, transform;
        }

        .hero-slide.is-active {
            opacity: 1;
            z-index: 2;
            animation: coutureKenBurnsA 12s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
        }

        .hero-slide.is-active.pan-alt {
            animation: coutureKenBurnsB 12s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
        }

        .hero-slide.is-prev {
            opacity: 0;
            z-index: 1;
        }

        @keyframes coutureKenBurnsA {
            0% {
                transform: scale(1.0) translate3d(0%, 0%, 0);
            }
            100% {
                transform: scale(1.09) translate3d(-1.2%, -0.8%, 0);
            }
        }

        @keyframes coutureKenBurnsB {
            0% {
                transform: scale(1.09) translate3d(1.2%, 0.6%, 0);
            }
            100% {
                transform: scale(1.01) translate3d(-0.6%, -0.4%, 0);
            }
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            z-index: 3;
            background:
                linear-gradient(180deg,
                    rgba(10, 25, 47, 0.68) 0%,
                    rgba(15, 30, 66, 0.36) 45%,
                    rgba(10, 25, 47, 0.84) 100%
                ),
                radial-gradient(circle at center, transparent 10%, rgba(7, 15, 31, 0.42) 100%);
            pointer-events: none;
            transition: background 0.45s ease;
        }

        html.ks3m-site-dark .hero-overlay {
            background:
                linear-gradient(180deg,
                    rgba(5, 11, 24, 0.76) 0%,
                    rgba(7, 15, 31, 0.46) 45%,
                    rgba(7, 13, 27, 0.94) 100%
                ),
                radial-gradient(circle at center, transparent 10%, rgba(4, 9, 20, 0.56) 100%);
        }

        /* Editorial bottom bar (Dior / Chanel runway & campaign style) */
        .hero-couture-hud {
            position: absolute;
            left: 50%;
            bottom: 94px;
            transform: translateX(-50%);
            width: 100%;
            max-width: 1240px;
            padding: 0 28px;
            z-index: 15;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            pointer-events: none;
        }

        .hero-couture-caption {
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255, 255, 255, 0.88);
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 2.6px;
            text-transform: uppercase;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.65);
            transition: opacity 0.5s ease, transform 0.5s ease;
        }

        .hero-couture-index {
            color: #fef08a;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .hero-couture-divider {
            width: 28px;
            height: 1px;
            background: rgba(255, 255, 255, 0.45);
        }

        .hero-couture-controls {
            display: flex;
            align-items: center;
            gap: 14px;
            pointer-events: auto;
        }

        .hero-couture-bars {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .hero-couture-bar {
            width: 26px;
            height: 18px;
            display: inline-flex;
            align-items: center;
            background: transparent;
            border: none;
            padding: 0;
            cursor: pointer;
            position: relative;
        }

        .hero-couture-bar::before {
            content: '';
            display: block;
            width: 100%;
            height: 2px;
            background: rgba(255, 255, 255, 0.28);
            border-radius: 2px;
            transition: background 0.3s ease;
        }

        .hero-couture-bar:hover::before {
            background: rgba(255, 255, 255, 0.6);
        }

        .hero-couture-bar-fill {
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            height: 2px;
            width: 0%;
            background: #ffffff;
            border-radius: 2px;
            box-shadow: 0 0 8px rgba(255, 255, 255, 0.6);
        }

        .hero-couture-bar.is-active .hero-couture-bar-fill {
            animation: coutureProgressFill 10s linear forwards;
        }

        .hero-couture-bar.is-completed .hero-couture-bar-fill {
            width: 100%;
            background: rgba(255, 255, 255, 0.72);
        }

        @keyframes coutureProgressFill {
            from { width: 0%; }
            to { width: 100%; }
        }

        .hero-couture-nav {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.32);
            background: rgba(15, 23, 42, 0.28);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            color: #ffffff;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.25s ease;
        }

        .hero-couture-nav:hover {
            background: rgba(255, 255, 255, 0.22);
            border-color: rgba(255, 255, 255, 0.75);
            transform: scale(1.06);
        }

        @media (max-width: 768px) {
            .hero-couture-hud {
                bottom: 84px;
                padding: 0 18px;
                flex-direction: column;
                align-items: center;
                gap: 8px;
            }
            .hero-couture-bar {
                width: 18px;
            }
        }

        .hero-content {
            position: relative;
            z-index: 10;
            color: #ffffff;
            padding: 0 24px 60px;
            max-width: 960px;
        }

        .hero-title {
            font-size: 58px;
            font-weight: 800;
            line-height: 1.2;
            margin: 16px 0 18px;
            text-shadow: 0 4px 24px rgba(0, 0, 0, 0.7);
            font-family: 'Playfair Display', serif;
            letter-spacing: -0.5px;
            color: #ffffff;
        }

        .hero-subtitle {
            font-size: 20px;
            font-weight: 400;
            max-width: 680px;
            margin: 0 auto;
            text-shadow: 0 2px 12px rgba(0, 0, 0, 0.6);
            color: #f1f5f9;
            line-height: 1.6;
        }

        @media (max-width: 768px) {
            .hero {
                min-height: 520px;
                height: 80vh;
            }
            .hero-title {
                font-size: 38px;
            }
            .hero-subtitle {
                font-size: 16px;
            }
        }

        /* HIỆU ỨNG NỀN KÍNH MỜ (FROSTED GLASSMORPHISM BLUR) THEO GÓP Ý CỦA THẦY - CHỮ RÕ NÉT */
        .top-destinations-section {
            max-width: 1400px !important;
            margin: 45px auto 45px !important;
            padding: 38px 40px 42px !important;
            background: rgba(255, 255, 255, 0.85) !important;
            backdrop-filter: blur(24px) !important;
            -webkit-backdrop-filter: blur(24px) !important;
            border-radius: 26px !important;
            border: 1.5px solid rgba(255, 255, 255, 0.95) !important;
            box-shadow: 0 18px 45px rgba(11, 26, 48, 0.08) !important;
            position: relative;
            z-index: 2;
        }

        #explore-section {
            max-width: 1400px !important;
            margin: 45px auto 65px !important;
            padding: 46px 40px 52px !important;
            background: rgba(255, 255, 255, 0.85) !important;
            backdrop-filter: blur(24px) !important;
            -webkit-backdrop-filter: blur(24px) !important;
            border-radius: 26px !important;
            border: 1.5px solid rgba(255, 255, 255, 0.95) !important;
            box-shadow: 0 18px 45px rgba(11, 26, 48, 0.08) !important;
            position: relative;
            z-index: 2;
        }

        .offers-section {
            background: transparent !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
            padding: 40px 0 60px !important;
            margin: 20px 0 40px !important;
            border: none !important;
            box-shadow: none !important;
        }

        /* TIÊU ĐỀ SECTION PHÓNG TO, ĐẬM NÉT & ĐẲNG CẤP */
        .section-header {
            text-align: center;
            margin-bottom: 40px;
        }
        .section-tag {
            display: inline-block;
            font-size: 14px !important;
            font-weight: 800 !important;
            letter-spacing: 2.5px !important;
            text-transform: uppercase;
            color: #d97706 !important;
            margin-bottom: 12px !important;
        }
        .section-title {
            font-size: 42px !important;
            font-weight: 800 !important;
            color: #0f172a !important;
            margin-bottom: 14px !important;
            font-family: 'Playfair Display', serif !important;
            line-height: 1.25 !important;
            letter-spacing: -0.5px;
        }
        .section-desc {
            color: #334155 !important;
            font-size: 17px !important;
            max-width: 680px;
            margin: 0 auto;
            line-height: 1.6;
            font-weight: 500;
        }
        @media (max-width: 768px) {
            .top-destinations-section {
                padding: 24px 18px 28px !important;
                margin: 25px 12px 30px !important;
                border-radius: 18px !important;
            }
            #explore-section {
                padding: 28px 18px 32px !important;
                margin: 30px 12px 40px !important;
                border-radius: 18px !important;
            }
            .section-title {
                font-size: 30px !important;
            }
            .section-desc {
                font-size: 15px !important;
            }
        }

        .pillar-item {
            background: rgba(255, 255, 255, 0.92) !important;
            backdrop-filter: blur(12px);
            border: 1px solid rgba(226, 232, 240, 0.85);
            box-shadow: 0 6px 20px rgba(11, 26, 48, 0.05);
        }

        .destination-card {
            background: rgba(255, 255, 255, 0.94) !important;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(226, 232, 240, 0.85) !important;
            box-shadow: 0 8px 24px rgba(11, 26, 48, 0.06) !important;
        }

        .agoda-hotel-card {
            background: #ffffff !important;
            border: 1px solid rgba(226, 232, 240, 0.9) !important;
            box-shadow: 0 8px 28px rgba(11, 26, 48, 0.08) !important;
        }

        .agoda-search-card {
            background: rgba(255, 255, 255, 0.97) !important;
            backdrop-filter: blur(20px);
            box-shadow: 0 25px 60px rgba(11, 26, 48, 0.18) !important;
            border: 1px solid rgba(255, 255, 255, 0.9) !important;
        }

        /* Phong cách bổ trợ cao cấp */
        .section-tag {
            display: inline-block;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #d97706;
            margin-bottom: 8px;
        }

        /* Feature Card (Khám phá) */
        .explore-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 28px;
            margin-top: 36px;
        }
        .explore-card {
            position: relative;
            border-radius: 16px;
            overflow: hidden;
            height: 380px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            transition: transform 0.4s ease, box-shadow 0.4s ease;
            cursor: pointer;
        }
        .explore-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 40px rgba(0,0,0,0.15);
        }
        .explore-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }
        .explore-card:hover img {
            transform: scale(1.06);
        }
        .explore-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(15, 23, 42, 0.85) 0%, rgba(15, 23, 42, 0.2) 60%, transparent 100%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 28px;
            color: #ffffff;
        }
        .explore-badge {
            align-self: flex-start;
            background: rgba(234, 179, 8, 0.9);
            color: #0f172a;
            font-size: 12.5px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 4px 12px;
            border-radius: 20px;
            margin-bottom: 10px;
        }
        .explore-title {
            font-size: 22px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 6px;
            font-family: 'Playfair Display', serif;
        }
        .explore-desc {
            font-size: 14px;
            color: #e2e8f0;
            line-height: 1.5;
        }

        /* Pillars 4 tiện ích */
        .pillars-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-top: 40px;
        }
        .pillar-item {
            background: #ffffff;
            border-radius: 12px;
            padding: 24px;
            text-align: center;
            border: 1px solid #f1f5f9;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
            transition: 0.3s;
        }
        .pillar-item:hover {
            border-color: #cbd5e1;
            transform: translateY(-3px);
        }
        .pillar-icon {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            color: #1d4ed8;
            font-size: 24px;
            margin: 0 auto 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #bfdbfe;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.12);
        }
        .pillar-name {
            font-weight: 700;
            color: #1a365d;
            font-size: 16px;
            margin-bottom: 4px;
        }
        .pillar-desc {
            font-size: 14px;
            color: #64748b;
        }

        /* Offers Section */
        .offers-section {
            background: transparent !important;
            padding: 40px 0 60px;
            margin: 20px 0 40px;
        }
        .offers-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }
        .offers-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 28px;
            margin-top: 36px;
        }
        .offer-card {
            background: #ffffff;
            border-radius: 18px;
            overflow: hidden;
            border: 1px solid rgba(226, 232, 240, 0.9);
            box-shadow: 0 10px 30px rgba(11, 26, 48, 0.08);
            display: flex;
            flex-direction: column;
            transition: all 0.35s ease;
        }
        .offer-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 45px rgba(11, 26, 48, 0.16);
            border-color: #3b82f6;
        }
        .offer-header {
            background: linear-gradient(135deg, #1a365d 0%, #1e40af 100%);
            color: #ffffff;
            padding: 18px 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .offer-discount {
            font-size: 26px;
            font-weight: 800;
            color: #fef08a;
            font-family: 'Playfair Display', serif;
        }
        .offer-badge {
            background: rgba(255,255,255,0.22);
            color: #fff;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }
        .offer-body {
            padding: 24px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .offer-title {
            font-size: 18px;
            font-weight: 700;
            color: #1a365d;
            margin-bottom: 8px;
        }
        .offer-desc {
            font-size: 14px;
            color: #64748b;
            line-height: 1.5;
            margin-bottom: 20px;
        }
        .offer-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 16px;
            border-top: 1px dashed #e2e8f0;
        }
        .offer-code {
            background: #fef3c7;
            color: #92400e;
            padding: 6px 14px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 14px;
            border: 1px dashed #f59e0b;
            letter-spacing: 1px;
        }
        .btn-apply-offer {
            color: #1a365d;
            font-weight: 700;
            font-size: 14.5px;
            text-decoration: none;
            transition: all 0.2s ease;
            background: transparent;
            border: none;
            cursor: pointer;
            padding: 0;
            font-family: inherit;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .btn-apply-offer:hover {
            color: #2563eb;
            transform: translateX(3px);
        }

        /* VOUCHER FILTER SYSTEM */
        .voucher-filter-wrapper {
            margin: 0 auto 32px;
            max-width: 1200px;
        }
        .voucher-filter-tabs {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
            padding: 8px 12px;
            background: rgba(241, 245, 249, 0.95);
            backdrop-filter: blur(12px);
            border-radius: 50px;
            width: fit-content;
            margin: 0 auto;
            border: 1.5px solid #cbd5e1;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
        }
        .voucher-tab-btn {
            background: transparent;
            border: none;
            padding: 12px 22px;
            border-radius: 40px;
            font-size: 15.5px;
            font-weight: 700;
            color: #334155;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.25s ease;
            font-family: 'Montserrat', sans-serif;
            white-space: nowrap;
        }
        .voucher-tab-btn:hover {
            color: #1e3a8a;
            background: rgba(255, 255, 255, 0.85);
            transform: translateY(-1px);
        }
        .voucher-tab-btn.active {
            background: #ffffff;
            color: #1a365d;
            font-weight: 800;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.12);
        }
        .tab-badge {
            font-size: 13px;
            padding: 3px 10px;
            border-radius: 20px;
            font-weight: 700;
            background: #e2e8f0;
            color: #475569;
        }
        .voucher-tab-btn.active .tab-badge {
            background: #1a365d;
            color: #ffffff;
        }
        .tab-badge.summer { background: #dbeafe; color: #1e40af; }
        .tab-badge.sweet { background: #fce7f3; color: #9d174d; }
        .tab-badge.early { background: #d1fae5; color: #065f46; }
        .voucher-tab-btn.active .tab-badge.summer { background: #1e40af; color: #ffffff; }
        .voucher-tab-btn.active .tab-badge.sweet { background: #9d174d; color: #ffffff; }
        .voucher-tab-btn.active .tab-badge.early { background: #065f46; color: #ffffff; }

        @keyframes fadeInCard {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    @include('components.flash-notification')
    <!-- HEADER -->
    <header class="header">
        <div class="header-container">
            <a href="/" class="logo" style="display: flex; align-items: center; text-decoration: none;" title="Khách Sạn 3 Miền">
                <img src="{{ asset('images/logo-ks3m-cropped.png') }}" alt="Khách Sạn 3 Miền" style="height: 70px; width: auto; object-fit: contain; filter: drop-shadow(0 3px 10px rgba(0,0,0,0.5)); transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.06)'" onmouseout="this.style.transform='scale(1)'">
            </a>
            
            <!-- MENU ĐIỀU HƯỚNG -->
            <nav class="nav-links">
                <a href="#explore-section">Khám phá</a>
                <a href="#offers-section">Ưu đãi</a>
                <a href="#rooms-section">Phòng &amp; Suites</a>
                @guest
                    <a href="{{ route('login') }}">Đặt chỗ của tôi</a>
                @endguest
            </nav>

            <div class="auth-buttons">
                @auth
                    <a href="{{ route('my.bookings') }}" class="header-action-btn glass" style="display: inline-flex;">
                        <i class="fa-solid fa-suitcase-rolling" style="color: #fde047;"></i>
                        <span>Đặt chỗ của tôi</span>
                    </a>
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="header-action-btn glass">
                            <i class="fa-solid fa-gauge-high" style="color: #93c5fd;"></i>
                            <span>Quản trị</span>
                        </a>
                    @endif
                    <x-member-account-menu variant="dark" />
                @else
                    <a href="{{ route('login') }}" class="header-action-btn outline">Đăng nhập</a>
                    <a href="{{ route('register') }}" class="header-action-btn gold">Đăng ký</a>
                @endauth

                <!-- NÚT CHUYỂN ĐỔI CHẾ ĐỘ SÁNG / TỐI (ICON ONLY VỚI ANIMATION MƯỢT MÀ) -->
                <button type="button" id="btnToggleDarkCards" class="btn-theme-toggle" onclick="toggleDarkCardTheme()" 
                        title="Chuyển chế độ Thẻ Tối / Sáng" 
                        aria-label="Chuyển chế độ Thẻ Tối / Sáng">
                    <span id="themeToggleIcon" class="theme-toggle-icon">🌙</span>
                </button>
            </div>
        </div>
    </header>

    <!-- HERO SECTION: DIOR / CHANEL EDITORIAL SLIDESHOW (8 ẢNH - 10S MỖI CẢNH) -->
    @php
        $heroSlides = [
            [
                'url' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1920&q=85',
                'label' => 'VILLA BIỂN HOÀNG HÔN & HỒ BƠI RIÊNG',
            ],
            [
                'url' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=1920&q=85',
                'label' => 'OCEANFRONT SUITE — HƯỚNG VỊNH ĐẠI DƯƠNG',
            ],
            [
                'url' => 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=1920&q=85',
                'label' => 'SANCTUARY VỀ ĐÊM — KIẾN TRÚC ÁNH SÁNG',
            ],
            [
                'url' => 'https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=1920&q=85',
                'label' => 'RESORT LAGOON — KHÔNG GIAN TĨNH LẶNG',
            ],
            [
                'url' => 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=1920&q=85',
                'label' => 'PRESIDENTIAL SUITE — NỘI THẤT THƯỢNG LƯU',
            ],
            [
                'url' => 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?auto=format&fit=crop&w=1920&q=85',
                'label' => 'HỒ BƠI VÔ CỰC TRÊN VÁCH ĐÁ BIỂN XANH',
            ],
            [
                'url' => 'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?auto=format&fit=crop&w=1920&q=85',
                'label' => 'KHU VƯỜN NHIỆT ĐỚI & PAVILION ĐÓN NẮNG',
            ],
            [
                'url' => 'https://images.unsplash.com/photo-1512918728675-ed5a9ecdebfd?auto=format&fit=crop&w=1920&q=85',
                'label' => 'ATELIER LOUNGE — TINH HOA NGHỈ DƯỠNG 3 MIỀN',
            ],
        ];
    @endphp
    <section class="hero" id="hero-couture-section">
        <div class="hero-slideshow" id="hero-slideshow">
            @foreach($heroSlides as $slideIdx => $slide)
                <div class="hero-slide {{ $slideIdx === 0 ? 'is-active' : '' }} {{ $slideIdx % 2 === 1 ? 'pan-alt' : '' }}"
                    data-slide-index="{{ $slideIdx }}"
                    data-slide-label="{{ $slide['label'] }}"
                    style="background-image: url('{{ $slide['url'] }}');"></div>
            @endforeach
        </div>
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <span class="section-tag" style="color: #fef08a;">HỆ THỐNG NGHỈ DƯỠNG TIÊU CHUẨN 5 SAO</span>
            <h1 class="hero-title">KHÔNG GIAN ĐẲNG CẤP,<br>ĐẶT PHÒNG DỄ DÀNG</h1>
            <p class="hero-subtitle">Khám phá chuỗi khách sạn và khu nghỉ dưỡng độc đáo nhất trên khắp 3 miền Việt Nam.</p>
        </div>
        <div class="hero-couture-hud">
            <div class="hero-couture-caption" id="hero-couture-caption">
                <span class="hero-couture-index" id="hero-couture-index">01 / 0{{ count($heroSlides) }}</span>
                <span class="hero-couture-divider"></span>
                <span id="hero-couture-label">{{ $heroSlides[0]['label'] }}</span>
            </div>
            <div class="hero-couture-controls">
                <button type="button" class="hero-couture-nav" onclick="window.heroCoutureStep(-1)" aria-label="Ảnh trước" title="Ảnh trước">‹</button>
                <div class="hero-couture-bars" id="hero-couture-bars">
                    @foreach($heroSlides as $slideIdx => $slide)
                        <button type="button"
                            class="hero-couture-bar {{ $slideIdx === 0 ? 'is-active' : '' }}"
                            onclick="window.heroCoutureGoTo({{ $slideIdx }})"
                            aria-label="Chuyển tới ảnh {{ $slideIdx + 1 }}"
                            title="{{ $slide['label'] }}">
                            <span class="hero-couture-bar-fill"></span>
                        </button>
                    @endforeach
                </div>
                <button type="button" class="hero-couture-nav" onclick="window.heroCoutureStep(1)" aria-label="Ảnh tiếp theo" title="Ảnh tiếp theo">›</button>
            </div>
        </div>
    </section>

    <!-- AGODA-INSPIRED SEARCH & DISCOVERY SYSTEM -->
    <style>
        .agoda-search-wrapper {
            max-width: 1280px;
            margin: -70px auto 50px;
            position: relative;
            z-index: 30;
            padding: 0 20px;
        }

        /* 1. AGODA SERVICE TABS */
        .agoda-tabs-container {
            display: flex;
            gap: 8px;
            margin-bottom: 12px;
            flex-wrap: wrap;
        }
        .agoda-tab-btn {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.6);
            color: #1a365d;
            font-size: 14px;
            font-weight: 700;
            padding: 10px 20px;
            border-radius: 30px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.25s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
            font-family: 'Montserrat', sans-serif;
        }
        .agoda-tab-btn.active, .agoda-tab-btn:hover {
            background: #ffffff;
            color: #1a365d;
            box-shadow: 0 6px 20px rgba(0,0,0,0.12);
            transform: translateY(-2px);
        }
        .agoda-tab-btn.active {
            border: 2px solid #1a365d;
        }

        /* 2. AGODA SEARCH BOX CARD */
        .agoda-search-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 20px 24px;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.14);
            border: 1px solid rgba(226, 232, 240, 0.85);
        }

        /* AGODA CONNECTED SEARCH ROW */
        .agoda-search-bar {
            display: grid;
            grid-template-columns: 1.35fr 1fr 1.08fr 1.4fr auto;
            gap: 12px;
            background: #ffffff;
            align-items: stretch;
        }

        .agoda-input-box {
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 10px 14px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: 64px;
            transition: all 0.25s ease;
            position: relative;
        }
        .agoda-input-box:hover {
            background: #ffffff;
            border-color: #94a3b8;
        }
        .agoda-input-box:focus-within {
            background: #ffffff;
            border-color: #1a365d;
            box-shadow: 0 0 0 3px rgba(26, 54, 93, 0.12);
        }

        .agoda-label {
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #1a365d;
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .agoda-field-input, .agoda-field-select {
            border: none;
            outline: none;
            background: transparent;
            font-size: 15px;
            font-weight: 600;
            color: #0f172a;
            width: 100%;
            font-family: 'Montserrat', sans-serif;
            padding: 0;
            margin: 0;
        }

        /* CUSTOM ROUNDED DROPDOWNS (BO TRÒN THEO YÊU CẦU) */
        .custom-select-wrapper {
            position: relative;
            width: 100%;
        }
        .custom-select-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
            cursor: pointer;
            background: transparent;
            border: none;
            padding: 0;
            user-select: none;
            width: 100%;
            height: 24px;
        }
        .custom-select-val {
            font-size: 14.5px;
            font-weight: 600;
            color: #0f172a;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            font-family: 'Montserrat', sans-serif;
        }
        .custom-dropdown-menu {
            position: absolute;
            top: calc(100% + 14px);
            left: 0;
            min-width: 180px;
            background: #ffffff;
            border: 1.5px solid #cbd5e1;
            border-radius: 16px; /* BO TRÒN THEO ĐÚNG YÊU CẦU CỦA USER */
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.2), 0 2px 8px rgba(0,0,0,0.06);
            padding: 8px;
            z-index: 999;
            display: none;
            max-height: 280px;
            overflow-y: auto;
            animation: dropFadeIn 0.2s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        .custom-dropdown-menu.show {
            display: block;
        }
        .custom-dropdown-item {
            padding: 10px 14px;
            border-radius: 10px; /* BO TRÒN TỪNG DÒNG */
            font-size: 14.5px;
            font-weight: 500;
            color: #334155;
            cursor: pointer;
            transition: all 0.15s ease;
            white-space: nowrap;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .custom-dropdown-item:hover {
            background: #f1f5f9;
            color: #1a365d;
            font-weight: 600;
            transform: translateX(3px);
        }
        .custom-dropdown-item.active {
            background: #eff6ff;
            color: #1e40af;
            font-weight: 700;
        }
        @keyframes dropFadeIn {
            from {
                opacity: 0;
                transform: translateY(-8px) scale(0.96);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* NÚT TÌM KIẾM AGODA - CHIỀU CAO ĐỒNG BỘ FULL KHỐI, CÂN ĐỐI HOÀN HẢO */
        .btn-agoda-search {
            background: linear-gradient(135deg, #1e3a8a 0%, #0f172a 100%);
            color: #ffffff;
            border: none;
            border-radius: 12px;
            padding: 0 24px;
            height: auto;
            min-height: 64px;
            align-self: stretch;
            font-size: 14.5px;
            font-weight: 700;
            letter-spacing: 0.6px;
            font-family: 'Montserrat', sans-serif;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.25s ease;
            white-space: nowrap;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.22);
        }
        .btn-agoda-search:hover {
            background: linear-gradient(135deg, #2563eb 0%, #1a365d 100%);
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.32);
        }

        /* 3. AGODA TRENDING CHIPS & ADVANCED FILTERS */
        .agoda-bottom-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 18px;
            padding-top: 16px;
            border-top: 1px dashed #e2e8f0;
            flex-wrap: wrap;
            gap: 12px;
        }
        .agoda-trending-chips {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .agoda-trending-label {
            font-size: 13.5px;
            font-weight: 700;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 4px;
            white-space: nowrap;
        }
        .agoda-chip {
            background: #f1f5f9;
            color: #334155;
            border: 1px solid #e2e8f0;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
            cursor: pointer;
        }
        .agoda-chip:hover {
            background: #1a365d;
            color: #ffffff;
            border-color: #1a365d;
            transform: translateY(-1px);
        }
        .agoda-filter-extra {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* 4. TOP DESTINATIONS SECTION (AGODA STYLE) */
        .top-destinations-section {
            max-width: 1200px;
            margin: 40px auto 60px;
            padding: 0 24px;
        }
        .destinations-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 20px;
            margin-top: 24px;
        }
        .destination-card {
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(0,0,0,0.05);
            border: 1px solid #f1f5f9;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            display: flex;
            flex-direction: column;
        }
        .destination-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 36px rgba(0,0,0,0.12);
        }
        .dest-img-wrap {
            height: 140px;
            position: relative;
            overflow: hidden;
        }
        .dest-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        .destination-card:hover .dest-img-wrap img {
            transform: scale(1.08);
        }
        .dest-info {
            padding: 16px;
        }
        .dest-name {
            font-size: 17px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 4px;
        }
        .dest-count {
            font-size: 14.5px;
            color: #475569;
            font-weight: 500;
        }

        @media (max-width: 1024px) {
            .agoda-search-bar {
                grid-template-columns: 1fr 1fr;
            }
            .btn-agoda-search {
                grid-column: span 2;
                height: 52px;
            }
        }
        @media (max-width: 640px) {
            .agoda-search-bar {
                grid-template-columns: 1fr;
            }
            .btn-agoda-search {
                grid-column: span 1;
            }
            .destinations-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        /* 5. AGODA ROOM CARD ENHANCEMENTS & SPACING (PHÓNG TO THẺ & TĂNG KHOẢNG CÁCH) */
        .rooms-section {
            max-width: 1400px !important;
            margin: 70px auto 90px !important;
            padding: 0 32px !important;
            position: relative;
            z-index: 2;
        }

        .rooms-grid {
            display: grid !important;
            grid-template-columns: repeat(auto-fit, minmax(360px, 1fr)) !important;
            gap: 56px 52px !important; /* Tăng khoảng cách ngang & dọc giữa các thẻ phòng thoáng đãng hơn */
            margin-top: 40px;
        }

        .agoda-hotel-card {
            background: #ffffff !important;
            border-radius: 20px !important;
            overflow: hidden;
            border: 1px solid rgba(226, 232, 240, 0.9) !important;
            box-shadow: 0 10px 32px rgba(15, 23, 42, 0.08) !important;
            transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            flex-direction: column;
            cursor: pointer;
            position: relative;
        }
        .agoda-hotel-card:hover {
            transform: translateY(-8px) scale(1.01);
            box-shadow: 0 20px 48px rgba(15, 23, 42, 0.16) !important;
            border-color: #93c5fd !important;
        }
        .agoda-card-img-wrap {
            position: relative;
            height: 270px !important; /* Hình ảnh to hơn, cao 270px */
            overflow: hidden;
            background: #f1f5f9;
        }
        .agoda-card-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }
        .agoda-hotel-card:hover .agoda-card-img-wrap img {
            transform: scale(1.06);
        }
        .agoda-discount-ribbon {
            position: absolute;
            top: 16px;
            left: 16px;
            background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%);
            color: #ffffff;
            font-size: 13px;
            font-weight: 800;
            padding: 6px 14px;
            border-radius: 20px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            box-shadow: 0 4px 14px rgba(239, 68, 68, 0.35);
            z-index: 2;
        }
        .agoda-status-pill {
            position: absolute;
            top: 16px;
            right: 16px;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            backdrop-filter: blur(8px);
            box-shadow: 0 4px 14px rgba(0,0,0,0.12);
            z-index: 2;
        }
        .agoda-status-pill.available {
            background: rgba(236, 253, 245, 0.95);
            color: #047857;
            border: 1px solid #6ee7b7;
        }
        .agoda-status-pill.soldout {
            background: rgba(254, 242, 242, 0.95);
            color: #b91c1c;
            border: 1px solid #fca5a5;
        }
        .agoda-category-tag {
            position: absolute;
            bottom: 14px;
            left: 16px;
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(6px);
            color: #f8fafc;
            font-size: 13px;
            font-weight: 600;
            padding: 5px 14px;
            border-radius: 8px;
            z-index: 2;
        }
        .agoda-card-content {
            padding: 24px 24px 22px !important;
            display: flex;
            flex-direction: column;
            flex: 1;
            justify-content: space-between;
        }
        .agoda-title-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 8px;
        }
        .agoda-hotel-title {
            font-size: 21px !important; /* Tiêu đề to hơn */
            font-weight: 700;
            color: #0f172a !important;
            line-height: 1.35;
            margin: 0;
            font-family: 'Playfair Display', serif;
        }
        .agoda-rating-box {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }
        .agoda-rating-meta {
            text-align: right;
        }
        .agoda-rating-verdict {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
            display: block;
            line-height: 1.2;
        }
        .agoda-rating-count {
            font-size: 13px;
            color: #64748b;
            display: block;
        }
        .agoda-score-badge {
            background: #1e40af;
            color: #ffffff;
            font-weight: 800;
            font-size: 15.5px !important;
            padding: 6px 10px !important;
            border-radius: 10px 10px 10px 3px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 3px 8px rgba(30, 64, 175, 0.28);
        }
        .agoda-hotel-location {
            font-size: 15px !important;
            color: #64748b;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .agoda-perks-list {
            list-style: none;
            padding: 0;
            margin: 0 0 16px 0;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .agoda-perk-item {
            font-size: 14.5px !important;
            color: #047857;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
        }
        .agoda-urgency-box {
            background: #fff7ed;
            border-left: 3.5px solid #f97316;
            padding: 9px 14px;
            border-radius: 0 8px 8px 0;
            font-size: 14px !important;
            font-weight: 600;
            color: #c2410c;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .agoda-card-footer {
            padding-top: 16px;
            border-top: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 14px;
        }
        .agoda-price-col {
            display: flex;
            flex-direction: column;
        }
        .agoda-old-price {
            font-size: 14px;
            color: #94a3b8;
            text-decoration: line-through;
            line-height: 1.2;
        }
        .agoda-current-price {
            font-size: 26px !important; /* Giá phòng to hơn */
            font-weight: 800;
            color: #dc2626;
            line-height: 1.15;
            font-family: 'Montserrat', sans-serif;
        }
        .agoda-current-price .price-unit {
            font-size: 14.5px;
            font-weight: 500;
            color: #64748b;
        }
        .agoda-tax-label {
            font-size: 13px;
            color: #94a3b8;
            margin-top: 3px;
        }
        .btn-agoda-book-card {
            background: linear-gradient(135deg, #1a365d 0%, #1e40af 100%);
            color: #ffffff;
            border: none;
            padding: 12px 24px !important; /* Nút bấm to hơn */
            border-radius: 12px !important;
            font-size: 15px !important;
            font-weight: 700;
            font-family: 'Montserrat', sans-serif;
            cursor: pointer;
            transition: all 0.25s ease;
            white-space: nowrap;
            box-shadow: 0 4px 14px rgba(26, 54, 93, 0.25);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-agoda-book-card:hover {
            background: linear-gradient(135deg, #2563eb 0%, #1a365d 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(26, 54, 93, 0.35);
        }
        .btn-agoda-book-card.btn-sold {
            background: #e2e8f0;
            color: #64748b;
            box-shadow: none;
            cursor: not-allowed;
        }

        /* -------------------------------------------------------------
           CHẾ ĐỘ XEM THỬ: THẺ PHÒNG TỐI SANG TRỌNG (DARK GLASS CARDS)
           Giữ nguyên 100% hình nền UI Background của website
        ------------------------------------------------------------- */
        .dark-cards-active .agoda-hotel-card {
            background: rgba(15, 23, 42, 0.85) !important;
            backdrop-filter: blur(16px) !important;
            -webkit-backdrop-filter: blur(16px) !important;
            border: 1px solid rgba(255, 255, 255, 0.15) !important;
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.45) !important;
        }
        .dark-cards-active .agoda-hotel-card:hover {
            background: rgba(15, 23, 42, 0.95) !important;
            border-color: rgba(96, 165, 250, 0.7) !important;
            box-shadow: 0 24px 52px rgba(0, 0, 0, 0.65), 0 0 24px rgba(59, 130, 246, 0.25) !important;
        }
        .dark-cards-active .agoda-hotel-title {
            color: #f8fafc !important;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.4);
        }
        .dark-cards-active .agoda-rating-verdict {
            color: #f1f5f9 !important;
        }
        .dark-cards-active .agoda-rating-count {
            color: #94a3b8 !important;
        }
        .dark-cards-active .agoda-hotel-location {
            color: #cbd5e1 !important;
        }
        .dark-cards-active .agoda-hotel-location svg {
            stroke: #60a5fa !important;
        }
        .dark-cards-active .agoda-perk-item {
            color: #34d399 !important;
        }
        .dark-cards-active .agoda-perk-item svg[stroke="#059669"] {
            stroke: #34d399 !important;
        }
        .dark-cards-active .agoda-perk-item[style*="color: #475569"],
        .dark-cards-active .agoda-perk-item span:last-child {
            color: #cbd5e1 !important;
        }
        .dark-cards-active .agoda-perk-item svg[stroke="#475569"] {
            stroke: #94a3b8 !important;
        }
        .dark-cards-active .agoda-urgency-box {
            background: rgba(234, 88, 12, 0.18) !important;
            border-left: 3.5px solid #f97316 !important;
            color: #fdba74 !important;
        }
        .dark-cards-active .agoda-urgency-box[style*="background: #eff6ff"] {
            background: rgba(30, 58, 138, 0.3) !important;
            border-color: #3b82f6 !important;
            color: #93c5fd !important;
        }
        .dark-cards-active .agoda-card-footer {
            border-top: 1px solid rgba(255, 255, 255, 0.1) !important;
        }
        .dark-cards-active .agoda-old-price {
            color: #64748b !important;
        }
        .dark-cards-active .agoda-current-price {
            color: #f87171 !important;
        }
        .dark-cards-active .agoda-current-price .price-unit {
            color: #94a3b8 !important;
        }
        .dark-cards-active .agoda-tax-label {
            color: #64748b !important;
        }
        .dark-cards-active .room-applied-voucher-badge {
            background: rgba(30, 41, 59, 0.85) !important;
            border: 1px dashed rgba(255, 255, 255, 0.25) !important;
        }
        .dark-cards-active .btn-agoda-book-card {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%) !important;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.4) !important;
        }
        .dark-cards-active .btn-agoda-book-card:hover {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%) !important;
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.6) !important;
        }
        .dark-cards-active .voucher-filter-tabs {
            background: rgba(15, 23, 42, 0.8) !important;
            border: 1px solid rgba(255, 255, 255, 0.15) !important;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.35) !important;
        }
        .dark-cards-active .voucher-tab-btn {
            color: #94a3b8 !important;
        }
        .dark-cards-active .voucher-tab-btn:hover {
            background: rgba(255, 255, 255, 0.1) !important;
            color: #ffffff !important;
        }
        .dark-cards-active .voucher-tab-btn.active {
            background: #2563eb !important;
            color: #ffffff !important;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.4) !important;
        }
        .dark-cards-active .voucher-tab-btn.active .tab-badge {
            background: #1e3a8a !important;
            color: #ffffff !important;
        }

        /* -------------------------------------------------------------
           NÚT XEM THÊM PHÒNG: BO TRÒN + HIỆU ỨNG LIQUID GLASS (LIGHT/DARK SYNC)
        ------------------------------------------------------------- */
        .rooms-load-more-wrap {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 34px;
        }

        .btn-liquid-more-rooms {
            position: relative;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 14px 34px;
            border-radius: 9999px;
            font-family: 'Montserrat', sans-serif;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            cursor: pointer;
            color: #0f172a;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.78) 0%, rgba(224, 242, 254, 0.56) 52%, rgba(255, 255, 255, 0.72) 100%);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border: 1.5px solid rgba(255, 255, 255, 0.9);
            box-shadow:
                0 12px 32px rgba(15, 23, 42, 0.14),
                inset 0 1.5px 1px rgba(255, 255, 255, 0.95),
                inset 0 -3px 8px rgba(30, 58, 138, 0.1);
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.25s ease, background 0.3s ease, border-color 0.3s ease, color 0.3s ease;
        }

        .btn-liquid-more-rooms::before {
            content: "";
            position: absolute;
            top: 0;
            left: -75%;
            width: 55%;
            height: 100%;
            background: linear-gradient(105deg, transparent 0%, rgba(255, 255, 255, 0.65) 50%, transparent 100%);
            transform: skewX(-20deg);
            transition: left 0.65s ease;
            pointer-events: none;
        }

        .btn-liquid-more-rooms:hover {
            transform: translateY(-2px) scale(1.015);
            border-color: rgba(59, 130, 246, 0.55);
            box-shadow:
                0 18px 40px rgba(30, 58, 138, 0.2),
                inset 0 1.5px 1px rgba(255, 255, 255, 1),
                inset 0 -3px 10px rgba(37, 99, 235, 0.15);
        }

        .btn-liquid-more-rooms:hover::before {
            left: 130%;
        }

        .btn-liquid-more-rooms:active {
            transform: translateY(0) scale(0.985);
        }

        .btn-liquid-more-rooms .more-rooms-count-pill {
            font-size: 11.5px;
            font-weight: 700;
            text-transform: none;
            letter-spacing: 0;
            padding: 3px 10px;
            border-radius: 9999px;
            background: rgba(30, 58, 138, 0.1);
            color: #1e3a8a;
            border: 1px solid rgba(30, 58, 138, 0.16);
            transition: all 0.25s ease;
        }

        .dark-cards-active .btn-liquid-more-rooms {
            color: #f8fafc !important;
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.72) 0%, rgba(15, 23, 42, 0.85) 55%, rgba(30, 58, 138, 0.65) 100%) !important;
            backdrop-filter: blur(22px) saturate(190%) !important;
            -webkit-backdrop-filter: blur(22px) saturate(190%) !important;
            border: 1.5px solid rgba(148, 163, 184, 0.35) !important;
            box-shadow:
                0 14px 36px rgba(0, 0, 0, 0.5),
                0 0 24px rgba(59, 130, 246, 0.18),
                inset 0 1.5px 1px rgba(255, 255, 255, 0.28),
                inset 0 -3px 10px rgba(15, 23, 42, 0.55) !important;
        }

        .dark-cards-active .btn-liquid-more-rooms::before {
            background: linear-gradient(105deg, transparent 0%, rgba(147, 197, 253, 0.32) 50%, transparent 100%);
        }

        .dark-cards-active .btn-liquid-more-rooms:hover {
            border-color: rgba(96, 165, 250, 0.75) !important;
            box-shadow:
                0 20px 44px rgba(0, 0, 0, 0.65),
                0 0 28px rgba(59, 130, 246, 0.38),
                inset 0 1.5px 1px rgba(255, 255, 255, 0.38) !important;
        }

        .dark-cards-active .btn-liquid-more-rooms .more-rooms-count-pill {
            background: rgba(59, 130, 246, 0.24) !important;
            color: #bae6fd !important;
            border-color: rgba(147, 197, 253, 0.35) !important;
        }

        /* -------------------------------------------------------------
           ĐỒNG BỘ CHẾ ĐỘ NỀN TỐI TOÀN TRANG CHỦ (html.ks3m-site-dark)
        ------------------------------------------------------------- */
        body,
        .agoda-tab-btn,
        .agoda-search-card,
        .agoda-search-bar,
        .agoda-input-box,
        .top-destinations-section,
        .destination-card,
        #explore-section,
        .pillar-item,
        .offer-card,
        .section-title,
        .section-desc {
            transition: background-color 0.35s ease, background 0.35s ease, border-color 0.35s ease, color 0.3s ease, box-shadow 0.35s ease;
        }

        html.ks3m-site-dark body {
            background-color: #070f1f !important;
            background-image:
                radial-gradient(at 15% 15%, rgba(30, 58, 138, 0.42) 0px, transparent 55%),
                radial-gradient(at 85% 80%, rgba(37, 99, 235, 0.16) 0px, transparent 60%),
                linear-gradient(180deg,
                    rgba(7, 15, 31, 0.72) 0%,
                    rgba(11, 26, 48, 0.84) 32%,
                    rgba(10, 20, 40, 0.94) 68%,
                    rgba(7, 13, 27, 0.98) 100%
                ),
                url('/images/home-navy-white-bg.jpg') !important;
            color: #e2e8f0 !important;
        }

        /* Thanh tìm kiếm & Tabs nổi */
        html.ks3m-site-dark .agoda-tab-btn {
            background: rgba(15, 23, 42, 0.82) !important;
            border-color: rgba(255, 255, 255, 0.18) !important;
            color: #e2e8f0 !important;
            box-shadow: 0 8px 22px rgba(0, 0, 0, 0.35) !important;
        }
        html.ks3m-site-dark .agoda-tab-btn:hover,
        html.ks3m-site-dark .agoda-tab-btn.active {
            background: rgba(30, 58, 138, 0.92) !important;
            color: #ffffff !important;
            border-color: rgba(96, 165, 250, 0.75) !important;
            box-shadow: 0 10px 26px rgba(37, 99, 235, 0.35) !important;
        }

        html.ks3m-site-dark .agoda-search-card {
            background: rgba(15, 23, 42, 0.88) !important;
            backdrop-filter: blur(22px) !important;
            -webkit-backdrop-filter: blur(22px) !important;
            border: 1.5px solid rgba(255, 255, 255, 0.16) !important;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.55) !important;
        }
        html.ks3m-site-dark .agoda-search-bar {
            background: transparent !important;
        }
        html.ks3m-site-dark .agoda-input-box {
            background: rgba(30, 41, 59, 0.75) !important;
            border-color: rgba(148, 163, 184, 0.22) !important;
        }
        html.ks3m-site-dark .agoda-input-box:hover {
            background: rgba(30, 41, 59, 0.95) !important;
            border-color: rgba(96, 165, 250, 0.45) !important;
        }
        html.ks3m-site-dark .agoda-input-box:focus-within {
            background: rgba(30, 41, 59, 0.98) !important;
            border-color: #60a5fa !important;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.25) !important;
        }
        html.ks3m-site-dark .agoda-label {
            color: #93c5fd !important;
        }
        html.ks3m-site-dark .agoda-label svg,
        html.ks3m-site-dark .custom-select-btn svg {
            stroke: #93c5fd !important;
        }
        html.ks3m-site-dark .agoda-field-input,
        html.ks3m-site-dark .agoda-field-select,
        html.ks3m-site-dark .custom-select-val {
            color: #f8fafc !important;
        }
        html.ks3m-site-dark .agoda-field-input::placeholder {
            color: #94a3b8 !important;
        }
        html.ks3m-site-dark #night_count_badge {
            background: rgba(30, 58, 138, 0.55) !important;
            color: #bfdbfe !important;
            border-color: rgba(96, 165, 250, 0.4) !important;
        }
        html.ks3m-site-dark .agoda-input-box span[style*="color: #cbd5e1"] {
            color: rgba(148, 163, 184, 0.35) !important;
        }
        html.ks3m-site-dark .custom-dropdown-menu {
            background: #0f172a !important;
            border-color: rgba(148, 163, 184, 0.28) !important;
            box-shadow: 0 22px 50px rgba(0, 0, 0, 0.65) !important;
        }
        html.ks3m-site-dark .custom-dropdown-item {
            color: #cbd5e1 !important;
        }
        html.ks3m-site-dark .custom-dropdown-item:hover {
            background: rgba(51, 65, 85, 0.75) !important;
            color: #ffffff !important;
        }
        html.ks3m-site-dark .custom-dropdown-item.active {
            background: rgba(37, 99, 235, 0.32) !important;
            color: #93c5fd !important;
        }
        html.ks3m-site-dark .btn-agoda-search {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%) !important;
            box-shadow: 0 8px 22px rgba(37, 99, 235, 0.4) !important;
        }
        html.ks3m-site-dark .btn-agoda-search:hover {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%) !important;
            box-shadow: 0 10px 28px rgba(59, 130, 246, 0.52) !important;
        }
        html.ks3m-site-dark .agoda-bottom-row {
            border-top-color: rgba(148, 163, 184, 0.22) !important;
        }
        html.ks3m-site-dark .agoda-trending-label {
            color: #94a3b8 !important;
        }
        html.ks3m-site-dark .agoda-chip {
            background: rgba(30, 41, 59, 0.85) !important;
            color: #e2e8f0 !important;
            border-color: rgba(148, 163, 184, 0.25) !important;
        }
        html.ks3m-site-dark .agoda-chip:hover {
            background: #2563eb !important;
            color: #ffffff !important;
            border-color: #3b82f6 !important;
        }
        html.ks3m-site-dark .agoda-filter-extra span[style*="color: #16a34a"] {
            color: #34d399 !important;
        }

        /* Khối Các Điểm Đến Hàng Đầu Việt Nam */
        html.ks3m-site-dark .top-destinations-section {
            background: rgba(15, 23, 42, 0.84) !important;
            backdrop-filter: blur(24px) !important;
            -webkit-backdrop-filter: blur(24px) !important;
            border: 1.5px solid rgba(255, 255, 255, 0.14) !important;
            box-shadow: 0 22px 54px rgba(0, 0, 0, 0.45) !important;
        }
        html.ks3m-site-dark .top-destinations-section span[style*="color: #d97706"] {
            color: #fbbf24 !important;
        }
        html.ks3m-site-dark .top-destinations-section h2 {
            color: #f8fafc !important;
        }
        html.ks3m-site-dark .top-destinations-section > p {
            color: #cbd5e1 !important;
        }
        html.ks3m-site-dark .top-destinations-section a[href="#rooms-section"] {
            background: rgba(59, 130, 246, 0.18) !important;
            color: #93c5fd !important;
            border: 1px solid rgba(96, 165, 250, 0.35) !important;
        }
        html.ks3m-site-dark .top-destinations-section a[href="#rooms-section"]:hover {
            background: rgba(59, 130, 246, 0.32) !important;
            color: #ffffff !important;
        }
        html.ks3m-site-dark .destination-card {
            background: rgba(30, 41, 59, 0.78) !important;
            border: 1px solid rgba(255, 255, 255, 0.14) !important;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.38) !important;
        }
        html.ks3m-site-dark .destination-card:hover {
            background: rgba(30, 41, 59, 0.95) !important;
            border-color: rgba(96, 165, 250, 0.65) !important;
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.52), 0 0 22px rgba(59, 130, 246, 0.22) !important;
        }
        html.ks3m-site-dark .dest-name {
            color: #f8fafc !important;
        }
        html.ks3m-site-dark .dest-count {
            color: #94a3b8 !important;
        }

        /* Khối Khám Phá Kỳ Nghỉ 3 Miền & Tiêu đề các Section */
        html.ks3m-site-dark #explore-section {
            background: rgba(15, 23, 42, 0.84) !important;
            backdrop-filter: blur(24px) !important;
            -webkit-backdrop-filter: blur(24px) !important;
            border: 1.5px solid rgba(255, 255, 255, 0.14) !important;
            box-shadow: 0 22px 54px rgba(0, 0, 0, 0.45) !important;
        }
        html.ks3m-site-dark .section-tag {
            color: #fbbf24 !important;
        }
        html.ks3m-site-dark .section-title {
            color: #f8fafc !important;
        }
        html.ks3m-site-dark .section-desc {
            color: #cbd5e1 !important;
        }
        html.ks3m-site-dark .pillar-item {
            background: rgba(30, 41, 59, 0.78) !important;
            border: 1px solid rgba(255, 255, 255, 0.14) !important;
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.35) !important;
        }
        html.ks3m-site-dark .pillar-item:hover {
            border-color: rgba(96, 165, 250, 0.6) !important;
            box-shadow: 0 16px 36px rgba(0, 0, 0, 0.48) !important;
        }
        html.ks3m-site-dark .pillar-icon {
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.28) 0%, rgba(30, 58, 138, 0.45) 100%) !important;
            color: #93c5fd !important;
            border-color: rgba(96, 165, 250, 0.35) !important;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.3) !important;
        }
        html.ks3m-site-dark .pillar-name {
            color: #f8fafc !important;
        }
        html.ks3m-site-dark .pillar-desc {
            color: #94a3b8 !important;
        }

        /* Khối Ưu đãi Độc quyền & Banner kết quả tìm kiếm */
        html.ks3m-site-dark .offer-card {
            background: rgba(15, 23, 42, 0.86) !important;
            border: 1px solid rgba(255, 255, 255, 0.15) !important;
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.45) !important;
        }
        html.ks3m-site-dark .offer-card:hover {
            border-color: rgba(96, 165, 250, 0.7) !important;
            box-shadow: 0 22px 50px rgba(0, 0, 0, 0.6), 0 0 22px rgba(59, 130, 246, 0.22) !important;
        }
        html.ks3m-site-dark .offer-title {
            color: #f8fafc !important;
        }
        html.ks3m-site-dark .offer-desc {
            color: #cbd5e1 !important;
        }
        html.ks3m-site-dark .offer-footer {
            border-top-color: rgba(148, 163, 184, 0.2) !important;
        }
        html.ks3m-site-dark .offer-code {
            background: rgba(245, 158, 11, 0.16) !important;
            color: #fcd34d !important;
            border-color: rgba(251, 191, 36, 0.5) !important;
        }
        html.ks3m-site-dark .offer-code[style*="9d174d"] {
            background: rgba(236, 72, 153, 0.16) !important;
            color: #f9a8d4 !important;
            border-color: rgba(244, 114, 182, 0.5) !important;
        }
        html.ks3m-site-dark .offer-code[style*="065f46"] {
            background: rgba(16, 185, 129, 0.16) !important;
            color: #6ee7b7 !important;
            border-color: rgba(52, 211, 153, 0.5) !important;
        }
        html.ks3m-site-dark .btn-apply-offer {
            color: #60a5fa !important;
        }
        html.ks3m-site-dark .btn-apply-offer:hover {
            color: #93c5fd !important;
        }
        html.ks3m-site-dark .rooms-section > div[style*="background: #eff6ff"] {
            background: rgba(30, 58, 138, 0.32) !important;
            border-color: rgba(96, 165, 250, 0.45) !important;
        }
        html.ks3m-site-dark .rooms-section > div[style*="background: #eff6ff"] div[style*="color: #1e3a8a"] {
            color: #bfdbfe !important;
        }
        html.ks3m-site-dark .rooms-section > div[style*="background: #eff6ff"] div[style*="color: #475569"] {
            color: #cbd5e1 !important;
        }

        /* -------------------------------------------------------------
           NÚT CHUYỂN ĐỔI CHẾ ĐỘ SÁNG / TỐI (THEME TOGGLE BUTTON - ICON ONLY)
        ------------------------------------------------------------- */
        .btn-theme-toggle {
            width: 36px;
            height: 36px;
            min-width: 36px;
            border-radius: 50%;
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1.5px solid rgba(255, 255, 255, 0.35);
            color: #f8fafc;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            outline: none;
            user-select: none;
        }
        .btn-theme-toggle:hover {
            background: rgba(30, 41, 59, 0.95);
            border-color: #93c5fd;
            transform: translateY(-2px) scale(1.08);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.35), 0 0 12px rgba(147, 197, 253, 0.4);
        }
        .btn-theme-toggle:active {
            transform: translateY(0) scale(0.92);
        }
        .btn-theme-toggle.active {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            border-color: #fde047;
            color: #0f172a;
            box-shadow: 0 4px 16px rgba(245, 158, 11, 0.5), 0 0 14px rgba(251, 191, 36, 0.4);
        }
        .btn-theme-toggle.active:hover {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            border-color: #ffffff;
            box-shadow: 0 8px 24px rgba(245, 158, 11, 0.65), 0 0 18px rgba(253, 224, 71, 0.6);
            transform: translateY(-2px) scale(1.08);
        }
        .theme-toggle-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            line-height: 1;
            transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1), filter 0.3s ease;
        }
        .theme-spin-animate {
            animation: themeSpin 0.45s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
        }

        /* HEADER NAVIGATION & ACTION BUTTONS: GIỮ TRÊN 1 DÒNG GỌN ĐẸP */
        .header-container {
            max-width: 1380px !important;
            gap: 16px;
        }
        .nav-links {
            gap: 22px !important;
            white-space: nowrap;
        }
        .nav-links a {
            white-space: nowrap;
        }
        .auth-buttons {
            display: flex;
            align-items: center;
            gap: 8px !important;
            flex-wrap: nowrap;
            flex-shrink: 0;
        }
        .header-action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 36px;
            padding: 0 12px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
            flex-shrink: 0;
            cursor: pointer;
            transition: all 0.2s ease;
            font-family: 'Montserrat', sans-serif;
            line-height: 1;
        }
        .header-action-btn.glass {
            background: rgba(255, 255, 255, 0.16);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.35);
            color: #ffffff;
        }
        .header-action-btn.glass:hover {
            background: rgba(255, 255, 255, 0.28);
            border-color: rgba(255, 255, 255, 0.65);
            transform: translateY(-1px);
        }
        .header-action-btn.gold {
            background: #eab308;
            border: 1px solid #facc15;
            color: #0f172a;
            font-weight: 700;
            box-shadow: 0 2px 8px rgba(234, 179, 8, 0.25);
        }
        .header-action-btn.gold:hover {
            background: #facc15;
            transform: translateY(-1px);
        }
        .header-action-btn.outline {
            background: rgba(15, 23, 42, 0.28);
            border: 1px solid rgba(255, 255, 255, 0.45);
            color: #ffffff;
        }
        .header-action-btn.outline:hover {
            background: rgba(239, 68, 68, 0.25);
            border-color: rgba(252, 165, 165, 0.85);
            transform: translateY(-1px);
        }
        @media (max-width: 1120px) {
            .header-container {
                flex-wrap: wrap;
            }
            .nav-links {
                display: none !important;
            }
            .auth-buttons {
                flex-wrap: wrap;
                justify-content: flex-end;
            }
        }
        @keyframes themeSpin {
            0% {
                transform: rotate(0deg) scale(0.4);
                opacity: 0.2;
            }
            50% {
                transform: rotate(180deg) scale(1.3);
            }
            100% {
                transform: rotate(360deg) scale(1);
                opacity: 1;
            }
        }
        /* Mượt hóa quá trình đổi màu toàn bộ thẻ và thành phần */
        .agoda-hotel-card,
        .agoda-hotel-title,
        .agoda-rating-verdict,
        .agoda-rating-count,
        .agoda-hotel-location,
        .agoda-card-footer,
        .voucher-filter-tabs,
        .voucher-tab-btn {
            transition: background 0.4s ease, border-color 0.4s ease, color 0.4s ease, box-shadow 0.4s ease !important;
        }
    </style>

    <div class="agoda-search-wrapper">
        <!-- 1. AGODA SERVICE TABS -->
        <div class="agoda-tabs-container">
            <button class="agoda-tab-btn active" type="button">
                🏨 Khách sạn Cao Cấp
            </button>
            <button class="agoda-tab-btn" type="button" onclick="document.querySelector('#hotel-search-form select[name=category]').value='Cao cấp'; document.querySelector('#hotel-search-form').submit();">
                ✨ Phòng Suite & Tổng Thống
            </button>
            <button class="agoda-tab-btn" type="button" onclick="document.querySelector('#explore-section').scrollIntoView({behavior:'smooth'});">
                🗺️ Trải nghiệm Khách Sạn 3 Miền
            </button>
        </div>

        <!-- 2. AGODA SEARCH CARD -->
        <div class="agoda-search-card">
            <form action="/#rooms-section" method="GET" id="hotel-search-form">
                <div class="agoda-search-bar">
                    <!-- KHỐI 1: ĐỊA ĐIỂM HOẶC TÊN CHỖ NGHỈ -->
                    <div class="agoda-input-box">
                        <label class="agoda-label">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#1a365d" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            Địa điểm hoặc khách sạn
                        </label>
                        <div class="custom-select-wrapper" id="location-select-wrap">
                            <div class="custom-select-btn" onclick="toggleCustomDropdown('location-dropdown', event)">
                                <span class="custom-select-val" id="location-val-text">
                                    {{ request('location') ? '📍 ' . request('location') : 'Tất cả thành phố, khách sạn...' }}
                                </span>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#1a365d" stroke-width="2.5"><polyline points="6 9 12 15 18 9"></polyline></svg>
                            </div>
                            <input type="hidden" name="location" id="location_hidden_input" value="{{ request('location') }}">
                            <div class="custom-dropdown-menu" id="location-dropdown" style="min-width: 250px;">
                                <div class="custom-dropdown-item {{ !request('location') ? 'active' : '' }}" onclick="selectOption('location', '', 'Tất cả thành phố, khách sạn...')">
                                    🌐 Tất cả địa điểm
                                </div>
                                @foreach($locations ?? [] as $loc)
                                    <div class="custom-dropdown-item {{ request('location') == $loc ? 'active' : '' }}" onclick="selectOption('location', '{{ $loc }}', '📍 {{ $loc }}')">
                                        📍 {{ $loc }}
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- KHỐI 2: NGÀY NHẬN PHÒNG -->
                    <div class="agoda-input-box">
                        <label class="agoda-label">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#1a365d" stroke-width="2.5"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                            Nhận phòng
                        </label>
                        <input type="text" name="check_in" value="{{ $checkIn ? $checkIn->format('d/m/Y') : '' }}" placeholder="dd/mm/yyyy" class="agoda-field-input" id="check_in_input" onchange="updateNightCount()">
                    </div>

                    <!-- KHỐI 3: NGÀY TRẢ PHÒNG (KÈM ĐẾM SỐ ĐÊM RÕ RÀNG) -->
                    <div class="agoda-input-box">
                        <label class="agoda-label" style="display: flex; align-items: center; justify-content: space-between;">
                            <span style="display: flex; align-items: center; gap: 5px;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#1a365d" stroke-width="2.5"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                Trả phòng
                            </span>
                            <span id="night_count_badge" style="background: #eff6ff; color: #1e40af; font-size: 11px; font-weight: 700; padding: 2px 7px; border-radius: 10px; border: 1px solid #bfdbfe;">🌙 Đêm</span>
                        </label>
                        <input type="text" name="check_out" value="{{ $checkOut ? $checkOut->format('d/m/Y') : '' }}" placeholder="dd/mm/yyyy" class="agoda-field-input" id="check_out_input" onchange="updateNightCount()">
                    </div>

                    <!-- KHỐI 4: KHÁCH & HẠNG PHÒNG (CUSTOM BO TRÒN 16px) -->
                    <div class="agoda-input-box">
                        <label class="agoda-label">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#1a365d" stroke-width="2.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                            Số khách & Phân khúc
                        </label>
                        <div style="display: flex; gap: 8px; align-items: center; width: 100%;">
                            <!-- Dropdown Số khách bo tròn -->
                            <div class="custom-select-wrapper" id="capacity-select-wrap" style="flex: 1; min-width: 0;">
                                <div class="custom-select-btn" onclick="toggleCustomDropdown('capacity-dropdown', event)">
                                    <span class="custom-select-val" id="capacity-val-text">
                                        @if(request('capacity') == '1') 1 Người
                                        @elseif(request('capacity') == '2') 2 Người
                                        @elseif(request('capacity') == '4') 3 - 4 Người
                                        @elseif(request('capacity') == '6') 5+ Người
                                        @else Mọi số khách
                                        @endif
                                    </span>
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#1a365d" stroke-width="2.5"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                </div>
                                <input type="hidden" name="capacity" id="capacity_hidden_input" value="{{ request('capacity') }}">
                                <div class="custom-dropdown-menu" id="capacity-dropdown">
                                    <div class="custom-dropdown-item {{ !request('capacity') ? 'active' : '' }}" onclick="selectOption('capacity', '', 'Mọi số khách')">👥 Mọi số khách</div>
                                    <div class="custom-dropdown-item {{ request('capacity') == '1' ? 'active' : '' }}" onclick="selectOption('capacity', '1', '1 Người')">👤 1 Người</div>
                                    <div class="custom-dropdown-item {{ request('capacity') == '2' ? 'active' : '' }}" onclick="selectOption('capacity', '2', '2 Người')">👥 2 Người</div>
                                    <div class="custom-dropdown-item {{ request('capacity') == '4' ? 'active' : '' }}" onclick="selectOption('capacity', '4', '3 - 4 Người')">👨‍👩‍👧 3 - 4 Người</div>
                                    <div class="custom-dropdown-item {{ request('capacity') == '6' ? 'active' : '' }}" onclick="selectOption('capacity', '6', '5+ Người')">👨‍👩‍👧‍👦 5+ Người</div>
                                </div>
                            </div>

                            <span style="color: #cbd5e1; font-weight: 300;">|</span>

                            <!-- Dropdown Phân khúc bo tròn -->
                            <div class="custom-select-wrapper" id="category-select-wrap" style="flex: 1; min-width: 0;">
                                <div class="custom-select-btn" onclick="toggleCustomDropdown('category-dropdown', event)">
                                    <span class="custom-select-val" id="category-val-text">
                                        {{ request('category') ?: 'Mọi hạng' }}
                                    </span>
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#1a365d" stroke-width="2.5"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                </div>
                                <input type="hidden" name="category" id="category_hidden_input" value="{{ request('category') }}">
                                <div class="custom-dropdown-menu" id="category-dropdown" style="right: 0; left: auto;">
                                    <div class="custom-dropdown-item {{ !request('category') ? 'active' : '' }}" onclick="selectOption('category', '', 'Mọi hạng')">✨ Mọi hạng phòng</div>
                                    <div class="custom-dropdown-item {{ request('category') == 'Tiêu chuẩn' ? 'active' : '' }}" onclick="selectOption('category', 'Tiêu chuẩn', 'Tiêu chuẩn')">⭐ Tiêu chuẩn</div>
                                    <div class="custom-dropdown-item {{ request('category') == 'Cao cấp' ? 'active' : '' }}" onclick="selectOption('category', 'Cao cấp', 'Cao cấp')">⭐⭐ Cao cấp (Deluxe)</div>
                                    <div class="custom-dropdown-item {{ request('category') == 'Thương gia' ? 'active' : '' }}" onclick="selectOption('category', 'Thương gia', 'Thương gia')">⭐⭐⭐ Thương gia (Suite)</div>
                                    <div class="custom-dropdown-item {{ request('category') == 'Hạng sang' ? 'active' : '' }}" onclick="selectOption('category', 'Hạng sang', 'Hạng sang')">👑 Hạng sang (Luxury)</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- KHỐI 4: NÚT TÌM KIẾM AGODA -->
                    <button type="submit" class="btn-agoda-search">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                        TÌM KIẾM
                    </button>
                </div>

                <!-- 3. AGODA TRENDING CHIPS & BỘ LỌC BỔ TRỢ -->
                <div class="agoda-bottom-row">
                    <div class="agoda-trending-chips">
                        <span class="agoda-trending-label">🔥 Xu hướng:</span>
                        <a href="/?location=Hà Nội#rooms-section" class="agoda-chip">Hà Nội</a>
                        <a href="/?location=Đà Nẵng#rooms-section" class="agoda-chip">Đà Nẵng</a>
                        <a href="/?location=Phú Quốc#rooms-section" class="agoda-chip">Phú Quốc</a>
                        <a href="/?location=Nha Trang#rooms-section" class="agoda-chip">Nha Trang</a>
                        <a href="/?location=Hồ Chí Minh#rooms-section" class="agoda-chip">TP. Hồ Chí Minh</a>
                        <a href="/?location=Hạ Long#rooms-section" class="agoda-chip">Hạ Long</a>
                    </div>

                    <div class="agoda-filter-extra">
                        @if(request()->hasAny(['location', 'check_in', 'check_out', 'capacity', 'category', 'price_min', 'price_max', 'keyword']))
                            <a href="/" style="color: #dc2626; font-size: 14px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                                ✕ Xóa bộ lọc
                            </a>
                        @else
                            <span style="font-size: 13.5px; color: #16a34a; font-weight: 600;">⚡ Cam kết giá tốt nhất cho kỳ nghỉ của bạn</span>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- 4. AGODA TOP DESTINATIONS SECTION (CÁC ĐIỂM ĐẾN HÀNG ĐẦU VIỆT NAM) -->
    <section class="top-destinations-section">
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 12px; flex-wrap: wrap; gap: 14px;">
            <div>
                <span style="font-size: 13.5px; font-weight: 800; letter-spacing: 2px; text-transform: uppercase; color: #d97706; display: inline-block; margin-bottom: 4px;">ĐIỂM ĐẾN PHỔ BIẾN</span>
                <h2 style="font-size: 34px; font-weight: 800; color: #0f172a; font-family: 'Playfair Display', serif; margin-top: 2px; line-height: 1.25;">Các Điểm Đến Hàng Đầu Việt Nam</h2>
            </div>
            <a href="#rooms-section" style="font-size: 14.5px; font-weight: 700; color: #1e40af; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; padding: 7px 16px; background: rgba(30, 64, 175, 0.08); border-radius: 20px; transition: 0.25s;" onmouseover="this.style.background='rgba(30,64,175,0.15)'; this.style.color='#1d4ed8';" onmouseout="this.style.background='rgba(30,64,175,0.08)'; this.style.color='#1e40af';">
                Xem tất cả chỗ nghỉ &rarr;
            </a>
        </div>
        <p style="color: #334155; font-size: 16px; font-weight: 500; margin-bottom: 0;">Khám phá các thành phố du lịch được du khách yêu thích và đặt phòng nhiều nhất.</p>

        <div class="destinations-grid">
            <!-- Hà Nội -->
            <a href="/?location=Hà Nội#rooms-section" class="destination-card">
                <div class="dest-img-wrap">
                    <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=600&q=80" alt="Hà Nội - Cầu Thê Húc Hồ Gươm" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=600&q=80';">
                </div>
                <div class="dest-info">
                    <div class="dest-name">Hà Nội</div>
                    <div class="dest-count">Thủ đô nghìn năm văn hiến</div>
                </div>
            </a>

            <!-- Đà Nẵng -->
            <a href="/?location=Đà Nẵng#rooms-section" class="destination-card">
                <div class="dest-img-wrap">
                    <img src="https://images.unsplash.com/photo-1559592413-7cec4d0cae2b?auto=format&fit=crop&w=600&q=80" alt="Đà Nẵng - Cầu Vàng Bà Nà" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=600&q=80';">
                </div>
                <div class="dest-info">
                    <div class="dest-name">Đà Nẵng</div>
                    <div class="dest-count">Biển Mỹ Khê & Bán đảo Sơn Trà</div>
                </div>
            </a>

            <!-- Phú Quốc -->
            <a href="/?location=Phú Quốc#rooms-section" class="destination-card">
                <div class="dest-img-wrap">
                    <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=600&q=80" alt="Phú Quốc - Đảo Ngọc" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=600&q=80';">
                </div>
                <div class="dest-info">
                    <div class="dest-name">Phú Quốc</div>
                    <div class="dest-count">Hoàng hôn biển đảo thiên đường</div>
                </div>
            </a>

            <!-- Nha Trang -->
            <a href="/?location=Nha Trang#rooms-section" class="destination-card">
                <div class="dest-img-wrap">
                    <img src="https://images.unsplash.com/photo-1506929562872-bb421503ef21?auto=format&fit=crop&w=600&q=80" alt="Nha Trang - Vịnh Biển" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1499793983690-e29da59ef1c2?auto=format&fit=crop&w=600&q=80';">
                </div>
                <div class="dest-info">
                    <div class="dest-name">Nha Trang</div>
                    <div class="dest-count">Vịnh biển ngọc & lặn ngắm san hô</div>
                </div>
            </a>

            <!-- TP. Hồ Chí Minh -->
            <a href="/?location=Hồ Chí Minh#rooms-section" class="destination-card">
                <div class="dest-img-wrap">
                    <img src="https://images.unsplash.com/photo-1583417319070-4a69db38a482?auto=format&fit=crop&w=600&q=80" alt="TP. Hồ Chí Minh - Sài Gòn" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=600&q=80';">
                </div>
                <div class="dest-info">
                    <div class="dest-name">TP. Hồ Chí Minh</div>
                    <div class="dest-count">Nhịp sống phồn hoa đô hội</div>
                </div>
            </a>
        </div>
    </section>

    <!-- MỤC 1: KHÁM PHÁ (THEO HÌNH VẼ MENU) -->
    <section class="rooms-section" id="explore-section">
        <div class="section-header">
            <span class="section-tag">TRẢI NGHIỆM ĐỘC BẢN</span>
            <h2 class="section-title">Khám Phá Kỳ Nghỉ 3 Miền</h2>
            <p class="section-desc">Hành trình trải nghiệm dịch vụ lưu trú thượng lưu tại những tọa độ đắt giá nhất Việt Nam.</p>
        </div>

        <div class="explore-grid">
            <!-- Miền Bắc -->
            <div class="explore-card" onclick="window.location.href='/?location=Hà Nội#rooms-section'">
                <img src="https://images.unsplash.com/photo-1528127269322-539801943592?auto=format&fit=crop&w=800&q=80" alt="Miền Bắc - Vịnh Hạ Long" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&q=80';">
                <div class="explore-overlay">
                    <span class="explore-badge">Miền Bắc</span>
                    <h3 class="explore-title">Thủ Đô Cổ Kính & Vịnh Di Sản</h3>
                    <p class="explore-desc">Hòa mình vào không gian thanh lịch Hà Nội và kỳ quan vịnh Hạ Long kỳ vĩ.</p>
                </div>
            </div>

            <!-- Miền Trung -->
            <div class="explore-card" onclick="window.location.href='/?location=Đà Nẵng#rooms-section'">
                <img src="https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=800&q=80" alt="Miền Trung - Hội An" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&q=80';">
                <div class="explore-overlay">
                    <span class="explore-badge">Miền Trung</span>
                    <h3 class="explore-title">Biển Xanh Nắng Vàng & Di Sản</h3>
                    <p class="explore-desc">Biệt thự biển Đà Nẵng, vịnh biển ngọc Nha Trang và nét bình yên Hội An.</p>
                </div>
            </div>

            <!-- Miền Nam -->
            <div class="explore-card" onclick="window.location.href='/?location=Phú Quốc#rooms-section'">
                <img src="https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7?auto=format&fit=crop&w=800&q=80" alt="Miền Nam - Phú Quốc" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&q=80';">
                <div class="explore-overlay">
                    <span class="explore-badge">Miền Nam</span>
                    <h3 class="explore-title">Đô Thị Phồn Hoa & Đảo Thiên Đường</h3>
                    <p class="explore-desc">Tận hưởng nhịp sống hiện đại Sài Gòn và hoàng hôn ngắm biển Phú Quốc.</p>
                </div>
            </div>
        </div>

        <!-- 4 Trụ cột dịch vụ -->
        <div class="pillars-grid">
            <div class="pillar-item">
                <span class="pillar-icon"><i class="fa-solid fa-person-swimming"></i></span>
                <div class="pillar-name">Hồ Bơi Vô Cực</div>
                <div class="pillar-desc">Ngắm trọn toàn cảnh bình minh và hoàng hôn</div>
            </div>
            <div class="pillar-item">
                <span class="pillar-icon"><i class="fa-solid fa-utensils"></i></span>
                <div class="pillar-name">Ẩm Thực 5 Sao</div>
                <div class="pillar-desc">Buffet sáng đa dạng, ẩm thực Á - Âu tinh tế</div>
            </div>
            <div class="pillar-item">
                <span class="pillar-icon"><i class="fa-solid fa-spa"></i></span>
                <div class="pillar-name">Spa & Trị Liệu</div>
                <div class="pillar-desc">Thư giãn tâm trí với thảo mộc thiên nhiên</div>
            </div>
            <div class="pillar-item">
                <span class="pillar-icon"><i class="fa-solid fa-car-side"></i></span>
                <div class="pillar-name">Đưa Đón Sân Bay</div>
                <div class="pillar-desc">Đón tiễn chu đáo bằng dòng xe Limousine</div>
            </div>
        </div>
    </section>

    <!-- MỤC 2: ƯU ĐÃI (THEO HÌNH VẼ MENU) -->
    <section class="offers-section" id="offers-section">
        <div class="offers-container">
            <div class="section-header">
                <span class="section-tag">ƯU ĐÃI NỔI BẬT</span>
                <h2 class="section-title">Gói Nghỉ Dưỡng & Khuyến Mãi Đặc Quyền</h2>
                <p class="section-desc">Tiết kiệm nhiều hơn cho chuyến đi của bạn với các chương trình ưu đãi mới nhất.</p>
            </div>

            <div class="offers-grid">
                <!-- Voucher 1 -->
                <div class="offer-card" style="cursor: pointer;" onclick="filterVoucher('SUMMER20')">
                    <div class="offer-header">
                        <div class="offer-discount">GIẢM 20%</div>
                        <span class="offer-badge">Hè Rực Rỡ (4 phòng)</span>
                    </div>
                    <div class="offer-body">
                        <div>
                            <h3 class="offer-title">Ưu Đãi Nghỉ Dưỡng Dài Ngày</h3>
                            <p class="offer-desc">Áp dụng cho 4 khu nghỉ dưỡng & khách sạn biển khi đặt phòng từ 3 đêm trở lên. Tặng kèm đồ uống chào mừng và miễn phí bữa sáng hàng ngày.</p>
                        </div>
                        <div class="offer-footer">
                            <span class="offer-code">MÃ: SUMMER20</span>
                            <button type="button" class="btn-apply-offer" onclick="event.stopPropagation(); filterVoucher('SUMMER20')">Xem 4 phòng áp dụng &rarr;</button>
                        </div>
                    </div>
                </div>

                <!-- Voucher 2 -->
                <div class="offer-card" style="cursor: pointer;" onclick="filterVoucher('SWEETLOVE')">
                    <div class="offer-header" style="background: linear-gradient(135deg, #701a75 0%, #4a044e 100%);">
                        <div class="offer-discount">GÓI LÃNG MẠN</div>
                        <span class="offer-badge">Dành cho Cặp đôi (4 phòng)</span>
                    </div>
                    <div class="offer-body">
                        <div>
                            <h3 class="offer-title">Sweet Romance Getaway</h3>
                            <p class="offer-desc">Áp dụng cho 4 khách sạn và phòng Suite trăng mật sang trọng. Tặng ngay set trà chiều, setup hoa & nến kèm 1 chai vang hảo hạng và liệu trình massage 45 phút.</p>
                        </div>
                        <div class="offer-footer">
                            <span class="offer-code" style="background: #fdf2f8; color: #9d174d; border-color: #f472b6;">MÃ: SWEETLOVE</span>
                            <button type="button" class="btn-apply-offer" onclick="event.stopPropagation(); filterVoucher('SWEETLOVE')">Xem 4 phòng áp dụng &rarr;</button>
                        </div>
                    </div>
                </div>

                <!-- Voucher 3 -->
                <div class="offer-card" style="cursor: pointer;" onclick="filterVoucher('EARLYBIRD')">
                    <div class="offer-header" style="background: linear-gradient(135deg, #065f46 0%, #064e3b 100%);">
                        <div class="offer-discount">GIẢM 15%</div>
                        <span class="offer-badge">Early Bird (4 phòng)</span>
                    </div>
                    <div class="offer-body">
                        <div>
                            <h3 class="offer-title">Đặt Sớm Giá Tốt Nhất</h3>
                            <p class="offer-desc">Áp dụng cho 4 khách sạn di sản & phố cổ trung tâm. Đặt trước ngày nhận phòng tối thiểu 15 ngày nhận ngay mức giá ưu đãi tốt nhất cùng dịch vụ đưa đón sân bay miễn phí.</p>
                        </div>
                        <div class="offer-footer">
                            <span class="offer-code" style="background: #ecfdf5; color: #065f46; border-color: #34d399;">MÃ: EARLYBIRD</span>
                            <button type="button" class="btn-apply-offer" onclick="event.stopPropagation(); filterVoucher('EARLYBIRD')">Xem 4 phòng áp dụng &rarr;</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- MỤC 3: PHÒNG & SUITES (VỚI TAG CÒN PHÒNG / HẾT PHÒNG SANG TRỌNG) -->
    <section class="rooms-section" id="rooms-section">
        <div class="section-header">
            <span class="section-tag">BỘ SƯU TẬP PHÒNG</span>
            <h2 class="section-title">Danh Sách Phòng & Suites</h2>
            <p class="section-desc">
                @if(request('check_in') && request('check_out'))
                    Kết quả tìm phòng từ ngày <strong>{{ \Carbon\Carbon::parse(request('check_in'))->format('d/m/Y') }}</strong> đến <strong>{{ \Carbon\Carbon::parse(request('check_out'))->format('d/m/Y') }}</strong>
                    @if(request('location')) tại khu vực <strong>{{ request('location') }}</strong> @endif.
                @else
                    Khám phá các hạng phòng tiêu chuẩn và suite cao cấp đang sẵn sàng đón tiếp quý khách.
                @endif
            </p>
        </div>

        <!-- THÔNG BÁO KẾT QUẢ TÌM KIẾM TRỰC QUAN -->
        @if(request()->hasAny(['location', 'check_in', 'check_out', 'capacity', 'category', 'price_min', 'price_max', 'keyword']))
            <div style="background: #eff6ff; border: 1.5px solid #bfdbfe; border-radius: 14px; padding: 16px 24px; margin-bottom: 32px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; box-shadow: 0 4px 15px rgba(30, 58, 138, 0.05);">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <span style="font-size: 26px;">🎯</span>
                    <div>
                        <div style="font-weight: 700; color: #1e3a8a; font-size: 16px;">
                            Tìm thấy {{ $roomTypes->count() }} hạng phòng phù hợp với yêu cầu của bạn
                        </div>
                        <div style="font-size: 13px; color: #475569; margin-top: 2px;">
                            @if(request('location')) Điểm đến: <strong>{{ request('location') }}</strong> | @endif
                            @if(request('check_in') && request('check_out')) Ngày: <strong>{{ \Carbon\Carbon::parse(request('check_in'))->format('d/m/Y') }} &rarr; {{ \Carbon\Carbon::parse(request('check_out'))->format('d/m/Y') }}</strong> | @endif
                            @if(request('capacity')) Sức chứa: <strong>{{ request('capacity') }}+ khách</strong> | @endif
                            @if(request('category')) Phân khúc: <strong>{{ request('category') }}</strong> @endif
                        </div>
                    </div>
                </div>
                <a href="/" style="background: #ffffff; border: 1.5px solid #cbd5e1; color: #1e293b; padding: 9px 18px; border-radius: 8px; font-weight: 600; font-size: 13px; text-decoration: none; transition: 0.2s; display: inline-flex; align-items: center; gap: 6px;" onmouseover="this.style.background='#fee2e2'; this.style.borderColor='#fca5a5'; this.style.color='#b91c1c';" onmouseout="this.style.background='#ffffff'; this.style.borderColor='#cbd5e1'; this.style.color='#1e293b';">
                    ✕ Xóa bộ lọc
                </a>
            </div>
        @endif

        <!-- THANH LỌC VOUCHER TƯƠNG TÁC (TẤT CẢ 12 PHÒNG / MỖI VOUCHER 4 PHÒNG) -->
        <div class="voucher-filter-wrapper">
            <div class="voucher-filter-tabs">
                <button type="button" class="voucher-tab-btn active" id="tab-voucher-ALL" onclick="filterVoucher('ALL')">
                    <span>🏨</span>
                    <span>Tất cả phòng</span>
                    <span class="tab-badge" id="badge-count-all">{{ $roomTypes->count() }}</span>
                </button>
                <button type="button" class="voucher-tab-btn" id="tab-voucher-SUMMER20" onclick="filterVoucher('SUMMER20')">
                    <span>☀️</span>
                    <span>SUMMER20 - Nghỉ Dưỡng Hè</span>
                    <span class="tab-badge summer" id="badge-count-summer">4 phòng</span>
                </button>
                <button type="button" class="voucher-tab-btn" id="tab-voucher-SWEETLOVE" onclick="filterVoucher('SWEETLOVE')">
                    <span>💖</span>
                    <span>SWEETLOVE - Gói Lãng Mạn</span>
                    <span class="tab-badge sweet" id="badge-count-sweet">4 phòng</span>
                </button>
                <button type="button" class="voucher-tab-btn" id="tab-voucher-EARLYBIRD" onclick="filterVoucher('EARLYBIRD')">
                    <span>🐦</span>
                    <span>EARLYBIRD - Đặt Sớm 15%</span>
                    <span class="tab-badge early" id="badge-count-early">4 phòng</span>
                </button>
            </div>

            <!-- BANNER THÔNG BÁO VOUCHER ĐANG ÁP DỤNG -->
            <div id="voucher-active-banner" style="display: none; margin-top: 18px; border-radius: 14px; padding: 16px 22px; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px; box-shadow: 0 4px 18px rgba(0,0,0,0.06); transition: all 0.3s ease;">
                <div style="display: flex; align-items: center; gap: 14px;">
                    <div id="voucher-banner-icon" style="font-size: 26px; width: 46px; height: 46px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">🎟️</div>
                    <div>
                        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                            <span id="voucher-banner-tag" style="padding: 3px 10px; border-radius: 6px; font-weight: 700; font-size: 12px; letter-spacing: 0.5px; border: 1px dashed;">MÃ: SUMMER20</span>
                            <span id="voucher-banner-title" style="font-weight: 700; font-size: 16px;">Ưu Đãi Nghỉ Dưỡng Dài Ngày</span>
                        </div>
                        <div id="voucher-banner-desc" style="font-size: 13px; margin-top: 4px; color: #475569;">
                            Đang hiển thị đúng <strong>4 phòng độc quyền</strong> áp dụng mã ưu đãi này.
                        </div>
                    </div>
                </div>
                <button type="button" onclick="filterVoucher('ALL')" style="background: #ffffff; border: 1.5px solid #cbd5e1; color: #1e293b; padding: 8px 16px; border-radius: 8px; font-weight: 600; font-size: 13px; cursor: pointer; transition: 0.2s; display: inline-flex; align-items: center; gap: 6px;" onmouseover="this.style.background='#fee2e2'; this.style.borderColor='#fca5a5'; this.style.color='#b91c1c';" onmouseout="this.style.background='#ffffff'; this.style.borderColor='#cbd5e1'; this.style.color='#1e293b';">
                    ✕ Bỏ lọc / Xem tất cả 12 phòng
                </button>
            </div>
        </div>

        <div class="rooms-grid">
            @forelse($roomTypes as $room)
            @php
                $isSoldOut = isset($room->available_rooms_count) && $room->available_rooms_count === 0;
                $availCount = $room->available_rooms_count ?? 3;
                $reviewCount = (int) ($room->real_reviews_count ?? 0);
                $ratingFloat = $reviewCount > 0 ? (float) ($room->real_avg_rating ?? 0) : 0.0;
                $ratingScore = number_format($ratingFloat, 1);
                $ratingVerdict = \App\Models\RoomType::resolveRatingVerdict($ratingFloat, $reviewCount);
                $origPrice = $room->price_per_day * 1.25;
            @endphp
            <div class="agoda-hotel-card" 
                 data-voucher="{{ $room->voucher['code'] ?? 'SUMMER20' }}"
                 @if($loop->index >= 12) style="display: none;" @endif
                 onclick="window.location.href='/rooms/{{ $room->id }}{{ request('check_in') ? '?check_in=' . request('check_in') . '&check_out=' . request('check_out') : '' }}'">
                <!-- HÌNH ẢNH & BADGES PHỦ (CHUẨN AGODA) -->
                <div class="agoda-card-img-wrap">
                    @php
                        $fallbackPool = [
                            'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&q=80',
                            'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=800&q=80',
                            'https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=800&q=80',
                            'https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=800&q=80',
                            'https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=800&q=80',
                        ];
                        $defaultCardImg = $fallbackPool[$room->id % count($fallbackPool)];
                    @endphp
                    <img src="{{ $room->image ?: $defaultCardImg }}" 
                         onerror="this.onerror=null; this.src='{{ $defaultCardImg }}';" 
                         alt="{{ $room->name }}"
                         loading="lazy">
                    
                    <!-- LỚP PHỦ NẾU HẾT PHÒNG -->
                    @if($isSoldOut)
                        <div class="sold-out-overlay">
                            <span class="sold-out-badge-banner">Tạm hết phòng</span>
                        </div>
                    @else
                        <span class="agoda-discount-ribbon" style="background: {{ $room->voucher['ribbon_bg'] ?? 'linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%)' }};">
                            🔥 {{ $room->voucher['label'] ?? 'TIẾT KIỆM 20%' }}
                        </span>
                    @endif

                    <!-- TAG TRẠNG THÁI PHÒNG: CÒN PHÒNG / HẾT PHÒNG -->
                    @if($isSoldOut)
                        <span class="agoda-status-pill soldout">
                            <span class="status-dot red"></span>
                            Hết phòng
                        </span>
                    @else
                        <span class="agoda-status-pill available">
                            <span class="status-dot green"></span>
                            Còn {{ $availCount }} phòng trống
                        </span>
                    @endif

                    <span class="agoda-category-tag">{{ $room->category ?? 'Hạng Luxury' }}</span>
                </div>

                <!-- NỘI DUNG CHI TIẾT (AGODA SPEC) -->
                <div class="agoda-card-content">
                    <div>
                        <!-- VOUCHER ÁP DỤNG TRỰC TIẾP CHO PHÒNG NÀY -->
                        <div class="room-applied-voucher-badge" style="display: inline-flex; align-items: center; gap: 6px; padding: 5px 12px; border-radius: 6px; font-size: 13px; font-weight: 700; background: {{ $room->voucher['bg'] }}; color: {{ $room->voucher['color'] }}; border: 1px dashed {{ $room->voucher['border'] }}; margin-bottom: 8px;">
                            <span><i class="fa-solid fa-ticket" style="margin-right: 4px;"></i>{{ $room->voucher['tag'] }}</span>
                            <span>•</span>
                            <span>{{ $room->voucher['badge'] }}</span>
                        </div>

                        <!-- TIÊU ĐỀ & ĐIỂM ĐÁNH GIÁ AGODA -->
                        <div class="agoda-title-row">
                            <h3 class="agoda-hotel-title">{{ $room->name }}</h3>
                            <div class="agoda-rating-box">
                                <div class="agoda-rating-meta">
                                    <span class="agoda-rating-verdict">{{ $ratingVerdict }}</span>
                                    <span class="agoda-rating-count">{{ number_format($reviewCount) }} đánh giá</span>
                                </div>
                                <div class="agoda-score-badge" style="{{ $reviewCount === 0 ? 'background: #64748b;' : '' }}">{{ $ratingScore }}</div>
                            </div>
                        </div>

                        <!-- ĐỊA ĐIỂM -->
                        <div class="agoda-hotel-location">
                            <i class="fa-solid fa-location-dot" style="color: #60a5fa; font-size: 13px; width: 14px; text-align: center;"></i>
                            <span>{{ $room->location ?? 'Việt Nam' }} • Gần trung tâm</span>
                        </div>

                        <!-- TIỆN ÍCH NỔI BẬT KIỂU AGODA TỪ CSDL -->
                        <ul class="agoda-perks-list">
                            <li class="agoda-perk-item">
                                <i class="fa-solid fa-bed" style="color: #60a5fa; font-size: 12.5px; width: 14px; text-align: center;"></i>
                                <span>{{ $room->display_bed_type }} • {{ $room->display_size }}</span>
                            </li>
                            <li class="agoda-perk-item">
                                <i class="fa-solid fa-check" style="color: #10b981; font-size: 12.5px; width: 14px; text-align: center;"></i>
                                <span>{{ $room->display_view }} • Miễn phí bữa sáng</span>
                            </li>
                            <li class="agoda-perk-item" style="color: #475569;">
                                <i class="fa-solid fa-users" style="color: #64748b; font-size: 12px; width: 14px; text-align: center;"></i>
                                <span>Tối đa {{ $room->capacity ?? 2 }} khách • Hủy miễn phí 24h</span>
                            </li>
                            @if($room->rooms && $room->rooms->count() > 0)
                                @php
                                    $roomNumsPreview = $room->rooms->sortBy('room_number', SORT_NATURAL)->pluck('room_number')->take(4)->implode(', ');
                                    $extraRoomNums = max(0, $room->rooms->count() - 4);
                                @endphp
                                <li class="agoda-perk-item" style="color: #475569;">
                                    <i class="fa-solid fa-door-open" style="color: #38bdf8; font-size: 12px; width: 14px; text-align: center;"></i>
                                    <span>Số phòng: <strong>{{ $roomNumsPreview }}</strong>@if($extraRoomNums > 0) (+{{ $extraRoomNums }})@endif</span>
                                </li>
                            @endif
                        </ul>

                        <!-- THÔNG BÁO TÍNH KHAN HIẾM / URGENCY -->
                        @if(!$isSoldOut && $availCount <= 4)
                            <div class="agoda-urgency-box">
                                <span><i class="fa-solid fa-fire" style="color: #f97316; margin-right: 4px;"></i>Chỉ còn <strong>{{ $availCount }} phòng</strong> với mức giá ưu đãi này!</span>
                            </div>
                        @elseif(!$isSoldOut)
                            <div class="agoda-urgency-box" style="background: #eff6ff; border-color: #3b82f6; color: #1d4ed8;">
                                <span><i class="fa-solid fa-bolt" style="margin-right: 4px;"></i>Hạng phòng được đặt phổ biến trong tuần này</span>
                            </div>
                        @endif
                    </div>

                    <!-- FOOTER GIÁ CẢ & NÚT ĐẶT KIỂU AGODA -->
                    <div class="agoda-card-footer">
                        <div class="agoda-price-col">
                            <span class="agoda-old-price">{{ number_format($origPrice, 0, ',', '.') }}đ</span>
                            <div class="agoda-current-price">
                                {{ number_format($room->price_per_day, 0, ',', '.') }}đ
                                <span class="price-unit">/ đêm</span>
                            </div>
                            <span class="agoda-tax-label">Đã bao gồm thuế & phí</span>
                        </div>
                        
                        <div>
                            @if($isSoldOut)
                                <button class="btn-agoda-book-card btn-sold" type="button">Hết phòng</button>
                            @else
                                <button class="btn-agoda-book-card" type="button">
                                    Chọn phòng &rarr;
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 60px 20px; background: #fff; border-radius: 16px; border: 1px dashed #cbd5e1;">
                <div style="font-size: 40px; margin-bottom: 12px;">🏨</div>
                <h3 style="font-size: 18px; color: #1e293b; font-weight: 700; margin-bottom: 8px;">Không tìm thấy phòng phù hợp</h3>
                <p style="color: #64748b; font-size: 14px; margin-bottom: 16px;">Vui lòng thử chọn lại ngày khác hoặc điều chỉnh các tiêu chí tìm kiếm của bạn.</p>
                <a href="/" style="display: inline-block; background: #1a365d; color: #fff; padding: 10px 20px; border-radius: 8px; font-weight: 600; text-decoration: none; font-size: 14px;">Xem toàn bộ phòng</a>
            </div>
            @endforelse
        </div>

        <div id="rooms-load-more-wrap" class="rooms-load-more-wrap" style="{{ $roomTypes->count() > 12 ? '' : 'display: none;' }}">
            <button type="button" id="btnShowMoreRooms" class="btn-liquid-more-rooms" onclick="showMoreRooms()">
                <span>XEM THÊM PHÒNG</span>
                <span id="moreRoomsRemainingBadge" class="more-rooms-count-pill">Còn {{ max(0, $roomTypes->count() - 12) }} phòng</span>
                <i class="fa-solid fa-circle-arrow-right" style="font-size: 16px;"></i>
            </button>
        </div>
    </section>

    <script>
        function formatCurrency(input) {
            let value = input.value.replace(/\D/g, '');
            if (value !== '') {
                input.value = new Intl.NumberFormat('vi-VN').format(value);
            } else {
                input.value = '';
            }
        }

        function parseDateCustom(str) {
            if (!str) return null;
            str = str.trim();
            const partsVN = str.match(/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/);
            if (partsVN) {
                return new Date(parseInt(partsVN[3], 10), parseInt(partsVN[2], 10) - 1, parseInt(partsVN[1], 10));
            }
            const partsISO = str.match(/^(\d{4})-(\d{1,2})-(\d{1,2})$/);
            if (partsISO) {
                return new Date(parseInt(partsISO[1], 10), parseInt(partsISO[2], 10) - 1, parseInt(partsISO[3], 10));
            }
            const d = new Date(str);
            return isNaN(d.getTime()) ? null : d;
        }

        // Tự động tính số đêm lưu trú khi chọn ngày
        function updateNightCount() {
            const checkIn = document.getElementById('check_in_input');
            const checkOut = document.getElementById('check_out_input');
            const badge = document.getElementById('night_count_badge');
            if (!checkIn || !checkOut || !badge) return;

            if (checkIn.value && checkOut.value) {
                const d1 = parseDateCustom(checkIn.value);
                const d2 = parseDateCustom(checkOut.value);
                if (d1 && d2) {
                    const diffTime = d2 - d1;
                    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                    if (diffDays > 0) {
                        badge.textContent = diffDays + ' đêm';
                    } else {
                        badge.textContent = '1 đêm';
                    }
                    return;
                }
            }
            badge.textContent = '🌙 Đêm';
        }

        // Xử lý Custom Dropdowns bo tròn
        function toggleCustomDropdown(id, event) {
            if (event) event.stopPropagation();
            const target = document.getElementById(id);
            if (!target) return;
            const isOpen = target.classList.contains('show');
            
            document.querySelectorAll('.custom-dropdown-menu').forEach(m => m.classList.remove('show'));
            if (!isOpen) {
                target.classList.add('show');
            }
        }

        function selectOption(fieldName, value, label) {
            const hiddenInput = document.getElementById(fieldName + '_hidden_input');
            const labelText = document.getElementById(fieldName + '-val-text');
            if (hiddenInput) hiddenInput.value = value;
            if (labelText) labelText.textContent = label;

            const menu = document.getElementById(fieldName + '-dropdown');
            if (menu) {
                menu.querySelectorAll('.custom-dropdown-item').forEach(item => {
                    item.classList.remove('active');
                });
                if (window.event && window.event.target) {
                    window.event.target.classList.add('active');
                }
                menu.classList.remove('show');
            }
        }

        // Tự động đóng khi click ra ngoài
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.custom-select-wrapper')) {
                document.querySelectorAll('.custom-dropdown-menu').forEach(m => m.classList.remove('show'));
            }
        });

        let activeVoucherFilter = 'ALL';
        let visibleRoomsLimit = 12;

        function applyRoomsVisibility(animateNewOnly = false) {
            const cards = document.querySelectorAll('.agoda-hotel-card');
            let matchingTotal = 0;
            let shownCount = 0;

            cards.forEach(card => {
                const cardVoucher = (card.getAttribute('data-voucher') || '').toUpperCase();
                const isMatch = activeVoucherFilter === 'ALL' || cardVoucher === activeVoucherFilter;

                if (!isMatch) {
                    card.style.display = 'none';
                    return;
                }

                matchingTotal++;
                if (matchingTotal <= visibleRoomsLimit) {
                    const wasHidden = card.style.display === 'none';
                    card.style.display = 'flex';
                    if (!animateNewOnly || wasHidden) {
                        card.style.animation = 'fadeInCard 0.35s ease forwards';
                    }
                    shownCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            const wrap = document.getElementById('rooms-load-more-wrap');
            const badge = document.getElementById('moreRoomsRemainingBadge');
            const remaining = Math.max(0, matchingTotal - shownCount);
            if (wrap) {
                wrap.style.display = remaining > 0 ? 'flex' : 'none';
            }
            if (badge) {
                badge.textContent = 'Còn ' + remaining + ' phòng';
            }

            return matchingTotal;
        }

        function showMoreRooms() {
            visibleRoomsLimit += 12;
            applyRoomsVisibility(true);
        }

        // BỘ LỌC VOUCHER THÔNG MINH
        function filterVoucher(voucherCode, shouldScroll = true) {
            voucherCode = (voucherCode || 'ALL').toUpperCase();
            activeVoucherFilter = voucherCode;
            visibleRoomsLimit = 12;

            // 1. Cập nhật trạng thái Active trên các Tabs
            document.querySelectorAll('.voucher-tab-btn').forEach(btn => btn.classList.remove('active'));
            const activeTab = document.getElementById('tab-voucher-' + voucherCode);
            if (activeTab) activeTab.classList.add('active');

            // 2. Ẩn/Hiện thẻ phòng tương ứng kèm phân trang Xem thêm phòng
            const visibleCount = applyRoomsVisibility(false);

            // 3. Cập nhật Banner thông báo nổi
            const banner = document.getElementById('voucher-active-banner');
            const voucherMeta = {
                'SUMMER20': {
                    title: 'Ưu Đãi Nghỉ Dưỡng Dài Ngày (Giảm 20%)',
                    tag: 'MÃ: SUMMER20',
                    icon: '☀️',
                    desc: 'Đang áp dụng cho đúng <strong>4 khách sạn cao cấp</strong> hàng đầu. Đặt từ 3 đêm nhận giảm 20% + cocktail và buffet sáng.',
                    bg: '#eff6ff',
                    border: '#93c5fd',
                    color: '#1e40af',
                    tagBg: '#dbeafe',
                    tagColor: '#1e3a8a',
                    tagBorder: '#93c5fd',
                    iconBg: '#dbeafe'
                },
                'SWEETLOVE': {
                    title: 'Sweet Romance Getaway (Gói Lãng Mạn Cặp Đôi)',
                    tag: 'MÃ: SWEETLOVE',
                    icon: '💖',
                    desc: 'Đang áp dụng cho đúng <strong>4 khách sạn & phòng Suite trăng mật</strong> sang trọng bậc nhất. Tặng set trà chiều, hoa tươi, vang hảo hạng và massage 45 phút.',
                    bg: '#fdf2f8',
                    border: '#f472b6',
                    color: '#9d174d',
                    tagBg: '#fce7f3',
                    tagColor: '#831843',
                    tagBorder: '#f472b6',
                    iconBg: '#fce7f3'
                },
                'EARLYBIRD': {
                    title: 'Đặt Sớm Giá Tốt Nhất (Giảm 15% Early Bird)',
                    tag: 'MÃ: EARLYBIRD',
                    icon: '🐦',
                    desc: 'Đang áp dụng cho đúng <strong>4 khách sạn di sản & phố cổ</strong> trung tâm. Đặt trước 15 ngày nhận giảm 15% + xe đưa đón sân bay miễn phí.',
                    bg: '#ecfdf5',
                    border: '#6ee7b7',
                    color: '#065f46',
                    tagBg: '#d1fae5',
                    tagColor: '#064e3b',
                    tagBorder: '#6ee7b7',
                    iconBg: '#d1fae5'
                }
            };

            if (banner) {
                if (voucherCode !== 'ALL' && voucherMeta[voucherCode]) {
                    const meta = voucherMeta[voucherCode];
                    banner.style.display = 'flex';
                    banner.style.background = meta.bg;
                    banner.style.border = `1.5px solid ${meta.border}`;
                    banner.style.color = meta.color;
                    
                    const iconEl = document.getElementById('voucher-banner-icon');
                    if (iconEl) {
                        iconEl.textContent = meta.icon;
                        iconEl.style.background = meta.iconBg;
                    }
                    
                    const tagEl = document.getElementById('voucher-banner-tag');
                    if (tagEl) {
                        tagEl.textContent = meta.tag;
                        tagEl.style.background = meta.tagBg;
                        tagEl.style.color = meta.tagColor;
                        tagEl.style.borderColor = meta.tagBorder;
                    }
                    
                    const titleEl = document.getElementById('voucher-banner-title');
                    if (titleEl) titleEl.textContent = meta.title;

                    const descEl = document.getElementById('voucher-banner-desc');
                    if (descEl) descEl.innerHTML = meta.desc.replace('{count}', visibleCount);
                } else {
                    banner.style.display = 'none';
                }
            }

            // 4. Cập nhật URL tham số mà không reload trang
            try {
                const url = new URL(window.location);
                if (voucherCode !== 'ALL') {
                    url.searchParams.set('voucher', voucherCode);
                } else {
                    url.searchParams.delete('voucher');
                }
                window.history.replaceState({}, '', url);
            } catch(e) {}

            // 5. Cuộn mượt xuống phần danh sách phòng
            if (shouldScroll) {
                const roomsSection = document.getElementById('rooms-section');
                if (roomsSection) {
                    roomsSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
        }

        // Tự động đếm số lượng phòng theo từng loại voucher trong DOM
        function updateTabCounts() {
            const cards = document.querySelectorAll('.agoda-hotel-card');
            let summer = 0, sweet = 0, early = 0;
            cards.forEach(card => {
                const v = (card.getAttribute('data-voucher') || '').toUpperCase();
                if (v === 'SUMMER20') summer++;
                else if (v === 'SWEETLOVE') sweet++;
                else if (v === 'EARLYBIRD') early++;
            });
            const bAll = document.getElementById('badge-count-all');
            if (bAll) bAll.textContent = cards.length;
            const bSummer = document.getElementById('badge-count-summer');
            if (bSummer) bSummer.textContent = summer + ' phòng';
            const bSweet = document.getElementById('badge-count-sweet');
            if (bSweet) bSweet.textContent = sweet + ' phòng';
            const bEarly = document.getElementById('badge-count-early');
            if (bEarly) bEarly.textContent = early + ' phòng';
        }

        // Tự động cuộn mượt xuống phần danh sách phòng khi có tìm kiếm hoặc voucher
        document.addEventListener("DOMContentLoaded", function() {
            if (typeof flatpickr !== 'undefined') {
                const fpHomeIn = flatpickr("#check_in_input", {
                    dateFormat: "d/m/Y",
                    locale: "vn",
                    minDate: "today",
                    allowInput: true,
                    onChange: function(selectedDates) {
                        if (selectedDates && selectedDates[0]) {
                            const minOut = new Date(selectedDates[0]);
                            minOut.setDate(minOut.getDate() + 1);
                            if (fpHomeOut) {
                                fpHomeOut.set('minDate', minOut);
                            }
                            updateNightCount();
                        }
                    }
                });

                const fpHomeOut = flatpickr("#check_out_input", {
                    dateFormat: "d/m/Y",
                    locale: "vn",
                    minDate: "today",
                    allowInput: true,
                    onChange: function() {
                        updateNightCount();
                    }
                });
            }

            updateNightCount();
            updateTabCounts();
            applyRoomsVisibility(false);

            // Kiểm tra voucher từ URL hoặc từ controller
            const urlParams = new URLSearchParams(window.location.search);
            const voucherParam = urlParams.get('voucher') || "{{ $activeVoucher ?? '' }}";
            if (voucherParam && ['SUMMER20', 'SWEETLOVE', 'EARLYBIRD'].includes(voucherParam.toUpperCase())) {
                setTimeout(function() {
                    filterVoucher(voucherParam, true);
                }, 150);
            } else if (window.location.search && window.location.search.length > 1) {
                const roomsSec = document.getElementById('rooms-section');
                if (roomsSec) {
                    setTimeout(function() {
                        roomsSec.scrollIntoView({ behavior: 'smooth' });
                    }, 200);
                }
            }
            // Khởi tạo trạng thái xem thử Thẻ Tối
            const savedCardsTheme = localStorage.getItem('ql_dpks_cards_theme');
            if (savedCardsTheme === 'dark') {
                const section = document.getElementById('rooms-section');
                if (section) section.classList.add('dark-cards-active');
                document.documentElement.classList.add('ks3m-site-dark');
                const btn = document.getElementById('btnToggleDarkCards');
                const icon = document.getElementById('themeToggleIcon');
                if (btn) {
                    btn.classList.add('active');
                    btn.setAttribute('title', 'Chuyển về Thẻ Sáng');
                }
                if (icon) {
                    icon.textContent = '☀️';
                }
            }
        });

        // HÀM CHUYỂN ĐỔI CHẾ ĐỘ THẺ TỐI (ANIMATION MƯỢT MÀ)
        function toggleDarkCardTheme() {
            const section = document.getElementById('rooms-section');
            const btn = document.getElementById('btnToggleDarkCards');
            const icon = document.getElementById('themeToggleIcon');
            if (!section) return;

            const isDark = section.classList.toggle('dark-cards-active');
            document.documentElement.classList.toggle('ks3m-site-dark', isDark);
            localStorage.setItem('ql_dpks_cards_theme', isDark ? 'dark' : 'light');

            // Kích hoạt hiệu ứng xoay nảy mượt mà cho icon (Spin & bounce animation)
            if (icon) {
                icon.classList.remove('theme-spin-animate');
                // Force reflow để có thể kích hoạt lại animation nhiều lần liên tiếp
                void icon.offsetWidth;
                icon.classList.add('theme-spin-animate');
                setTimeout(function() {
                    icon.textContent = isDark ? '☀️' : '🌙';
                }, 140);
            }

            if (btn) {
                if (isDark) {
                    btn.classList.add('active');
                    btn.setAttribute('title', 'Chuyển về Thẻ Sáng');
                } else {
                    btn.classList.remove('active');
                    btn.setAttribute('title', 'Chuyển sang Thẻ Tối');
                }
            }

            window.dispatchEvent(new CustomEvent('ks3m-theme-changed', { detail: { dark: isDark } }));
        }

        // DIOR / CHANEL EDITORIAL HERO SLIDESHOW (10 GIÂY / ẢNH)
        (function initHeroCoutureSlideshow() {
            const slides = Array.from(document.querySelectorAll('#hero-slideshow .hero-slide'));
            const bars = Array.from(document.querySelectorAll('#hero-couture-bars .hero-couture-bar'));
            const indexEl = document.getElementById('hero-couture-index');
            const labelEl = document.getElementById('hero-couture-label');
            const captionEl = document.getElementById('hero-couture-caption');
            if (slides.length <= 1) return;

            const INTERVAL_MS = 10000;
            let currentIdx = 0;
            let timerId = null;

            function preloadSlide(idx) {
                const target = slides[idx];
                if (!target) return;
                const bg = target.style.backgroundImage || '';
                const match = bg.match(/url\(['"]?(.*?)['"]?\)/i);
                if (match && match[1]) {
                    const img = new Image();
                    img.src = match[1];
                }
            }

            function renderSlide(nextIdx) {
                const total = slides.length;
                const normalizedIdx = ((nextIdx % total) + total) % total;

                slides.forEach((slide, i) => {
                    slide.classList.remove('is-prev');
                    if (i === currentIdx && i !== normalizedIdx) {
                        slide.classList.add('is-prev');
                    }
                    slide.classList.remove('is-active');
                });

                const targetSlide = slides[normalizedIdx];
                if (targetSlide) {
                    void targetSlide.offsetWidth;
                    targetSlide.classList.add('is-active');
                }

                bars.forEach((bar, i) => {
                    bar.classList.remove('is-active', 'is-completed');
                    if (i < normalizedIdx) {
                        bar.classList.add('is-completed');
                    } else if (i === normalizedIdx) {
                        void bar.offsetWidth;
                        bar.classList.add('is-active');
                    }
                });

                if (captionEl && indexEl && labelEl) {
                    captionEl.style.opacity = '0.25';
                    setTimeout(() => {
                        const pad = (n) => String(n).padStart(2, '0');
                        indexEl.textContent = `${pad(normalizedIdx + 1)} / ${pad(total)}`;
                        labelEl.textContent = targetSlide?.dataset.slideLabel || '';
                        captionEl.style.opacity = '1';
                    }, 220);
                }

                currentIdx = normalizedIdx;
                preloadSlide((currentIdx + 1) % total);
            }

            function scheduleNext() {
                if (timerId) clearInterval(timerId);
                timerId = setInterval(() => {
                    renderSlide(currentIdx + 1);
                }, INTERVAL_MS);
            }

            window.heroCoutureGoTo = function(idx) {
                renderSlide(idx);
                scheduleNext();
            };

            window.heroCoutureStep = function(delta) {
                renderSlide(currentIdx + delta);
                scheduleNext();
            };

            preloadSlide(1);
            scheduleNext();
        })();
    </script>
    
    @include('components.footer')
    @include('components.chatbot-bubble')
</body>
</html>

