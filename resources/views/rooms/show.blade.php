<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $roomType->name ?? 'Chi tiết phòng' }} - Khách sạn 3 miền</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <!-- Flatpickr (Lịch chọn ngày dd/mm/yyyy chuẩn Tiếng Việt) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/airbnb.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/vn.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .detail-header { background-color: #1a365d; padding: 20px 0; }
        .detail-header .logo { color: #fff; text-align: center; display: block; font-size: 24px; font-family: 'Playfair Display', serif; font-weight: 700; text-decoration: none; }
        .container { max-width: 1200px; margin: 40px auto; padding: 0 24px; font-family: 'Montserrat', sans-serif; }
        
        .room-title { font-size: 32px; color: #1a365d; margin-bottom: 8px; font-family: 'Playfair Display', serif; }
        .room-meta { display: flex; gap: 20px; color: #666; margin-bottom: 24px; font-size: 15px; align-items: center; }
        .badge { background: #e0f2fe; color: #0284c7; padding: 4px 12px; border-radius: 20px; font-weight: 500; }
        
        .room-gallery { display: grid; grid-template-columns: 1fr; gap: 16px; margin-bottom: 40px; border-radius: 16px; overflow: hidden; height: 500px; }
        .main-img { width: 100%; height: 100%; object-fit: cover; }
        
        .content-grid { display: grid; grid-template-columns: 1.45fr 1fr; gap: 32px; align-items: start; }
        @media (max-width: 960px) {
            .content-grid { grid-template-columns: 1fr; }
        }
        
        .room-description h3 { font-size: 20px; color: #1a365d; margin-bottom: 12px; font-family: 'Playfair Display', serif; }
        .room-description p { color: #475569; line-height: 1.65; margin-bottom: 20px; font-size: 14.5px; }
        
        .benefits-list { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 24px; }
        .benefit-tag { background: #f8fafc; color: #1e293b; padding: 7px 14px; border-radius: 8px; font-size: 13px; font-weight: 600; border: 1px solid #e2e8f0; display: inline-flex; align-items: center; gap: 6px; }
        
        /* Modern Compact Booking Card */
        .booking-card { 
            background: #ffffff; 
            padding: 20px; 
            border-radius: 16px; 
            border: 1px solid #e2e8f0; 
            box-shadow: 0 10px 30px -10px rgba(15, 23, 42, 0.08); 
            position: sticky; 
            top: 24px; 
        }
        
        /* Segmented 2x2 Pills for Rent Options */
        .rent-segmented-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            margin-bottom: 12px;
        }
        .rent-pill {
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            padding: 8px 10px;
            cursor: pointer;
            transition: all 0.2s ease;
            background: #f8fafc;
            display: flex;
            flex-direction: column;
            position: relative;
        }
        .rent-pill:hover {
            border-color: #cbd5e1;
            background: #f1f5f9;
        }
        .rent-pill:has(input:checked), .rent-pill.active {
            border-color: #1e3a8a;
            background: #eff6ff;
            box-shadow: 0 0 0 1px #1e3a8a;
        }
        .rent-pill input[type="radio"] {
            position: absolute;
            top: 8px;
            right: 8px;
            accent-color: #1e3a8a;
            margin: 0;
            cursor: pointer;
        }
        .pill-name {
            font-size: 12px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .rent-pill:has(input:checked) .pill-name {
            color: #1e3a8a;
        }
        .pill-val {
            font-size: 14px;
            font-weight: 800;
            color: #0f172a;
            margin-top: 2px;
        }
        .rent-pill:has(input:checked) .pill-val {
            color: #1d4ed8;
        }
        
        .compact-input {
            width: 100%;
            padding: 10px 12px;
            border: 1.5px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
            font-family: 'Montserrat', sans-serif;
            color: #1e293b;
            outline: none;
            transition: all 0.2s ease;
            box-sizing: border-box;
            background: #ffffff;
        }
        .compact-input:focus {
            border-color: #1e3a8a;
            box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.08);
        }

        /* Lịch Flatpickr chuẩn Tiếng Việt & Khách sạn */
        .flatpickr-calendar {
            font-family: 'Montserrat', sans-serif !important;
            border-radius: 14px !important;
            box-shadow: 0 15px 40px rgba(15, 23, 42, 0.2) !important;
            border: 1.5px solid #cbd5e1 !important;
            overflow: hidden !important;
        }
        .flatpickr-months {
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%) !important;
            color: #ffffff !important;
            padding: 4px 0 !important;
        }
        .flatpickr-current-month, .flatpickr-monthDropdown-months, .flatpickr-month {
            color: #ffffff !important;
            fill: #ffffff !important;
        }
        .flatpickr-prev-month, .flatpickr-next-month {
            color: #ffffff !important;
            fill: #ffffff !important;
        }
        .flatpickr-day.selected, .flatpickr-day.startRange, .flatpickr-day.endRange {
            background: #1e3a8a !important;
            border-color: #1e3a8a !important;
            color: #ffffff !important;
            font-weight: 700 !important;
        }
        .flatpickr-day.today {
            border-color: #d97706 !important;
        }
        .flatpickr-day.today:hover {
            background: #fef3c7 !important;
            color: #92400e !important;
        }
        
        .btn-confirm-book { 
            width: 100%; 
            padding: 12px 18px; 
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%); 
            color: #fff; 
            border: none; 
            border-radius: 10px; 
            font-size: 14.5px; 
            font-weight: 700; 
            cursor: pointer; 
            transition: all 0.25s ease; 
            margin-top: 6px; 
            box-shadow: 0 4px 14px rgba(30, 58, 138, 0.25);
            font-family: 'Montserrat', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .btn-confirm-book:hover { 
            background: linear-gradient(135deg, #2563eb 0%, #1e3a8a 100%);
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(30, 58, 138, 0.35);
        }
        
        .btn-consult { 
            width: 100%; 
            padding: 9px 14px; 
            background: transparent; 
            color: #475569; 
            border: 1px dashed #cbd5e1; 
            border-radius: 8px; 
            font-size: 12.5px; 
            font-weight: 600; 
            cursor: pointer; 
            transition: 0.2s; 
            margin-top: 8px;
            font-family: 'Montserrat', sans-serif;
        }
        .btn-consult:hover { 
            background: #f8fafc; 
            color: #1e3a8a;
            border-color: #94a3b8;
        }

        /* Amenities Grid for Left Column */
        .amenities-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 24px;
        }
        @media (max-width: 640px) {
            .amenities-grid { grid-template-columns: 1fr; }
        }
        .amenity-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 10px 12px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            transition: all 0.2s ease;
        }
        .amenity-card:hover {
            border-color: #cbd5e1;
            box-shadow: 0 4px 12px rgba(0,0,0,0.04);
            transform: translateY(-1px);
        }
        .amenity-icon {
            font-size: 18px;
            line-height: 1;
        }
        .amenity-title {
            font-size: 13px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 2px;
        }
        .amenity-desc {
            font-size: 11.5px;
            color: #64748b;
            line-height: 1.35;
        }

        /* Policy Card */
        .policy-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px 18px;
            margin-bottom: 24px;
        }
        .policy-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-top: 8px;
        }
        @media (max-width: 640px) {
            .policy-grid { grid-template-columns: 1fr; }
        }
        .policy-item {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            font-size: 12.5px;
            color: #334155;
            line-height: 1.4;
        }

        /* Modern Reviews & Rating Component */
        .reviews-summary-card {
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
            color: #ffffff;
            border-radius: 14px;
            padding: 18px 20px;
            margin-bottom: 14px;
            box-shadow: 0 4px 16px rgba(30, 58, 138, 0.15);
        }
        .rating-breakdown-row {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 11.5px;
            margin-bottom: 3px;
        }
        .rating-bar-bg {
            flex: 1;
            height: 6px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 4px;
            overflow: hidden;
        }
        .rating-bar-fill {
            height: 100%;
            background: #fbbf24;
            border-radius: 4px;
            transition: width 0.4s ease;
        }
        .btn-write-review {
            background: #ffffff;
            color: #1e3a8a;
            border: none;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.12);
            font-family: 'Montserrat', sans-serif;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-write-review:hover {
            background: #eff6ff;
            transform: translateY(-1px);
        }
        .review-form-card {
            background: #ffffff;
            border: 1.5px solid #bfdbfe;
            border-radius: 14px;
            padding: 18px 20px;
            margin-bottom: 16px;
            box-shadow: 0 6px 20px -6px rgba(30, 58, 138, 0.12);
            animation: fadeInReview 0.3s ease;
        }
        @keyframes fadeInReview {
            from { opacity: 0; transform: translateY(-8px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .star-picker {
            display: inline-flex;
            gap: 6px;
            cursor: pointer;
            user-select: none;
            margin-bottom: 6px;
        }
        .star-picker .star-item {
            font-size: 26px;
            color: #d1d5db;
            transition: all 0.15s ease;
        }
        .star-picker .star-item.active {
            color: #f59e0b;
        }
        .star-picker .star-item:hover {
            transform: scale(1.15);
        }
        .trip-type-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 12px;
        }
        .trip-type-pill {
            cursor: pointer;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #475569;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            transition: all 0.15s ease;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .trip-type-pill:hover, .trip-type-pill.active {
            border-color: #1e3a8a;
            background: #eff6ff;
            color: #1e3a8a;
            font-weight: 600;
        }
        .trip-type-pill input[type="radio"] {
            display: none;
        }
        .review-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 12px;
            transition: all 0.2s ease;
        }
        .review-card:hover {
            border-color: #cbd5e1;
            box-shadow: 0 4px 12px rgba(0,0,0,0.04);
        }
        .helpful-btn {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #64748b;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 11px;
            cursor: pointer;
            transition: 0.15s;
            font-family: 'Montserrat', sans-serif;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .helpful-btn:hover, .helpful-btn.liked {
            background: #eff6ff;
            color: #1e3a8a;
            border-color: #bfdbfe;
        }

        /* NÚT CHUYỂN ĐỔI CHẾ ĐỘ SÁNG / TỐI (ĐỒNG BỘ TRANG CHỦ) */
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
            transform: translateY(-2px) scale(1.08);
        }
        .theme-toggle-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            line-height: 1;
        }
        .theme-spin-animate {
            animation: themeSpin 0.45s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
        }
        @keyframes themeSpin {
            0% { transform: rotate(0deg) scale(0.4); opacity: 0.2; }
            50% { transform: rotate(180deg) scale(1.3); }
            100% { transform: rotate(360deg) scale(1); opacity: 1; }
        }

        /* CHẾ ĐỘ NỀN TỐI CHO TRANG CHI TIẾT PHÒNG */
        body {
            transition: background-color 0.3s ease, color 0.3s ease;
        }
        body.room-dark-active {
            background-color: #0b1324 !important;
            color: #e2e8f0 !important;
        }
        body.room-dark-active .detail-header {
            background-color: #09172e;
            border-bottom: 1px solid rgba(251, 191, 36, 0.2);
        }
        body.room-dark-active .room-title {
            color: #f8fafc !important;
        }
        body.room-dark-active .room-meta {
            color: #cbd5e1 !important;
        }
        body.room-dark-active .badge {
            background: rgba(37, 99, 235, 0.28);
            color: #93c5fd;
            border: 1px solid rgba(96, 165, 250, 0.35);
        }
        body.room-dark-active .about-room-card,
        body.room-dark-active .booking-card,
        body.room-dark-active .amenity-card,
        body.room-dark-active .policy-card,
        body.room-dark-active .content-card,
        body.room-dark-active .review-form-card,
        body.room-dark-active .review-card {
            background: #111c33 !important;
            border-color: rgba(71, 85, 105, 0.65) !important;
            color: #e2e8f0 !important;
            box-shadow: 0 12px 30px rgba(2, 6, 23, 0.45) !important;
        }
        body.room-dark-active .room-description h3,
        body.room-dark-active .about-room-card h3,
        body.room-dark-active .policy-card > div:first-child,
        body.room-dark-active .section-heading,
        body.room-dark-active .amenity-title {
            color: #93c5fd !important;
        }
        body.room-dark-active .room-description p,
        body.room-dark-active .about-room-card p,
        body.room-dark-active .policy-item,
        body.room-dark-active .amenity-desc,
        body.room-dark-active .booking-card label {
            color: #cbd5e1 !important;
        }
        body.room-dark-active .benefit-tag,
        body.room-dark-active .trip-type-pill,
        body.room-dark-active .helpful-btn {
            background: #172542 !important;
            border-color: #334155 !important;
            color: #e2e8f0 !important;
        }
        body.room-dark-active .trip-type-pill.active,
        body.room-dark-active .trip-type-pill:hover,
        body.room-dark-active .helpful-btn:hover {
            background: #1e3a8a !important;
            border-color: #60a5fa !important;
            color: #ffffff !important;
        }
        body.room-dark-active .rent-pill {
            background: #172542 !important;
            border-color: #334155 !important;
        }
        body.room-dark-active .rent-pill:has(input:checked),
        body.room-dark-active .rent-pill.active {
            background: rgba(30, 58, 138, 0.55) !important;
            border-color: #60a5fa !important;
            box-shadow: 0 0 0 1px #60a5fa;
        }
        body.room-dark-active .pill-name {
            color: #94a3b8 !important;
        }
        body.room-dark-active .rent-pill:has(input:checked) .pill-name,
        body.room-dark-active .rent-pill:has(input:checked) .pill-val {
            color: #fcd34d !important;
        }
        body.room-dark-active .pill-val {
            color: #f8fafc !important;
        }
        body.room-dark-active .compact-input {
            background: #172542 !important;
            border-color: #334155 !important;
            color: #f8fafc !important;
        }
        body.room-dark-active .compact-input::placeholder {
            color: #94a3b8 !important;
        }
        body.room-dark-active .btn-consult {
            color: #cbd5e1 !important;
            border-color: #475569 !important;
        }
        body.room-dark-active .btn-consult:hover {
            background: #1e293b !important;
            color: #ffffff !important;
        }
        body.room-dark-active .physical-room-tile[data-available="1"] {
            background: rgba(6, 78, 59, 0.35) !important;
            border-color: rgba(16, 185, 129, 0.5) !important;
        }
        body.room-dark-active .physical-room-tile span,
        body.room-dark-active .physical-room-tile div {
            color: #e2e8f0 !important;
        }
        body.room-dark-active .booking-card [style*="background: #f8fafc"],
        body.room-dark-active .booking-card [style*="background: #eff6ff"],
        body.room-dark-active #stay-time-summary,
        body.room-dark-active #booking_price_summary {
            background: #172542 !important;
            border-color: #334155 !important;
            color: #e2e8f0 !important;
        }
        body.room-dark-active #booking_price_summary span,
        body.room-dark-active #stay-time-summary span {
            color: #cbd5e1 !important;
        }
        body.room-dark-active #summary_room_price,
        body.room-dark-active #summary_service_price {
            color: #f8fafc !important;
        }
        body.room-dark-active #summary_total_amount {
            color: #f87171 !important;
        }
        body.room-dark-active .booking-card [style*="color: #1e3a8a"],
        body.room-dark-active .review-card [style*="color: #1e3a8a"],
        body.room-dark-active .review-form-card [style*="color: #1e3a8a"] {
            color: #93c5fd !important;
        }
        body.room-dark-active .review-card [style*="color: #1e293b"],
        body.room-dark-active .review-card p {
            color: #f1f5f9 !important;
        }
    </style>
</head>
<body>
    @include('components.flash-notification')
    <header class="detail-header">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; padding: 0 24px;">
            <a href="/" class="logo" style="display: flex; align-items: center; text-decoration: none;" title="Khách Sạn 3 Miền">
                <img src="{{ asset('images/logo-ks3m-cropped.png') }}" alt="Khách Sạn 3 Miền" style="height: 60px; width: auto; object-fit: contain; filter: drop-shadow(0 2px 6px rgba(0,0,0,0.4));">
            </a>
            
            <nav style="display: flex; gap: 20px; align-items: center; white-space: nowrap;">
                <a href="/#explore-section" style="color: #fff; text-decoration: none; font-size: 14px; font-weight: 500; white-space: nowrap;">Khám phá</a>
                <a href="/#offers-section" style="color: #fff; text-decoration: none; font-size: 14px; font-weight: 500; white-space: nowrap;">Ưu đãi</a>
                <a href="/#rooms-section" style="color: #fff; text-decoration: none; font-size: 14px; font-weight: 500; white-space: nowrap;">Phòng &amp; Suites</a>
                @guest
                    <a href="{{ route('login') }}" style="color: #fef08a; text-decoration: none; font-size: 14px; font-weight: 600; white-space: nowrap;">Đặt chỗ của tôi</a>
                @endguest
            </nav>

            <div style="display: flex; gap: 10px; align-items: center; flex-shrink: 0;">
                @auth
                    <a href="{{ route('my.bookings') }}" style="background: rgba(255,255,255,0.14); border: 1px solid rgba(255,255,255,0.28); color: #fff; text-decoration: none; padding: 6px 12px; border-radius: 9999px; font-size: 12.5px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; white-space: nowrap;">
                        <i class="fa-solid fa-suitcase-rolling" style="color: #fde047;"></i>
                        <span>Đặt chỗ của tôi</span>
                    </a>
                    <x-member-account-menu variant="dark" />
                @else
                    <a href="{{ route('login') }}" style="color: #fff; text-decoration: none; border: 1px solid rgba(255,255,255,0.4); padding: 6px 12px; border-radius: 7px; font-size: 13px; white-space: nowrap;">Đăng nhập</a>
                    <a href="{{ route('register') }}" style="background: #eab308; color: #0f172a; text-decoration: none; padding: 6px 12px; border-radius: 7px; font-size: 13px; font-weight: 600; white-space: nowrap;">Đăng ký</a>
                @endauth

                <!-- NÚT CHUYỂN ĐỔI CHẾ ĐỘ SÁNG / TỐI -->
                <button type="button" id="btnToggleDarkCards" class="btn-theme-toggle" onclick="toggleRoomDetailTheme()"
                        title="Chuyển chế độ Nền Tối / Sáng"
                        aria-label="Chuyển chế độ Nền Tối / Sáng">
                    <span id="themeToggleIcon" class="theme-toggle-icon">🌙</span>
                </button>
            </div>
        </div>
    </header>

    <div class="container">
        <!-- Header -->
        <h1 class="room-title">{{ $roomType->name ?? 'Tên phòng chưa cập nhật' }}</h1>
        <div class="room-meta" style="flex-wrap: wrap; gap: 10px 18px;">
            <span class="badge"><i class="fa-solid fa-crown" style="margin-right: 4px;"></i>{{ $roomType->category ?? 'Tiêu chuẩn' }}</span>
            <span><i class="fa-solid fa-location-dot" style="color: #2563eb; margin-right: 4px;"></i>{{ $roomType->location ?? 'Đang cập nhật' }}</span>
            <span id="meta-rating-badge">
                @if(($totalReviews ?? 0) > 0)
                    <i class="fa-solid fa-star" style="color: #f59e0b; margin-right: 4px;"></i>{{ number_format((float) $avgRating, 1) }} ({{ $totalReviews }} đánh giá)
                @else
                    <i class="fa-regular fa-star" style="color: #94a3b8; margin-right: 4px;"></i>0.0 (Chưa có đánh giá)
                @endif
            </span>
            <span><i class="fa-solid fa-users" style="color: #475569; margin-right: 4px;"></i>Tối đa {{ $roomType->capacity ?? 2 }} khách</span>
            <span><i class="fa-solid fa-bed" style="color: #1e3a8a; margin-right: 4px;"></i>{{ $roomType->display_bed_type }}</span>
            <span><i class="fa-solid fa-maximize" style="color: #0284c7; margin-right: 4px;"></i>{{ $roomType->display_size }}</span>
            <span><i class="fa-solid fa-mountain-sun" style="color: #059669; margin-right: 4px;"></i>{{ $roomType->display_view }}</span>
        </div>

        @php
            $gallery = $roomType->gallery_images;
        @endphp

        <!-- BREADCRUMB THANH ĐIỀU HƯỚNG CHUẨN AGODA -->
        <div style="background: #0f172a; padding: 12px 18px; border-radius: 10px; display: flex; justify-content: space-between; align-items: center; margin: 16px 0 24px; font-size: 13px; color: #94a3b8; flex-wrap: wrap; gap: 10px;">
            <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                <a href="/" style="color: #cbd5e1; text-decoration: none;">Trang chủ</a> 
                <span style="color: #64748b;">&rsaquo;</span>
                <a href="/?location={{ urlencode('Việt Nam') }}" style="color: #cbd5e1; text-decoration: none;">Khách sạn Việt Nam (119.971)</a> 
                <span style="color: #64748b;">&rsaquo;</span>
                <a href="/?location={{ urlencode($roomType->location) }}" style="color: #cbd5e1; text-decoration: none;">Khách sạn {{ $roomType->location ?? 'TP. Hồ Chí Minh' }} (15.546)</a> 
                <span style="color: #64748b;">&rsaquo;</span>
                <span style="color: #ffffff; font-weight: 600;">Đặt phòng {{ $roomType->name }}</span>
            </div>
            <div style="display: flex; align-items: center; gap: 14px;">
                <a href="/?location={{ urlencode($roomType->location) }}" style="color: #60a5fa; font-weight: 600; text-decoration: none;" onmouseover="this.style.textDecoration='underline';" onmouseout="this.style.textDecoration='none';">
                    Xem tất cả 25.413 chỗ nghỉ &rarr;
                </a>
                <button type="button" onclick="openLightbox(0)" style="background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.25); color: #fff; padding: 5px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 6px;">
                    📷 Xem tất cả {{ count($gallery) }} ảnh
                </button>
            </div>
        </div>

        <!-- LUXURY 4-PHOTO MOSAIC GALLERY -->
        <style>
            .agoda-mosaic-gallery {
                display: grid;
                grid-template-columns: 1.4fr 1fr 1fr;
                grid-template-rows: 215px 215px;
                gap: 10px;
                margin-bottom: 36px;
                border-radius: 16px;
                overflow: hidden;
            }
            .mosaic-item {
                position: relative;
                overflow: hidden;
                cursor: pointer;
                background: #0f172a;
            }
            .mosaic-item img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: transform 0.4s ease, filter 0.3s ease;
                display: block;
            }
            .agoda-mosaic-gallery:hover .mosaic-item img {
                filter: brightness(0.88);
            }
            .mosaic-item:hover img {
                filter: brightness(1.05) !important;
                transform: scale(1.04);
            }
            .mosaic-main {
                grid-column: 1 / 2;
                grid-row: 1 / 3;
            }
            .mosaic-top-wide {
                grid-column: 2 / 4;
                grid-row: 1 / 2;
            }
            .mosaic-bottom-left {
                grid-column: 2 / 3;
                grid-row: 2 / 3;
            }
            .mosaic-bottom-right {
                grid-column: 3 / 4;
                grid-row: 2 / 3;
            }
            .mosaic-bottom-wide {
                grid-column: 2 / 4;
                grid-row: 2 / 3;
            }
            .btn-agoda-photos-badge {
                position: absolute;
                bottom: 16px;
                right: 16px;
                background: rgba(15, 23, 42, 0.85);
                backdrop-filter: blur(8px);
                color: #ffffff;
                border: 1px solid rgba(255, 255, 255, 0.25);
                padding: 8px 16px;
                border-radius: 20px;
                font-size: 13px;
                font-weight: 600;
                cursor: pointer;
                display: inline-flex;
                align-items: center;
                gap: 6px;
                transition: all 0.2s ease;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
                z-index: 5;
            }
            .btn-agoda-photos-badge:hover {
                background: #1e3a8a;
                transform: scale(1.04);
            }
            @media (max-width: 900px) {
                .agoda-mosaic-gallery {
                    grid-template-columns: 1fr 1fr;
                    grid-template-rows: auto;
                    height: auto;
                }
                .mosaic-main {
                    grid-column: 1 / 3;
                    height: 280px;
                }
                .mosaic-top-wide {
                    grid-column: 1 / 3;
                    height: 180px;
                }
                .mosaic-bottom-left, .mosaic-bottom-right {
                    grid-column: auto;
                    height: 150px;
                }
            }
        </style>

        <div class="agoda-mosaic-gallery">
            <!-- 1. Ảnh to chính bên trái (Phòng ngủ / Suite) -->
            @if(isset($gallery[0]))
                <div class="mosaic-item mosaic-main" onclick="openLightbox(0)">
                    <img src="{{ $gallery[0]['url'] }}" alt="{{ $gallery[0]['title'] ?? '' }}" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=1200&q=80';">
                    <button class="btn-agoda-photos-badge" type="button" onclick="event.stopPropagation(); openLightbox(0);">
                        <span>📷</span>
                        <span>Xem tất cả {{ count($gallery) }} ảnh</span>
                    </button>
                </div>
            @endif

            <!-- 2. Ảnh góc trên bên phải (Khu tiếp khách / View thoáng) -->
            @if(isset($gallery[1]))
                <div class="mosaic-item mosaic-top-wide" onclick="openLightbox(1)">
                    <img src="{{ $gallery[1]['url'] }}" alt="{{ $gallery[1]['title'] ?? '' }}" loading="lazy" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=800&q=80';">
                </div>
            @endif

            <!-- 3. Ảnh góc dưới bên phải (tràn đều toàn hàng nếu chỉ có 3 ảnh) -->
            @if(isset($gallery[2]))
                <div class="mosaic-item {{ count($gallery) === 3 ? 'mosaic-bottom-wide' : 'mosaic-bottom-left' }}" onclick="openLightbox(2)">
                    <img src="{{ $gallery[2]['url'] }}" alt="{{ $gallery[2]['title'] ?? '' }}" loading="lazy" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=800&q=80';">
                </div>
            @endif

            <!-- 4. Ảnh góc dưới bên phải (Phòng tắm kính / Tiện nghi cao cấp) -->
            @if(isset($gallery[3]))
                <div class="mosaic-item mosaic-bottom-right" onclick="openLightbox(3)">
                    <img src="{{ $gallery[3]['url'] }}" alt="{{ $gallery[3]['title'] ?? '' }}" loading="lazy" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=800&q=80';">
                </div>
            @endif
        </div>

        <div class="content-grid">
            <!-- CỘT BÊN TRÁI: THÔNG TIN CHI TIẾT & TIỆN NGHI PHÒNG (ĐẦY ĐỦ, KHÔNG CÒN Ô TRỐNG) -->
            <div class="room-description">
                <!-- 1. Về căn phòng -->
                <div class="about-room-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px 22px; margin-bottom: 22px; box-shadow: 0 4px 16px rgba(0,0,0,0.02);">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; flex-wrap: wrap; gap: 8px;">
                        <h3 style="margin: 0; font-size: 19px; color: #1e3a8a; font-family: 'Playfair Display', serif;">
                            <i class="fa-solid fa-hotel" style="margin-right: 6px; color: #2563eb;"></i>Về căn phòng này
                        </h3>
                        <span style="background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; padding: 3px 10px; border-radius: 6px; font-size: 12px; font-weight: 700;">
                            <i class="fa-solid fa-crown" style="color: #d97706; margin-right: 4px;"></i>Tiêu chuẩn 5 sao
                        </span>
                    </div>
                    <p style="color: #475569; line-height: 1.65; font-size: 14px; margin-bottom: 16px;">
                        {{ $roomType->description ?? 'Không gian nghỉ dưỡng thanh lịch, trang bị đầy đủ tiện nghi cao cấp, giường nệm tiêu chuẩn khách sạn quốc tế mang lại trải nghiệm thư thái tuyệt đối.' }}
                    </p>
                    <div class="benefits-list" style="margin-bottom: 0;">
                        @foreach(array_slice($roomType->amenities_list, 0, 6) as $ben)
                            <div class="benefit-tag"><i class="fa-solid fa-circle-check" style="color: #16a34a;"></i> {{ $ben }}</div>
                        @endforeach
                    </div>
                </div>

                <!-- 2. Trang thiết bị & Tiện nghi phòng chi tiết từ CSDL -->
                <div style="margin-bottom: 22px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                        <h3 style="margin: 0; font-size: 18px; color: #1e3a8a; font-family: 'Playfair Display', serif;">
                            <i class="fa-solid fa-bell-concierge" style="margin-right: 6px; color: #2563eb;"></i>Tiện nghi & Trang thiết bị trong phòng
                        </h3>
                        <span style="font-size: 12px; color: #64748b; font-weight: 500;">{{ count($roomType->amenities_list) }} tiện ích tiêu chuẩn</span>
                    </div>
                    <div class="amenities-grid">
                        @foreach($roomType->amenities_list as $amenity)
                            @php
                                $lowerA = mb_strtolower($amenity);
                                $iconClass = 'fa-solid fa-wand-magic-sparkles';
                                if (str_contains($lowerA, 'wifi') || str_contains($lowerA, 'wi-fi') || str_contains($lowerA, 'mạng')) $iconClass = 'fa-solid fa-wifi';
                                elseif (str_contains($lowerA, 'giường') || str_contains($lowerA, 'king') || str_contains($lowerA, 'queen')) $iconClass = 'fa-solid fa-bed';
                                elseif (str_contains($lowerA, 'tắm') || str_contains($lowerA, 'bồn') || str_contains($lowerA, 'sen')) $iconClass = 'fa-solid fa-shower';
                                elseif (str_contains($lowerA, 'tv') || str_contains($lowerA, 'truyền hình') || str_contains($lowerA, 'netflix')) $iconClass = 'fa-solid fa-tv';
                                elseif (str_contains($lowerA, 'điều hòa') || str_contains($lowerA, 'lạnh') || str_contains($lowerA, 'khí')) $iconClass = 'fa-solid fa-snowflake';
                                elseif (str_contains($lowerA, 'cafe') || str_contains($lowerA, 'cà phê') || str_contains($lowerA, 'bar') || str_contains($lowerA, 'uống')) $iconClass = 'fa-solid fa-mug-hot';
                                elseif (str_contains($lowerA, 'sáng') || str_contains($lowerA, 'buffet') || str_contains($lowerA, 'ăn')) $iconClass = 'fa-solid fa-utensils';
                                elseif (str_contains($lowerA, 'ban công') || str_contains($lowerA, 'view') || str_contains($lowerA, 'cảnh')) $iconClass = 'fa-solid fa-mountain-sun';
                                elseif (str_contains($lowerA, 'hồ bơi') || str_contains($lowerA, 'bể bơi') || str_contains($lowerA, 'pool')) $iconClass = 'fa-solid fa-person-swimming';
                                elseif (str_contains($lowerA, 'spa') || str_contains($lowerA, 'massage')) $iconClass = 'fa-solid fa-spa';
                                elseif (str_contains($lowerA, 'xe') || str_contains($lowerA, 'sân bay') || str_contains($lowerA, 'đón')) $iconClass = 'fa-solid fa-car-side';
                                elseif (str_contains($lowerA, 'két') || str_contains($lowerA, 'an toàn') || str_contains($lowerA, 'khóa')) $iconClass = 'fa-solid fa-lock';
                                elseif (str_contains($lowerA, 'dọn') || str_contains($lowerA, 'vệ sinh') || str_contains($lowerA, 'giặt')) $iconClass = 'fa-solid fa-broom';
                                elseif (str_contains($lowerA, 'bàn') || str_contains($lowerA, 'việc') || str_contains($lowerA, 'ghế')) $iconClass = 'fa-solid fa-briefcase';
                                elseif (str_contains($lowerA, 'phòng') || str_contains($lowerA, '24/7')) $iconClass = 'fa-solid fa-bell-concierge';
                            @endphp
                            <div class="amenity-card">
                                <span class="amenity-icon" style="color: #1d4ed8;"><i class="{{ $iconClass }}"></i></span>
                                <div>
                                    <div class="amenity-title">{{ $amenity }}</div>
                                    <div class="amenity-desc">Trang bị chuẩn cao cấp sẵn sàng trong phòng</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- 3. Quy định lưu trú & Chính sách khách sạn -->
                <div class="policy-card">
                    <div style="font-size: 14.5px; font-weight: 700; color: #1e3a8a; display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
                        <i class="fa-solid fa-clipboard-list" style="color: #2563eb;"></i>
                        <span>Quy định lưu trú & Chính sách phòng</span>
                    </div>
                    <div class="policy-grid">
                        <div class="policy-item">
                            <i class="fa-solid fa-clock" style="color: #16a34a; margin-top: 3px;"></i>
                            <div>
                                <strong>Nhận phòng:</strong> Từ 14:00 (Check-in sớm tùy phòng trống)
                            </div>
                        </div>
                        <div class="policy-item">
                            <i class="fa-solid fa-clock-rotate-left" style="color: #2563eb; margin-top: 3px;"></i>
                            <div>
                                <strong>Trả phòng:</strong> Trước 12:00 trưa (Hỗ trợ check-out muộn)
                            </div>
                        </div>
                        <div class="policy-item">
                            <i class="fa-solid fa-shield-halved" style="color: #0284c7; margin-top: 3px;"></i>
                            <div>
                                <strong>Hủy phòng:</strong> Miễn phí hủy trước 24 giờ nhận phòng
                            </div>
                        </div>
                        <div class="policy-item">
                            <i class="fa-solid fa-child" style="color: #d97706; margin-top: 3px;"></i>
                            <div>
                                <strong>Trẻ em:</strong> Miễn phí 1 trẻ dưới 6 tuổi ngủ cùng bố mẹ
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3.5 XEM DANH SÁCH & SƠ ĐỒ SỐ PHÒNG TRONG KHÁCH SẠN -->
                @if(isset($physicalRoomsList) && $physicalRoomsList->count() > 0)
                    <div class="content-card" id="room-numbers-section">
                        <div class="section-heading" style="justify-content: space-between; flex-wrap: wrap;">
                            <span style="display: flex; align-items: center; gap: 8px;">
                                <i class="fa-solid fa-door-open" style="color: #2563eb;"></i> Danh sách số phòng trong khách sạn
                            </span>
                            <span style="font-size: 12px; font-weight: 700; color: #166534; background: #f0fdf4; border: 1px solid #bbf7d0; padding: 3px 10px; border-radius: 999px;">
                                Còn {{ $physicalRoomsList->where('is_available', true)->count() }} / {{ $physicalRoomsList->count() }} phòng trống
                            </span>
                        </div>
                        <p style="font-size: 13px; color: #64748b; margin-top: 0; margin-bottom: 12px;">
                            Quý khách có thể xem tình trạng từng số phòng thực tế bên dưới và bấm chọn trực tiếp số phòng còn trống để đặt:
                        </p>
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(165px, 1fr)); gap: 10px;">
                            @foreach($physicalRoomsList as $pRoom)
                                @php
                                    $cardBg = $pRoom['is_available'] ? '#f0fdf4' : ($pRoom['is_ooo'] ? '#fef2f2' : '#fffbeb');
                                    $cardBorder = $pRoom['is_available'] ? '#86efac' : ($pRoom['is_ooo'] ? '#fecaca' : '#fde68a');
                                    $badgeColor = $pRoom['is_available'] ? '#166534' : ($pRoom['is_ooo'] ? '#991b1b' : '#b45309');
                                    $dotIcon = $pRoom['is_available'] ? '🟢' : ($pRoom['is_ooo'] ? '🔴' : '🟡');
                                @endphp
                                <div class="physical-room-tile"
                                     data-room-id="{{ $pRoom['id'] }}"
                                     data-available="{{ $pRoom['is_available'] ? '1' : '0' }}"
                                     @if($pRoom['is_available']) onclick="selectPhysicalRoom({{ $pRoom['id'] }}, this)" @endif
                                     style="background: {{ $cardBg }}; border: 1.5px solid {{ $cardBorder }}; border-radius: 10px; padding: 10px 12px; transition: all 0.15s ease; {{ $pRoom['is_available'] ? 'cursor: pointer;' : 'opacity: 0.78; cursor: not-allowed;' }}">
                                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 4px;">
                                        <span style="font-weight: 800; font-size: 14px; color: #0f172a;">
                                            Phòng {{ $pRoom['room_number'] }}
                                        </span>
                                        <span style="font-size: 11px;">{{ $dotIcon }}</span>
                                    </div>
                                    <div style="font-size: 11.5px; color: #475569; margin-bottom: 3px;">
                                        📍 {{ $pRoom['floor'] }}
                                    </div>
                                    <div style="font-size: 11px; font-weight: 700; color: {{ $badgeColor }};">
                                        {{ $pRoom['status_label'] }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- 4. TÍNH NĂNG ĐÁNH GIÁ & NHẬN XÉT CỦA KHÁCH HÀNG (DYNAMIC REVIEWS & RATINGS) -->
                <div id="reviews-section" style="scroll-margin-top: 30px;">
                    @if(session('review_success'))
                        <div style="background: #ecfdf5; border: 1.5px solid #10b981; color: #065f46; padding: 12px 16px; border-radius: 12px; margin-bottom: 14px; font-weight: 600; font-size: 13.5px; display: flex; align-items: center; gap: 10px; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.15);">
                            <i class="fa-solid fa-circle-check" style="font-size: 20px; color: #10b981;"></i>
                            <span>{{ session('review_success') }}</span>
                        </div>
                    @endif

                    @if($errors->hasBag('default') && $errors->any())
                        <div style="background: #fef2f2; border: 1.5px solid #f87171; color: #991b1b; padding: 12px 16px; border-radius: 12px; margin-bottom: 14px; font-size: 13px; display: flex; gap: 10px;">
                            <i class="fa-solid fa-triangle-exclamation" style="font-size: 18px; color: #f87171; flex-shrink: 0; margin-top: 2px;"></i>
                            <div>
                                <strong>Có lỗi xảy ra khi gửi đánh giá:</strong>
                                <ul style="margin: 6px 0 0 18px; padding: 0;">
                                    @foreach($errors->all() as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    <!-- Thẻ Tổng quan đánh giá & Phân bổ số sao -->
                    @php
                        $realTotal = (int) ($totalReviews ?? count($reviews ?? []));
                        $realAvg = $realTotal > 0 ? (float) ($avgRating ?? 0) : 0.0;
                        $verdictLabel = \App\Models\RoomType::resolveRatingVerdict($realAvg, $realTotal);
                    @endphp
                    <div class="reviews-summary-card">
                        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-bottom: 14px;">
                            <div style="display: flex; align-items: center; gap: 14px;">
                                <div style="background: rgba(255,255,255,0.2); padding: 8px 14px; border-radius: 10px; font-size: 24px; font-weight: 800; font-family: 'Montserrat', sans-serif; letter-spacing: -0.5px;">
                                    <span id="avg-rating-number">{{ number_format($realAvg, 1) }}</span> <span style="font-size: 14px; font-weight: 500; opacity: 0.85;">/ 5.0</span>
                                </div>
                                <div>
                                    <div style="font-weight: 700; font-size: 16px; display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                                        <span id="avg-rating-verdict">{{ $verdictLabel }}</span>
                                        <span id="avg-stars-display" style="font-size: 13px;">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="{{ ($realTotal > 0 && $i <= round($realAvg)) ? 'fa-solid fa-star' : 'fa-regular fa-star' }}" style="color: {{ $realTotal > 0 ? '#fbbf24' : 'rgba(255,255,255,0.5)' }};"></i>
                                            @endfor
                                        </span>
                                    </div>
                                    <div style="font-size: 12px; opacity: 0.9; margin-top: 2px;">
                                        Dựa trên <span id="total-reviews-count">{{ $realTotal }}</span> đánh giá xác thực từ khách lưu trú
                                    </div>
                                    <div style="font-size: 11px; opacity: 0.85; margin-top: 3px; display: flex; align-items: center; gap: 5px; flex-wrap: wrap;">
                                        <i class="fa-solid fa-database" style="font-size: 10px;"></i>
                                        <span>Lưu trữ trong Database: bảng <code style="background: rgba(0,0,0,0.25); padding: 1px 4px; border-radius: 4px; font-family: monospace;">reviews</code></span>
                                        @if(Auth::check() && Auth::user()->isAdmin())
                                            <a href="{{ route('admin.reviews.index') }}" target="_blank" style="color: #fef08a; font-weight: 700; text-decoration: underline; margin-left: 4px;">
                                                [Quản lý CSDL &rarr;]
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn-write-review" onclick="toggleReviewForm()">
                                <i class="fa-solid fa-pen-to-square"></i>
                                <span id="btn-review-text">Viết đánh giá của bạn</span>
                            </button>
                        </div>

                        <!-- Thanh phân bố số sao -->
                        <div style="background: rgba(0,0,0,0.15); border-radius: 10px; padding: 10px 14px; border: 1px solid rgba(255,255,255,0.1);">
                            @php
                                $totalReviewsSafe = max(1, $realTotal);
                            @endphp
                            @foreach([5 => '5 sao', 4 => '4 sao', 3 => '3 sao', 2 => '2 sao', 1 => '1 sao'] as $star => $label)
                                @php
                                    $count = $ratingCounts[$star] ?? 0;
                                    $pct = $realTotal > 0 ? round(($count / $totalReviewsSafe) * 100) : 0;
                                @endphp
                                <div class="rating-breakdown-row">
                                    <span style="width: 42px; font-weight: 600; display: flex; align-items: center; gap: 3px;">
                                        {{ $star }}<i class="fa-solid fa-star" style="font-size: 9px; color: #fbbf24;"></i>
                                    </span>
                                    <div class="rating-bar-bg">
                                        <div id="rating-bar-{{ $star }}" class="rating-bar-fill" style="width: {{ $pct }}%;"></div>
                                    </div>
                                    <span id="rating-count-{{ $star }}" style="width: 32px; text-align: right; opacity: 0.85; font-size: 11px;">{{ $count }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Khung Soạn Đánh Giá Mới -->
                    <div id="review-form-card" class="review-form-card" style="display: block;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                            <div style="font-size: 15px; font-weight: 700; color: #1e3a8a; display: flex; align-items: center; gap: 8px;">
                                <i class="fa-solid fa-comment-dots" style="color: #2563eb; font-size: 17px;"></i>
                                <span>Chia sẻ trải nghiệm của bạn tại phòng này</span>
                            </div>
                            <button type="button" onclick="toggleReviewForm()" style="background: #f1f5f9; border: 1px solid #e2e8f0; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; color: #64748b;">
                                <i class="fa-solid fa-xmark" style="font-size: 13px;"></i>
                            </button>
                        </div>

                        <div id="review-ajax-alert" style="display: none; margin-bottom: 12px;"></div>

                        <form id="review-main-form" action="{{ route('reviews.store', $roomType->id) }}" method="POST">
                            @csrf

                            @auth
                                <div style="background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; padding: 8px 12px; border-radius: 8px; font-size: 11.5px; margin-bottom: 12px; display: flex; align-items: center; gap: 8px;">
                                    <i class="fa-solid fa-user-check" style="font-size: 13px; color: #16a34a;"></i>
                                    <span>Tài khoản xác thực: <strong>{{ Auth::user()->name }}</strong> ({{ Auth::user()->email }}) &bull; Bình luận sẽ được lưu và liên kết với <code>user_id</code> trong Database.</span>
                                </div>
                            @else
                                <div style="background: #eff6ff; border: 1px solid #bfdbfe; color: #1e40af; padding: 8px 12px; border-radius: 8px; font-size: 11.5px; margin-bottom: 12px; display: flex; align-items: center; justify-content: space-between; gap: 8px; flex-wrap: wrap;">
                                    <span style="display: flex; align-items: center; gap: 6px;">
                                        <i class="fa-solid fa-database" style="font-size: 12px; color: #3b82f6;"></i>
                                        <span>Bạn đang bình luận với tư cách khách. Đánh giá sẽ được lưu trực tiếp vào Database.</span>
                                    </span>
                                    <a href="{{ route('login') }}" style="color: #1e3a8a; font-weight: 700; text-decoration: underline; font-size: 11px;">
                                        Đăng nhập tài khoản &rarr;
                                    </a>
                                </div>
                            @endauth

                            <!-- Star Picker -->
                            <div style="margin-bottom: 14px;">
                                <label style="display: flex; align-items: center; gap: 6px; font-size: 11.5px; font-weight: 700; color: #475569; margin-bottom: 6px; text-transform: uppercase;">
                                    <i class="fa-solid fa-ranking-star" style="color: #f59e0b;"></i>
                                    Đánh giá điểm số của bạn *
                                </label>
                                <div class="star-picker" id="star-picker">
                                    <span class="star-item active" data-val="1"><i class="fa-solid fa-star"></i></span>
                                    <span class="star-item active" data-val="2"><i class="fa-solid fa-star"></i></span>
                                    <span class="star-item active" data-val="3"><i class="fa-solid fa-star"></i></span>
                                    <span class="star-item active" data-val="4"><i class="fa-solid fa-star"></i></span>
                                    <span class="star-item active" data-val="5"><i class="fa-solid fa-star"></i></span>
                                </div>
                                <input type="hidden" name="rating" id="review_rating_input" value="{{ old('rating', 5) }}">
                                <span id="star-label-text" style="font-size: 12px; font-weight: 600; color: #d97706; margin-left: 6px; display: inline-flex; align-items: center; gap: 4px;">
                                    <i class="fa-solid fa-face-grin-stars" style="font-size: 14px;"></i> 5 sao — Tuyệt vời!
                                </span>
                            </div>

                            <!-- Trip Type Selector -->
                            <div style="margin-bottom: 14px;">
                                <label style="display: flex; align-items: center; gap: 6px; font-size: 11.5px; font-weight: 700; color: #475569; margin-bottom: 8px; text-transform: uppercase;">
                                    <i class="fa-solid fa-route" style="color: #6366f1;"></i>
                                    Loại hình chuyến đi:
                                </label>
                                <div class="trip-type-grid">
                                    @php
                                        $selectedTrip = old('trip_type', 'Cặp đôi');
                                        $tripIcons = [
                                            'Cặp đôi'          => 'fa-solid fa-heart',
                                            'Gia đình'          => 'fa-solid fa-house-chimney-user',
                                            'Khách công tác'    => 'fa-solid fa-briefcase',
                                            'Nhóm bạn'          => 'fa-solid fa-user-group',
                                            'Du lịch một mình'  => 'fa-solid fa-person-hiking',
                                        ];
                                    @endphp
                                    @foreach($tripIcons as $val => $iconClass)
                                        <label class="trip-type-pill {{ $selectedTrip === $val ? 'active' : '' }}" onclick="selectTripType(this)">
                                            <input type="radio" name="trip_type" value="{{ $val }}" {{ $selectedTrip === $val ? 'checked' : '' }}>
                                            <i class="{{ $iconClass }}" style="font-size: 12px;"></i>
                                            <span>{{ $val }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <!-- 2 Cột Họ tên & Tiêu đề -->
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 10px;">
                                <div>
                                    <label style="display: flex; align-items: center; gap: 5px; font-size: 11px; font-weight: 700; color: #475569; margin-bottom: 4px; text-transform: uppercase;">
                                        <i class="fa-solid fa-user" style="color: #64748b;"></i> Họ và tên *
                                    </label>
                                    <input type="text" name="guest_name" id="review_guest_name" class="compact-input" value="{{ old('guest_name', Auth::user()->name ?? '') }}" placeholder="Ví dụ: Hoàng Minh..." required>
                                </div>
                                <div>
                                    <label style="display: flex; align-items: center; gap: 5px; font-size: 11px; font-weight: 700; color: #475569; margin-bottom: 4px; text-transform: uppercase;">
                                        <i class="fa-solid fa-heading" style="color: #64748b;"></i> Tiêu đề nhận xét
                                    </label>
                                    <input type="text" name="title" id="review_title" class="compact-input" value="{{ old('title') }}" placeholder="Phòng sạch, view biển cực đẹp...">
                                </div>
                            </div>

                            <!-- Nội dung nhận xét -->
                            <div style="margin-bottom: 14px;">
                                <label style="display: flex; align-items: center; gap: 5px; font-size: 11px; font-weight: 700; color: #475569; margin-bottom: 4px; text-transform: uppercase;">
                                    <i class="fa-solid fa-align-left" style="color: #64748b;"></i> Nội dung nhận xét *
                                </label>
                                <textarea name="comment" id="review_comment" class="compact-input" rows="3" placeholder="Chia sẻ cảm nhận chân thực của bạn về độ tiện nghi, giấc ngủ, phòng tắm, đồ ăn sáng và thái độ của nhân viên khách sạn..." required style="resize: vertical;">{{ old('comment') }}</textarea>
                            </div>

                            <div style="display: flex; justify-content: flex-end; gap: 8px;">
                                <button type="button" onclick="toggleReviewForm()" style="padding: 8px 16px; background: #f1f5f9; color: #64748b; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 12.5px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                                    <i class="fa-solid fa-chevron-up"></i> Thu gọn
                                </button>
                                <button type="submit" id="review-submit-btn" style="padding: 9px 24px; background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%); color: #ffffff; border: none; border-radius: 8px; font-size: 13.5px; font-weight: 700; cursor: pointer; box-shadow: 0 4px 12px rgba(30, 58, 138, 0.25); display: inline-flex; align-items: center; gap: 8px;">
                                    <i class="fa-solid fa-paper-plane"></i> Đăng đánh giá ngay
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Danh sách các bài đánh giá -->
                    <div class="reviews-list" id="reviews-list-container">
                        @forelse($reviews ?? [] as $rev)
                            @php
                                $initial = mb_substr($rev->guest_name ?? 'K', 0, 1, 'UTF-8');
                                $colors = [
                                    ['bg' => '#e0e7ff', 'text' => '#3730a3'],
                                    ['bg' => '#fce7f3', 'text' => '#9d174d'],
                                    ['bg' => '#dcfce7', 'text' => '#166534'],
                                    ['bg' => '#fef3c7', 'text' => '#92400e'],
                                    ['bg' => '#e0f2fe', 'text' => '#0369a1'],
                                ];
                                $color = $colors[abs(crc32($rev->guest_name ?? 'K')) % count($colors)];
                                $tripTypeIcons = [
                                    'Cặp đôi'         => 'fa-solid fa-heart',
                                    'Gia đình'         => 'fa-solid fa-house-chimney-user',
                                    'Khách công tác'   => 'fa-solid fa-briefcase',
                                    'Nhóm bạn'         => 'fa-solid fa-user-group',
                                    'Du lịch một mình' => 'fa-solid fa-person-hiking',
                                ];
                                $tripIcon = $tripTypeIcons[$rev->trip_type] ?? 'fa-solid fa-map-pin';
                            @endphp
                            <div class="review-card">
                                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px; flex-wrap: wrap; gap: 6px;">
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <div style="width: 36px; height: 36px; border-radius: 50%; background: {{ $color['bg'] }}; color: {{ $color['text'] }}; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; flex-shrink: 0;">
                                            {{ strtoupper($initial) }}
                                        </div>
                                        <div>
                                            <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                                                <span style="font-weight: 700; font-size: 13.5px; color: #1e293b;">{{ $rev->guest_name }}</span>
                                                @if($rev->is_verified)
                                                    <span style="background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; font-size: 10.5px; font-weight: 600; padding: 2px 7px; border-radius: 12px; display: inline-flex; align-items: center; gap: 4px;">
                                                        <i class="fa-solid fa-circle-check" style="font-size: 10px;"></i> Đã lưu trú
                                                    </span>
                                                @endif
                                                @if($rev->trip_type)
                                                    <span style="background: #f1f5f9; color: #475569; font-size: 10.5px; padding: 2px 8px; border-radius: 12px; display: inline-flex; align-items: center; gap: 4px;">
                                                        <i class="{{ $tripIcon }}" style="font-size: 9px;"></i> {{ $rev->trip_type }}
                                                    </span>
                                                @endif
                                            </div>
                                            <div style="font-size: 11px; color: #94a3b8; margin-top: 2px; display: flex; align-items: center; gap: 4px;">
                                                <i class="fa-regular fa-clock" style="font-size: 10px;"></i>
                                                {{ $rev->created_at ? $rev->created_at->diffForHumans() : 'Gần đây' }}
                                            </div>
                                        </div>
                                    </div>

                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <div style="display: flex; align-items: center; gap: 2px;">
                                            @for($s = 1; $s <= 5; $s++)
                                                <i class="{{ $s <= $rev->rating ? 'fa-solid fa-star' : 'fa-regular fa-star' }}" style="color: #f59e0b; font-size: 12px;"></i>
                                            @endfor
                                            <span style="color: #1e293b; font-size: 11.5px; font-weight: 700; margin-left: 4px;">{{ number_format($rev->rating, 1) }}</span>
                                        </div>
                                        @if(auth()->check() && auth()->user()->isAdmin())
                                            <form method="POST" action="{{ route('admin.reviews.destroy', $rev->id) }}" onsubmit="return confirm('Bạn có chắc muốn xóa đánh giá này?');" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Xóa đánh giá (Admin)" style="background: #fef2f2; border: 1px solid #fecaca; color: #ef4444; width: 26px; height: 26px; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; justify-content: center;">
                                                    <i class="fa-solid fa-trash-can" style="font-size: 11px;"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>

                                @if($rev->title)
                                    <div style="font-size: 13.5px; font-weight: 700; color: #1e3a8a; margin-bottom: 5px; display: flex; align-items: center; gap: 6px;">
                                        <i class="fa-solid fa-quote-left" style="font-size: 11px; color: #93c5fd;"></i>
                                        {{ $rev->title }}
                                    </div>
                                @endif

                                <p style="font-size: 13px; color: #475569; margin: 0 0 10px 0; line-height: 1.6;">{{ $rev->comment }}</p>

                                @php
                                    $likedReviewIds = array_map('intval', (array) session('liked_review_ids', []));
                                    $isHelpfulLiked = in_array((int) $rev->id, $likedReviewIds, true);
                                @endphp
                                <div style="display: flex; justify-content: flex-end; padding-top: 8px; border-top: 1px solid #f1f5f9;">
                                    <button type="button" class="helpful-btn {{ $isHelpfulLiked ? 'liked' : '' }}" data-review-id="{{ $rev->id }}" onclick="likeReview(this, {{ $rev->id }})">
                                        <i class="fa-regular fa-thumbs-up" style="font-size: 12px;"></i>
                                        <span>Hữu ích (<span class="like-count">{{ (int) ($rev->helpful_count ?? 0) }}</span>)</span>
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div style="background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 14px; padding: 36px 20px; text-align: center; color: #64748b;">
                                <i class="fa-solid fa-database" style="font-size: 34px; color: #94a3b8; display: block; margin-bottom: 10px;"></i>
                                <p style="margin: 0 0 6px 0; font-size: 14.5px; font-weight: 700; color: #334155;">Chưa có nhận xét nào trong cơ sở dữ liệu cho hạng phòng này.</p>
                                <p style="margin: 0 0 14px 0; font-size: 12px; color: #94a3b8;">Bảng dữ liệu <code>reviews</code> hiện chưa có bản ghi nào. Hãy là người đầu tiên trải nghiệm và chia sẻ cảm nhận!</p>
                                <button type="button" class="btn-write-review" onclick="toggleReviewForm()">
                                    <i class="fa-solid fa-pen-nib"></i> Hãy là người đầu tiên đánh giá!
                                </button>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- CỘT BÊN PHẢI: KHUNG ĐẶT PHÒNG TINH GỌN, SÉC XI, HIỆN ĐẠI -->
            <div>
                <div class="booking-card">
                    <!-- Header giá & Trạng thái -->
                    <div style="display: flex; align-items: baseline; justify-content: space-between; margin-bottom: 10px; flex-wrap: wrap; gap: 6px;">
                        <div>
                            <span style="font-size: 22px; font-weight: 800; color: #dc2626; font-family: 'Montserrat', sans-serif;">
                                {{ number_format($roomType->price_per_day ?? 0, 0, ',', '.') }}đ
                            </span>
                            <span style="font-size: 12.5px; color: #64748b; font-weight: 500;">/ ngày</span>
                        </div>
                        
                        <!-- Status Pill -->
                        @if(isset($availableRoomsCount))
                            @if($availableRoomsCount === 0)
                                <span style="background: #fef2f2; color: #991b1b; padding: 2px 8px; border-radius: 6px; font-size: 11px; font-weight: 700; border: 1px solid #fecaca;">
                                    🔴 Tạm hết phòng
                                </span>
                            @elseif($availableRoomsCount === 1)
                                <span style="background: #fffbeb; color: #b45309; padding: 2px 8px; border-radius: 6px; font-size: 11px; font-weight: 700; border: 1px solid #fde68a;">
                                    🔥 Còn 1 phòng
                                </span>
                            @else
                                <span style="background: #f0fdf4; color: #166534; padding: 2px 8px; border-radius: 6px; font-size: 11px; font-weight: 700; border: 1px solid #bbf7d0;">
                                    🟢 Còn {{ $availableRoomsCount }} phòng trống
                                </span>
                            @endif
                        @endif
                    </div>

                    @if(session('success'))
                        <div style="background: #ecfdf5; border: 1px solid #6ee7b7; color: #065f46; padding: 9px 12px; border-radius: 8px; margin-bottom: 12px; font-weight: 600; font-size: 12px; display: flex; align-items: center; gap: 8px;">
                            <span>🎉</span>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    @if(session('error'))
                        <div style="background: #fee2e2; color: #991b1b; padding: 9px 12px; border-radius: 8px; margin-bottom: 12px; font-weight: 500; font-size: 12px;">
                            ⚠️ {{ session('error') }}
                        </div>
                    @endif

                    @guest
                    {{-- Khách chưa đăng nhập: hiện thông báo yêu cầu đăng nhập --}}
                    <div style="background: #eff6ff; border: 1.5px solid #bfdbfe; border-radius: 12px; padding: 20px; text-align: center; margin-bottom: 12px;">
                        <div style="font-size: 32px; margin-bottom: 10px;">🔒</div>
                        <div style="font-size: 15px; font-weight: 700; color: #1e3a8a; margin-bottom: 8px;">
                            Vui lòng đăng nhập để đặt phòng
                        </div>
                        <div style="font-size: 13px; color: #475569; margin-bottom: 16px; line-height: 1.5;">
                            Bạn cần có tài khoản để thực hiện đặt phòng và theo dõi lịch sử đặt chỗ.
                        </div>
                        <div style="display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
                            <a href="{{ route('login') }}" style="background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%); color: #fff; padding: 10px 24px; border-radius: 8px; font-weight: 700; text-decoration: none; font-size: 14px; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 4px 14px rgba(30,58,138,0.25);">
                                🔑 Đăng nhập
                            </a>
                            <a href="{{ route('register') }}" style="background: #eab308; color: #0f172a; padding: 10px 24px; border-radius: 8px; font-weight: 700; text-decoration: none; font-size: 14px; display: inline-flex; align-items: center; gap: 6px;">
                                📝 Đăng ký tài khoản
                            </a>
                        </div>
                    </div>
                    @else
                    <form class="booking-form" action="{{ route('rooms.book', $roomType->id) }}" method="POST">
                        @csrf

                        <!-- LƯỚI 2X2 GÓI THUÊ PHÒNG (TINH GỌN, SEXY) -->
                        <div style="font-size: 11.5px; font-weight: 700; color: #475569; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.3px;">
                            Gói thời gian thuê:
                        </div>
                        <div class="rent-segmented-grid">
                            <label class="rent-pill {{ !request('check_out') ? 'active' : '' }}" onclick="updateRentType('day')">
                                <span class="pill-name">Theo ngày</span>
                                <span class="pill-val">{{ number_format($roomType->price_per_day ?? 0, 0, ',', '.') }}đ</span>
                                <input type="radio" name="rent_type" value="day" {{ !request('check_out') ? 'checked' : '' }}>
                            </label>
                            
                            @if($roomType->price_per_week)
                                <label class="rent-pill" onclick="updateRentType('week')">
                                    <span class="pill-name">Theo tuần</span>
                                    <span class="pill-val">{{ number_format($roomType->price_per_week ?? 0, 0, ',', '.') }}đ</span>
                                    <input type="radio" name="rent_type" value="week">
                                </label>
                            @else
                                <label class="rent-pill" style="opacity: 0.5; cursor: not-allowed;">
                                    <span class="pill-name">Theo tuần</span>
                                    <span class="pill-val">-</span>
                                </label>
                            @endif

                            @if($roomType->price_per_month)
                                <label class="rent-pill" onclick="updateRentType('month')">
                                    <span class="pill-name">Theo tháng</span>
                                    <span class="pill-val">{{ number_format($roomType->price_per_month ?? 0, 0, ',', '.') }}đ</span>
                                    <input type="radio" name="rent_type" value="month">
                                </label>
                            @else
                                <label class="rent-pill" style="opacity: 0.5; cursor: not-allowed;">
                                    <span class="pill-name">Theo tháng</span>
                                    <span class="pill-val">-</span>
                                </label>
                            @endif

                            <label class="rent-pill {{ request('check_out') ? 'active' : '' }}" onclick="updateRentType('custom')">
                                <span class="pill-name">Tùy chọn ngày</span>
                                <span class="pill-val">Theo số đêm</span>
                                <input type="radio" name="rent_type" value="custom" {{ request('check_out') ? 'checked' : '' }}>
                            </label>
                        </div>

                        <!-- 2 CỘT CHỌN NGÀY CHECK-IN & CHECK-OUT (ĐỊNH DẠNG NGÀY/THÁNG/NĂM dd/mm/yyyy) -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 10px;">
                            <div>
                                <label style="display: flex; align-items: center; justify-content: space-between; font-size: 11px; font-weight: 700; color: #475569; margin-bottom: 3px; text-transform: uppercase;">
                                    <span><i class="fa-solid fa-calendar-days" style="color: #2563eb; margin-right: 4px;"></i>Check-in *</span>
                                    <span style="font-size: 9.5px; color: #1e3a8a; font-weight: 600;">(ngày/tháng/năm)</span>
                                </label>
                                <input type="text" name="start_date" id="booking_start_date" class="compact-input" value="{{ $checkIn ? $checkIn->format('d/m/Y') : date('d/m/Y') }}" placeholder="dd/mm/yyyy" required onchange="handleStartDateChange()">
                            </div>
                            <div>
                                <label style="display: flex; align-items: center; justify-content: space-between; font-size: 11px; font-weight: 700; color: #475569; margin-bottom: 3px; text-transform: uppercase;">
                                    <span><i class="fa-solid fa-calendar-check" style="color: #059669; margin-right: 4px;"></i>Check-out</span>
                                    <span style="font-size: 9.5px; color: #1e3a8a; font-weight: 600;">(ngày/tháng/năm)</span>
                                </label>
                                <input type="text" name="end_date" id="booking_end_date" class="compact-input" value="{{ $checkOut ? $checkOut->format('d/m/Y') : date('d/m/Y', strtotime('+1 day')) }}" placeholder="dd/mm/yyyy" onchange="handleEndDateChange()">
                            </div>
                        </div>

                        <!-- 2 CỘT CHỌN GIỜ NHẬN PHÒNG & GIỜ TRẢ PHÒNG -->
                        @php
                            $timeSlots = [];
                            for ($h = 0; $h <= 23; $h++) {
                                foreach (['00', '30'] as $min) {
                                    $timeSlots[] = sprintf('%02d:%s', $h, $min);
                                }
                            }
                            $selectedInTime = old('check_in_time', request('check_in_time', '14:00'));
                            $selectedOutTime = old('check_out_time', request('check_out_time', '12:00'));
                        @endphp
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 8px;">
                            <div>
                                <label style="display: flex; align-items: center; justify-content: space-between; font-size: 11px; font-weight: 700; color: #475569; margin-bottom: 3px; text-transform: uppercase;">
                                    <span><i class="fa-solid fa-clock" style="color: #2563eb; margin-right: 4px;"></i>Giờ nhận phòng</span>
                                </label>
                                <select name="check_in_time" id="check_in_time" class="compact-input" style="cursor: pointer; font-weight: 600; color: #1e293b;" onchange="updateStayTimeSummary()">
                                    @foreach($timeSlots as $slot)
                                        <option value="{{ $slot }}" {{ $slot === $selectedInTime ? 'selected' : '' }}>
                                            {{ $slot }} {{ $slot === '14:00' ? '(Chuẩn KS)' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label style="display: flex; align-items: center; justify-content: space-between; font-size: 11px; font-weight: 700; color: #475569; margin-bottom: 3px; text-transform: uppercase;">
                                    <span><i class="fa-solid fa-clock-rotate-left" style="color: #059669; margin-right: 4px;"></i>Giờ trả phòng</span>
                                </label>
                                <select name="check_out_time" id="check_out_time" class="compact-input" style="cursor: pointer; font-weight: 600; color: #1e293b;" onchange="updateStayTimeSummary()">
                                    @foreach($timeSlots as $slot)
                                        <option value="{{ $slot }}" {{ $slot === $selectedOutTime ? 'selected' : '' }}>
                                            {{ $slot }} {{ $slot === '12:00' ? '(Chuẩn KS)' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div id="stay-time-summary" style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; padding: 6px 10px; font-size: 11px; color: #1e3a8a; font-weight: 600; margin-bottom: 10px; display: flex; flex-direction: column; gap: 2px;">
                            <span><i class="fa-solid fa-bell-concierge" style="margin-right: 4px; color: #2563eb;"></i>Nhận phòng: <strong id="summary-in-text">14:00</strong> • Trả phòng: <strong id="summary-out-text">12:00</strong></span>
                        </div>

                        <!-- Dịch vụ đi kèm (Nếu có) -->
                        @if(isset($services) && $services->count() > 0)
                            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 8px 10px; margin-bottom: 10px;">
                                <div style="font-size: 11px; font-weight: 700; color: #1e3a8a; margin-bottom: 5px; text-transform: uppercase;">
                                    Dịch vụ chọn thêm:
                                </div>
                                <div style="display: flex; flex-direction: column; gap: 4px;">
                                    @foreach($services as $svc)
                                        <label style="display: flex; align-items: center; justify-content: space-between; font-size: 11.5px; color: #334155; cursor: pointer;">
                                            <span style="display: flex; align-items: center; gap: 6px;">
                                                <input type="checkbox" name="services[]" value="{{ $svc->id }}" data-price="{{ (float) $svc->price }}" onchange="recalculateBookingSummary()" style="accent-color: #1e3a8a;">
                                                <span>{{ $svc->name }}</span>
                                            </span>
                                            <span style="font-weight: 700; color: #1e3a8a;">+{{ number_format($svc->price, 0, ',', '.') }}đ</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- MÃ GIẢM GIÁ: TỰ KHÁCH NHẬP HOẶC CHỌN ĐỀ XUẤT -->
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 10px; margin-bottom: 10px;">
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px; gap: 6px;">
                                <label for="promo_code_input" style="font-size: 11px; font-weight: 700; color: #1e3a8a; text-transform: uppercase; display: inline-flex; align-items: center; gap: 5px; margin: 0;">
                                    <i class="fa-solid fa-ticket" style="color: #2563eb;"></i>
                                    <span>Mã giảm giá</span>
                                </label>
                                <span style="font-size: 10px; color: #64748b; font-weight: 600;">Tự nhập hoặc chọn đề xuất</span>
                            </div>

                            <div style="display: flex; gap: 6px; align-items: center;">
                                <input type="text"
                                       id="promo_code_input"
                                       name="applied_voucher"
                                       value="{{ old('applied_voucher', request('voucher', '')) }}"
                                       placeholder="Nhập nhiều mã (vd: EARLYBIRD, VIP200K)..."
                                       class="compact-input"
                                       style="flex: 1; text-transform: uppercase; font-weight: 700; letter-spacing: 0.4px;"
                                       oninput="handlePromoInputChange()"
                                       onkeydown="if(event.key === 'Enter'){ event.preventDefault(); applyPromoCode(); }">
                                <button type="button"
                                        id="btn_apply_promo"
                                        onclick="applyPromoCode()"
                                        style="background: #1e3a8a; color: #ffffff; border: none; border-radius: 8px; padding: 8px 12px; font-size: 11.5px; font-weight: 700; cursor: pointer; white-space: nowrap; transition: 0.15s;">
                                    Áp dụng
                                </button>
                                <button type="button"
                                        id="btn_clear_promo"
                                        onclick="clearPromoCode()"
                                        style="display: none; background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; border-radius: 8px; padding: 8px 10px; font-size: 11px; font-weight: 700; cursor: pointer; white-space: nowrap;">
                                    Bỏ mã
                                </button>
                            </div>

                            <div id="applied_promo_tags" style="display: none; flex-wrap: wrap; gap: 5px; margin-top: 6px;"></div>

                            <div id="promo_feedback" style="display: none; margin-top: 6px; font-size: 11px; font-weight: 600; padding: 6px 8px; border-radius: 6px;"></div>

                            @if(isset($promoSuggestions) && count($promoSuggestions) > 0)
                                <div style="margin-top: 8px; padding-top: 8px; border-top: 1px dashed #cbd5e1;">
                                    <div style="font-size: 10.5px; font-weight: 700; color: #475569; margin-bottom: 5px;">
                                        <i class="fa-solid fa-wand-magic-sparkles" style="color: #d97706; margin-right: 3px;"></i>Đề xuất cho bạn (chọn 1 hoặc nhiều mã để giảm thêm):
                                    </div>
                                    <div style="display: flex; flex-wrap: wrap; gap: 5px;">
                                        @foreach($promoSuggestions as $suggest)
                                            <button type="button"
                                                    class="promo-suggest-chip"
                                                    data-promo-code="{{ $suggest['code'] }}"
                                                    title="{{ $suggest['desc'] }}"
                                                    onclick="selectSuggestedPromo('{{ $suggest['code'] }}')"
                                                    style="background: {{ $suggest['bg'] }}; color: {{ $suggest['color'] }}; border: 1px dashed {{ $suggest['border'] }}; border-radius: 6px; padding: 4px 8px; font-size: 10.5px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 4px; transition: 0.15s;">
                                                <span>{{ $suggest['code'] }}</span>
                                                <span style="opacity: 0.85; font-weight: 600;">({{ $suggest['badge'] }})</span>
                                                @if(!empty($suggest['is_recommended']))
                                                    <span style="background: {{ $suggest['color'] }}; color: #fff; font-size: 9px; padding: 1px 4px; border-radius: 4px;">Gợi ý</span>
                                                @endif
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Phương thức thanh toán gọn gàng -->
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 8px 10px; margin-bottom: 10px;">
                            <div style="font-size: 11px; font-weight: 700; color: #1e3a8a; margin-bottom: 5px; text-transform: uppercase;">
                                Thanh toán & Đặt cọc:
                            </div>
                            <div style="display: flex; flex-direction: column; gap: 4px; font-size: 12px;">
                                <label style="display: flex; align-items: center; gap: 6px; cursor: pointer;">
                                    <input type="radio" name="payment_method" value="counter" checked onchange="recalculateBookingSummary()" style="accent-color: #1e3a8a;">
                                    <span>Thanh toán toàn bộ tại quầy lễ tân</span>
                                </label>
                                <label style="display: flex; align-items: center; gap: 6px; cursor: pointer;">
                                    <input type="radio" name="payment_method" value="qr_online" onchange="recalculateBookingSummary()" style="accent-color: #1e3a8a;">
                                    <span>Đặt cọc 20% online (Chuyển khoản QR)</span>
                                </label>
                                <label style="display: flex; align-items: center; gap: 6px; cursor: pointer;">
                                    <input type="radio" name="payment_method" value="credit_card_mock" onchange="recalculateBookingSummary()" style="accent-color: #1e3a8a;">
                                    <span>Đặt cọc 20% online (Thẻ quốc tế)</span>
                                </label>
                            </div>
                        </div>

                        <!-- TẠM TÍNH CHI PHÍ ĐẶT PHÒNG -->
                        <div id="booking_price_summary" style="background: #f8fafc; border: 1.5px solid #cbd5e1; border-radius: 10px; padding: 10px 12px; margin-bottom: 10px; font-size: 12px;">
                            <div style="display: flex; justify-content: space-between; color: #475569; margin-bottom: 4px;">
                                <span>Tiền phòng (<span id="summary_nights_count">1</span> đêm):</span>
                                <strong id="summary_room_price" style="color: #0f172a;">{{ number_format($roomType->price_per_day ?? 0, 0, ',', '.') }}đ</strong>
                            </div>
                            <div id="summary_service_row" style="display: none; justify-content: space-between; color: #475569; margin-bottom: 4px;">
                                <span>Dịch vụ chọn thêm:</span>
                                <strong id="summary_service_price" style="color: #0f172a;">0đ</strong>
                            </div>
                            <div id="summary_discount_row" style="display: none; justify-content: space-between; color: #047857; margin-bottom: 4px;">
                                <span>Giảm giá (<span id="summary_discount_code"></span>):</span>
                                <strong id="summary_discount_amount">-0đ</strong>
                            </div>
                            <div style="border-top: 1px dashed #cbd5e1; margin-top: 6px; padding-top: 6px; display: flex; justify-content: space-between; align-items: baseline;">
                                <span style="font-weight: 700; color: #1e3a8a;">Tổng dự kiến:</span>
                                <strong id="summary_total_amount" style="font-size: 16px; color: #dc2626;">{{ number_format($roomType->price_per_day ?? 0, 0, ',', '.') }}đ</strong>
                            </div>
                            <div id="summary_deposit_row" style="display: none; justify-content: space-between; font-size: 11px; color: #b45309; margin-top: 4px; font-weight: 600;">
                                <span>Đặt cọc 20% online:</span>
                                <strong id="summary_deposit_amount">0đ</strong>
                            </div>
                        </div>

                        <!-- Thông tin người đặt: 2 cột gọn gàng -->
                        <div style="font-size: 11px; font-weight: 700; color: #475569; margin-bottom: 5px; text-transform: uppercase;">
                            Thông tin người đặt:
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 7px;">
                            <input type="text" name="name" class="compact-input" value="{{ old('name', Auth::user()->name ?? '') }}" placeholder="Họ và tên *" required>
                            <input type="tel" name="phone" class="compact-input" value="{{ old('phone', Auth::user()->phone ?? '') }}" placeholder="Số điện thoại *" required>
                        </div>
                        <div style="margin-bottom: 7px;">
                            <input type="email" name="email" class="compact-input" value="{{ Auth::user()->email ?? old('email') }}" placeholder="Email nhận mã đơn phòng">
                        </div>
                        <div style="margin-bottom: 10px;">
                            <input type="text" name="notes" class="compact-input" value="{{ old('notes') }}" placeholder="Ghi chú thêm về giờ đến...">
                        </div>

                        <!-- Nút bấm đặt phòng -->
                        @if(isset($availableRoomsCount) && $availableRoomsCount === 0)
                            <button type="button" class="btn-confirm-book" style="background: #94a3b8; cursor: not-allowed; box-shadow: none;" onclick="alert('Hạng phòng này hiện đã kín phòng trong khoảng thời gian đã chọn. Quý khách vui lòng chọn ngày khác!');">
                                🛑 Tạm hết phòng khoảng ngày này
                            </button>
                        @else
                            <button type="submit" class="btn-confirm-book">
                                <span>⚡ Xác nhận Đặt phòng ngay</span>
                            </button>
                        @endif
                        <button type="button" class="btn-consult" onclick="alert('Cảm ơn bạn! Lễ tân khách sạn sẽ liên hệ hỗ trợ bạn qua số điện thoại sớm nhất.');">
                            📞 Yêu cầu tư vấn qua điện thoại
                        </button>
                    </form>
                    @endguest
                </div>
            </div>
        </div>
    </div>
    <!-- LIGHTBOX MODAL XEM ẢNH FULL SIZE CHUẨN AGODA -->
    <div id="agoda-lightbox-modal" style="display: none; position: fixed; inset: 0; background: rgba(10, 15, 30, 0.96); z-index: 9999999; backdrop-filter: blur(12px); flex-direction: column; justify-content: space-between; padding: 24px;">
        <!-- Header -->
        <div style="display: flex; justify-content: space-between; align-items: center; color: #fff; max-width: 1200px; margin: 0 auto; width: 100%;">
            <div>
                <h3 style="font-size: 18px; margin: 0; font-weight: 700;">{{ $roomType->name }}</h3>
                <span id="lightbox-caption" style="font-size: 13.5px; color: #38bdf8; font-weight: 500;"></span>
            </div>
            <div style="display: flex; align-items: center; gap: 16px;">
                <span id="lightbox-counter" style="font-size: 14px; color: #94a3b8; font-weight: 600;"></span>
                <button onclick="closeLightbox()" style="background: rgba(255,255,255,0.15); border: none; color: #fff; font-size: 20px; width: 38px; height: 38px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.3)';" onmouseout="this.style.background='rgba(255,255,255,0.15)';">✕</button>
            </div>
        </div>

        <!-- Center Photo with Prev/Next -->
        <div style="display: flex; align-items: center; justify-content: center; position: relative; max-width: 1100px; margin: 0 auto; width: 100%; flex: 1; min-height: 0; padding: 20px 0;">
            <button onclick="prevLightbox()" style="position: absolute; left: 10px; background: rgba(0,0,0,0.65); border: 1px solid rgba(255,255,255,0.2); color: #fff; font-size: 26px; width: 50px; height: 50px; border-radius: 50%; cursor: pointer; z-index: 10; display: flex; align-items: center; justify-content: center; transition: 0.2s;" onmouseover="this.style.transform='scale(1.1)';" onmouseout="this.style.transform='none';">&larr;</button>
            <img id="lightbox-main-img" src="" style="max-height: 68vh; max-width: 90%; border-radius: 12px; object-fit: contain; box-shadow: 0 25px 60px rgba(0,0,0,0.6);" alt="" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=1200&q=80';">
            <button onclick="nextLightbox()" style="position: absolute; right: 10px; background: rgba(0,0,0,0.65); border: 1px solid rgba(255,255,255,0.2); color: #fff; font-size: 26px; width: 50px; height: 50px; border-radius: 50%; cursor: pointer; z-index: 10; display: flex; align-items: center; justify-content: center; transition: 0.2s;" onmouseover="this.style.transform='scale(1.1)';" onmouseout="this.style.transform='none';">&rarr;</button>
        </div>

        <!-- Thumbnails row -->
        <div style="display: flex; gap: 10px; justify-content: center; overflow-x: auto; padding: 10px 0; max-width: 1000px; margin: 0 auto; width: 100%;">
            @foreach($gallery as $idx => $photo)
                <img src="{{ $photo['url'] }}" onclick="openLightbox({{ $idx }})" class="lightbox-thumb" id="thumb-{{ $idx }}" style="width: 72px; height: 48px; object-fit: cover; border-radius: 6px; cursor: pointer; opacity: 0.5; transition: 0.2s; border: 2px solid transparent;" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=200&q=80';">
            @endforeach
        </div>
    </div>

    <script>
        const galleryData = @json($gallery);
        let currentLightboxIndex = 0;
        let fpStart = null;
        let fpEnd = null;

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

        function formatDateVN(date) {
            const d = String(date.getDate()).padStart(2, '0');
            const m = String(date.getMonth() + 1).padStart(2, '0');
            const y = date.getFullYear();
            return `${d}/${m}/${y}`;
        }

        function initBookingDatepickers() {
            if (typeof flatpickr !== 'undefined') {
                fpStart = flatpickr("#booking_start_date", {
                    dateFormat: "d/m/Y",
                    locale: "vn",
                    minDate: "today",
                    allowInput: true,
                    onChange: function(selectedDates) {
                        if (selectedDates && selectedDates[0]) {
                            const minEnd = new Date(selectedDates[0]);
                            if (fpEnd) {
                                fpEnd.set('minDate', minEnd);
                            }
                            handleStartDateChange();
                        }
                    }
                });

                fpEnd = flatpickr("#booking_end_date", {
                    dateFormat: "d/m/Y",
                    locale: "vn",
                    minDate: "today",
                    allowInput: true,
                    onChange: function() {
                        handleEndDateChange();
                    }
                });
            }
        }

        function updateRentType(type) {
            document.querySelectorAll('.rent-pill').forEach(pill => {
                const radio = pill.querySelector('input[type="radio"]');
                if (radio && radio.value === type) {
                    radio.checked = true;
                    pill.classList.add('active');
                } else {
                    pill.classList.remove('active');
                }
            });

            const startInput = document.getElementById('booking_start_date');
            const endInput = document.getElementById('booking_end_date');
            if (!startInput || !endInput) return;

            let startDate;
            if (fpStart && fpStart.selectedDates.length > 0) {
                startDate = new Date(fpStart.selectedDates[0]);
            } else {
                startDate = parseDateCustom(startInput.value);
            }
            if (!startDate || isNaN(startDate.getTime())) return;

            let targetDate = new Date(startDate);
            if (type === 'day') {
                targetDate.setDate(targetDate.getDate() + 1);
            } else if (type === 'week') {
                targetDate.setDate(targetDate.getDate() + 7);
            } else if (type === 'month') {
                targetDate.setDate(targetDate.getDate() + 30);
            } else {
                return; // custom
            }

            if (fpEnd) {
                fpEnd.setDate(targetDate, true);
            } else {
                endInput.value = formatDateVN(targetDate);
            }
        }

        function handleStartDateChange() {
            const checkedRadio = document.querySelector('input[name="rent_type"]:checked');
            if (checkedRadio && checkedRadio.value !== 'custom') {
                updateRentType(checkedRadio.value);
            } else {
                handleEndDateChange();
            }
        }

        function handleEndDateChange() {
            const startInput = document.getElementById('booking_start_date');
            const endInput = document.getElementById('booking_end_date');
            if (!startInput || !endInput) return;

            let startDate = (fpStart && fpStart.selectedDates.length > 0) 
                ? new Date(fpStart.selectedDates[0]) 
                : parseDateCustom(startInput.value);

            let endDate = (fpEnd && fpEnd.selectedDates.length > 0) 
                ? new Date(fpEnd.selectedDates[0]) 
                : parseDateCustom(endInput.value);

            if (!startDate || !endDate || isNaN(startDate.getTime()) || isNaN(endDate.getTime())) return;

            const diffTime = endDate.getTime() - startDate.getTime();
            const diffDays = Math.round(diffTime / (1000 * 3600 * 24));

            let matchType = 'custom';
            if (diffDays === 1) {
                matchType = 'day';
            } else if (diffDays === 7 && document.querySelector('input[name="rent_type"][value="week"]')) {
                matchType = 'week';
            } else if ((diffDays === 30 || diffDays === 31) && document.querySelector('input[name="rent_type"][value="month"]')) {
                matchType = 'month';
            }

            document.querySelectorAll('.rent-pill').forEach(pill => {
                const radio = pill.querySelector('input[type="radio"]');
                if (radio && radio.value === matchType) {
                    radio.checked = true;
                    pill.classList.add('active');
                } else if (radio) {
                    pill.classList.remove('active');
                }
            });

            updateStayTimeSummary();
            if (activePromoState.code) {
                evaluateActivePromoForStayChange();
            } else {
                recalculateBookingSummary();
            }
        }

        const bookingRoomConfig = {
            id: {{ (int) $roomType->id }},
            pricePerDay: {{ (float) ($roomType->price_per_day ?? 0) }},
            pricePerWeek: {{ $roomType->price_per_week !== null ? (float) $roomType->price_per_week : 'null' }},
            pricePerMonth: {{ $roomType->price_per_month !== null ? (float) $roomType->price_per_month : 'null' }},
            validateUrl: @json(route('promo-codes.validate'))
        };
        const promoCatalogMap = @json(collect($promoSuggestions ?? [])->keyBy('code'));
        let activePromoState = { code: '', codes: [], valid: false, discount: 0, items: [], message: '' };

        function formatVnd(amount) {
            return Math.round(amount).toLocaleString('vi-VN') + 'đ';
        }

        function getCurrentStayPricing() {
            const startInput = document.getElementById('booking_start_date');
            const endInput = document.getElementById('booking_end_date');
            const checkedRent = document.querySelector('input[name="rent_type"]:checked');
            const rentType = checkedRent ? checkedRent.value : 'day';

            const startDate = (fpStart && fpStart.selectedDates.length > 0)
                ? new Date(fpStart.selectedDates[0])
                : parseDateCustom(startInput ? startInput.value : '');
            const endDate = (fpEnd && fpEnd.selectedDates.length > 0)
                ? new Date(fpEnd.selectedDates[0])
                : parseDateCustom(endInput ? endInput.value : '');

            let nights = 1;
            if (startDate && endDate && !isNaN(startDate.getTime()) && !isNaN(endDate.getTime())) {
                const startMidnight = new Date(startDate.getFullYear(), startDate.getMonth(), startDate.getDate());
                const endMidnight = new Date(endDate.getFullYear(), endDate.getMonth(), endDate.getDate());
                const diffDays = Math.round((endMidnight.getTime() - startMidnight.getTime()) / (1000 * 3600 * 24));
                nights = Math.max(diffDays, 1);
            } else if (rentType === 'week') {
                nights = 7;
            } else if (rentType === 'month') {
                nights = 30;
            }

            let roomPrice = bookingRoomConfig.pricePerDay * nights;
            if (rentType === 'week' && bookingRoomConfig.pricePerWeek && nights === 7) {
                roomPrice = bookingRoomConfig.pricePerWeek;
            } else if (rentType === 'month' && bookingRoomConfig.pricePerMonth && nights >= 28 && nights <= 31) {
                roomPrice = bookingRoomConfig.pricePerMonth;
            }

            let serviceCharge = 0;
            document.querySelectorAll('input[name="services[]"]:checked').forEach(cb => {
                serviceCharge += parseFloat(cb.dataset.price || '0') || 0;
            });

            return { nights, rentType, roomPrice, serviceCharge };
        }

        function evaluatePromoLocally(code, roomPrice, nights) {
            const promo = promoCatalogMap[code];
            if (!promo) {
                return {
                    valid: false,
                    code: code,
                    discount_amount: 0,
                    message: `Mã giảm giá "${code}" không hợp lệ hoặc không tồn tại.`
                };
            }
            if (nights < (promo.min_nights || 1)) {
                return {
                    valid: false,
                    code: code,
                    discount_amount: 0,
                    message: `Mã ${code} chỉ áp dụng cho kỳ nghỉ từ ${promo.min_nights} đêm trở lên (hiện chọn ${nights} đêm).`
                };
            }
            if (roomPrice < (promo.min_amount || 0)) {
                return {
                    valid: false,
                    code: code,
                    discount_amount: 0,
                    message: `Mã ${code} chỉ áp dụng cho tiền phòng từ ${formatVnd(promo.min_amount)} trở lên.`
                };
            }
            let discount = promo.type === 'percent'
                ? Math.round(roomPrice * (promo.value / 100))
                : Number(promo.value || 0);
            if (promo.max_discount !== null && promo.max_discount !== undefined) {
                discount = Math.min(discount, Number(promo.max_discount));
            }
            discount = Math.max(0, Math.min(roomPrice, discount));
            return {
                valid: true,
                code: code,
                discount_amount: discount,
                message: `Đã áp dụng mã ${code} (${promo.badge}) — Tiết kiệm ${formatVnd(discount)}.`
            };
        }

        function parsePromoCodesList(raw) {
            const parts = String(raw || '')
                .toUpperCase()
                .split(/[,;\s]+/)
                .map(s => s.trim())
                .filter(Boolean);
            return Array.from(new Set(parts));
        }

        function evaluateMultiplePromosLocally(codes, roomPrice, nights) {
            if (!codes || codes.length === 0) {
                return {
                    valid: false,
                    code: '',
                    codes: [],
                    items: [],
                    discount_amount: 0,
                    message: 'Vui lòng nhập hoặc bấm chọn một mã giảm giá đề xuất.'
                };
            }
            if (codes.length === 1) {
                const single = evaluatePromoLocally(codes[0], roomPrice, nights);
                const promo = promoCatalogMap[codes[0]];
                return {
                    valid: single.valid,
                    code: single.code,
                    codes: single.valid ? [codes[0]] : [],
                    items: single.valid && promo ? [{ code: single.code, badge: promo.badge, discount_amount: single.discount_amount }] : [],
                    discount_amount: single.discount_amount,
                    message: single.message
                };
            }

            let totalDiscount = 0;
            const items = [];
            for (const c of codes) {
                const single = evaluatePromoLocally(c, roomPrice, nights);
                if (!single.valid) {
                    return {
                        valid: false,
                        code: codes.join(', '),
                        codes: codes,
                        items: [],
                        discount_amount: 0,
                        message: single.message
                    };
                }
                const promo = promoCatalogMap[c];
                totalDiscount += Number(single.discount_amount || 0);
                items.push({
                    code: single.code,
                    badge: promo ? promo.badge : '',
                    discount_amount: single.discount_amount
                });
            }

            const capped = Math.max(0, Math.min(roomPrice, Math.round(totalDiscount)));
            return {
                valid: true,
                code: codes.join(', '),
                codes: codes,
                items: items,
                discount_amount: capped,
                message: `Đã áp dụng ${codes.length} mã giảm giá (${codes.join(' + ')}) — Tổng tiết kiệm ${formatVnd(capped)}.`
            };
        }

        function updatePromoChipsHighlight(activeCodes) {
            const codeList = Array.isArray(activeCodes) ? activeCodes : parsePromoCodesList(activeCodes);
            document.querySelectorAll('.promo-suggest-chip').forEach(chip => {
                const chipCode = (chip.dataset.promoCode || '').toUpperCase();
                if (chipCode && codeList.includes(chipCode)) {
                    chip.style.boxShadow = '0 0 0 2px #1e3a8a';
                    chip.style.transform = 'translateY(-1px)';
                } else {
                    chip.style.boxShadow = 'none';
                    chip.style.transform = 'none';
                }
            });
        }

        function renderAppliedPromoTags(items) {
            const tagsEl = document.getElementById('applied_promo_tags');
            if (!tagsEl) return;

            if (!items || items.length === 0) {
                tagsEl.style.display = 'none';
                tagsEl.innerHTML = '';
                return;
            }

            tagsEl.style.display = 'flex';
            tagsEl.innerHTML = items.map(item => {
                const discText = item.discount_amount ? ` (-${formatVnd(item.discount_amount)})` : '';
                return `<span style="display: inline-flex; align-items: center; gap: 5px; background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; border-radius: 999px; padding: 3px 9px; font-size: 11px; font-weight: 700;">`
                    + `<span>🎟️ ${item.code}${discText}</span>`
                    + `<button type="button" onclick="removePromoCodeTag('${item.code}')" title="Gỡ mã ${item.code}" style="background: none; border: none; color: #1e40af; font-weight: 800; cursor: pointer; padding: 0 2px; line-height: 1;">×</button>`
                    + `</span>`;
            }).join('');
        }

        function renderPromoFeedback(isValid, message) {
            const feedbackEl = document.getElementById('promo_feedback');
            if (!feedbackEl) return;
            if (!message) {
                feedbackEl.style.display = 'none';
                feedbackEl.textContent = '';
                return;
            }
            feedbackEl.style.display = 'block';
            if (isValid) {
                feedbackEl.style.background = '#ecfdf5';
                feedbackEl.style.color = '#065f46';
                feedbackEl.style.border = '1px solid #a7f3d0';
            } else {
                feedbackEl.style.background = '#fef2f2';
                feedbackEl.style.color = '#991b1b';
                feedbackEl.style.border = '1px solid #fecaca';
            }
            feedbackEl.textContent = message;
        }

        function handlePromoInputChange() {
            const input = document.getElementById('promo_code_input');
            const clearBtn = document.getElementById('btn_clear_promo');
            if (!input) return;

            const normalizedCodes = parsePromoCodesList(input.value);
            if (clearBtn) {
                clearBtn.style.display = normalizedCodes.length > 0 ? 'inline-block' : 'none';
            }

            const currentKey = normalizedCodes.join(', ');
            if (activePromoState.code && currentKey !== activePromoState.code) {
                activePromoState = { code: '', codes: [], valid: false, discount: 0, items: [], message: '' };
                renderPromoFeedback(false, '');
                renderAppliedPromoTags([]);
                updatePromoChipsHighlight([]);
                recalculateBookingSummary();
            }
        }

        async function applyPromoCode() {
            const input = document.getElementById('promo_code_input');
            const clearBtn = document.getElementById('btn_clear_promo');
            const applyBtn = document.getElementById('btn_apply_promo');
            if (!input) return;

            const codes = parsePromoCodesList(input.value);
            const joinedCodes = codes.join(', ');
            input.value = joinedCodes;

            if (codes.length === 0) {
                clearPromoCode();
                renderPromoFeedback(false, 'Vui lòng nhập hoặc bấm chọn một mã giảm giá đề xuất.');
                return;
            }

            if (clearBtn) clearBtn.style.display = 'inline-block';

            const stay = getCurrentStayPricing();
            const startDateVal = document.getElementById('booking_start_date')?.value || '';
            const endDateVal = document.getElementById('booking_end_date')?.value || '';
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                || document.querySelector('input[name="_token"]')?.value
                || '';

            if (applyBtn) applyBtn.disabled = true;
            let result = null;
            try {
                const res = await fetch(bookingRoomConfig.validateUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        code: joinedCodes,
                        codes: codes,
                        room_type_id: bookingRoomConfig.id,
                        start_date: startDateVal,
                        end_date: endDateVal,
                        rent_type: stay.rentType
                    })
                });
                if (res.ok) {
                    result = await res.json();
                }
            } catch (err) {
                // Fallback to local calculation if request cannot reach server
            } finally {
                if (applyBtn) applyBtn.disabled = false;
            }

            if (!result) {
                result = evaluateMultiplePromosLocally(codes, stay.roomPrice, stay.nights);
            }

            const validCodes = result.valid ? (Array.isArray(result.codes) && result.codes.length ? result.codes : codes) : [];
            activePromoState = {
                code: result.code || joinedCodes,
                codes: validCodes,
                valid: Boolean(result.valid),
                discount: result.valid ? (Number(result.discount_amount) || 0) : 0,
                items: result.valid && Array.isArray(result.items) ? result.items : [],
                message: result.message || ''
            };

            renderPromoFeedback(activePromoState.valid, activePromoState.message);
            renderAppliedPromoTags(activePromoState.items);
            updatePromoChipsHighlight(activePromoState.codes);
            recalculateBookingSummary();
        }

        function evaluateActivePromoForStayChange() {
            const stay = getCurrentStayPricing();
            const codes = activePromoState.codes.length ? activePromoState.codes : parsePromoCodesList(activePromoState.code);
            const result = evaluateMultiplePromosLocally(codes, stay.roomPrice, stay.nights);
            activePromoState = {
                code: result.code,
                codes: result.valid ? result.codes : [],
                valid: Boolean(result.valid),
                discount: result.valid ? (Number(result.discount_amount) || 0) : 0,
                items: result.valid ? result.items : [],
                message: result.message || ''
            };
            renderPromoFeedback(activePromoState.valid, activePromoState.message);
            renderAppliedPromoTags(activePromoState.items);
            updatePromoChipsHighlight(activePromoState.codes);
            recalculateBookingSummary();
        }

        function selectSuggestedPromo(code) {
            const input = document.getElementById('promo_code_input');
            if (!input) return;

            const normalized = String(code || '').trim().toUpperCase();
            const currentCodes = parsePromoCodesList(input.value);
            const idx = currentCodes.indexOf(normalized);

            if (idx !== -1 && activePromoState.valid && activePromoState.codes.includes(normalized)) {
                currentCodes.splice(idx, 1);
            } else if (idx === -1) {
                currentCodes.push(normalized);
            }

            if (currentCodes.length === 0) {
                clearPromoCode();
                return;
            }

            input.value = currentCodes.join(', ');
            applyPromoCode();
        }

        function removePromoCodeTag(code) {
            const input = document.getElementById('promo_code_input');
            if (!input) return;
            const remaining = parsePromoCodesList(input.value).filter(c => c !== String(code).toUpperCase());
            if (remaining.length === 0) {
                clearPromoCode();
                return;
            }
            input.value = remaining.join(', ');
            applyPromoCode();
        }

        function clearPromoCode() {
            const input = document.getElementById('promo_code_input');
            const clearBtn = document.getElementById('btn_clear_promo');
            if (input) input.value = '';
            if (clearBtn) clearBtn.style.display = 'none';
            activePromoState = { code: '', codes: [], valid: false, discount: 0, items: [], message: '' };
            renderPromoFeedback(false, '');
            renderAppliedPromoTags([]);
            updatePromoChipsHighlight([]);
            recalculateBookingSummary();
        }

        function recalculateBookingSummary() {
            const stay = getCurrentStayPricing();
            const discount = activePromoState.valid ? Math.min(stay.roomPrice, activePromoState.discount) : 0;
            const total = Math.max(0, stay.roomPrice + stay.serviceCharge - discount);

            const nightsEl = document.getElementById('summary_nights_count');
            const roomPriceEl = document.getElementById('summary_room_price');
            const serviceRow = document.getElementById('summary_service_row');
            const servicePriceEl = document.getElementById('summary_service_price');
            const discountRow = document.getElementById('summary_discount_row');
            const discountCodeEl = document.getElementById('summary_discount_code');
            const discountAmountEl = document.getElementById('summary_discount_amount');
            const totalEl = document.getElementById('summary_total_amount');
            const depositRow = document.getElementById('summary_deposit_row');
            const depositAmountEl = document.getElementById('summary_deposit_amount');

            if (nightsEl) nightsEl.textContent = String(stay.nights);
            if (roomPriceEl) roomPriceEl.textContent = formatVnd(stay.roomPrice);

            if (serviceRow && servicePriceEl) {
                serviceRow.style.display = stay.serviceCharge > 0 ? 'flex' : 'none';
                servicePriceEl.textContent = '+' + formatVnd(stay.serviceCharge);
            }

            if (discountRow && discountCodeEl && discountAmountEl) {
                if (discount > 0 && activePromoState.code) {
                    discountRow.style.display = 'flex';
                    discountCodeEl.textContent = activePromoState.codes.length > 1
                        ? activePromoState.codes.join(' + ')
                        : activePromoState.code;
                    discountAmountEl.textContent = '-' + formatVnd(discount);
                } else {
                    discountRow.style.display = 'none';
                }
            }

            if (totalEl) totalEl.textContent = formatVnd(total);

            if (depositRow && depositAmountEl) {
                const selectedPayment = document.querySelector('input[name="payment_method"]:checked')?.value || 'counter';
                if (selectedPayment !== 'counter' && total > 0) {
                    depositRow.style.display = 'flex';
                    depositAmountEl.textContent = formatVnd(Math.round(total * 0.2));
                } else {
                    depositRow.style.display = 'none';
                }
            }
        }

        function updateStayTimeSummary() {
            const startInput = document.getElementById('booking_start_date');
            const endInput = document.getElementById('booking_end_date');
            const inSelect = document.getElementById('check_in_time');
            const outSelect = document.getElementById('check_out_time');
            const inText = document.getElementById('summary-in-text');
            const outText = document.getElementById('summary-out-text');
            if (!inSelect || !outSelect || !inText || !outText) return;

            const startStr = startInput ? startInput.value : '';
            const endStr = endInput ? endInput.value : '';
            inText.textContent = inSelect.value + (startStr ? ' - ' + startStr : '');
            outText.textContent = outSelect.value + (endStr ? ' - ' + endStr : '');
        }

        function highlightPhysicalRoomCard(roomId) {
            document.querySelectorAll('.physical-room-tile').forEach(el => {
                if (roomId && String(el.dataset.roomId) === String(roomId)) {
                    el.style.boxShadow = '0 0 0 2.5px #2563eb';
                    el.style.transform = 'translateY(-2px)';
                } else {
                    el.style.boxShadow = 'none';
                    el.style.transform = 'none';
                }
            });
        }

        function selectPhysicalRoom(roomId, tileEl) {
            if (tileEl) {
                highlightPhysicalRoomCard(roomId);
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            initBookingDatepickers();
            handleEndDateChange();
            updateStayTimeSummary();
            const promoInput = document.getElementById('promo_code_input');
            if (promoInput && promoInput.value.trim() !== '') {
                applyPromoCode();
            } else {
                recalculateBookingSummary();
            }
        });

        function openLightbox(index) {
            currentLightboxIndex = index;
            const modal = document.getElementById('agoda-lightbox-modal');
            const img = document.getElementById('lightbox-main-img');
            const caption = document.getElementById('lightbox-caption');
            const counter = document.getElementById('lightbox-counter');

            img.src = galleryData[index].url;
            caption.textContent = galleryData[index].title;
            counter.textContent = (index + 1) + ' / ' + galleryData.length;

            document.querySelectorAll('.lightbox-thumb').forEach((t, i) => {
                if (i === index) {
                    t.style.opacity = '1';
                    t.style.borderColor = '#38bdf8';
                } else {
                    t.style.opacity = '0.5';
                    t.style.borderColor = 'transparent';
                }
            });

            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            document.getElementById('agoda-lightbox-modal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        function nextLightbox() {
            currentLightboxIndex = (currentLightboxIndex + 1) % galleryData.length;
            openLightbox(currentLightboxIndex);
        }

        function prevLightbox() {
            currentLightboxIndex = (currentLightboxIndex - 1 + galleryData.length) % galleryData.length;
            openLightbox(currentLightboxIndex);
        }

        document.addEventListener('keydown', function(e) {
            const modal = document.getElementById('agoda-lightbox-modal');
            if (modal && modal.style.display === 'flex') {
                if (e.key === 'Escape') closeLightbox();
                if (e.key === 'ArrowRight') nextLightbox();
                if (e.key === 'ArrowLeft') prevLightbox();
            }
        });

        /* --- XỬ LÝ ĐÁNH GIÁ & CHỌN SAO (REVIEWS & STAR PICKER) --- */
        function toggleReviewForm() {
            const formCard = document.getElementById('review-form-card');
            const btnText = document.getElementById('btn-review-text');
            if (!formCard) return;

            if (formCard.style.display === 'none' || formCard.style.display === '') {
                formCard.style.display = 'block';
                if (btnText) btnText.textContent = 'Đang mở khung đánh giá';
                formCard.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            } else {
                formCard.style.display = 'none';
                if (btnText) btnText.textContent = 'Viết đánh giá của bạn';
            }
        }

        function selectTripType(label) {
            document.querySelectorAll('.trip-type-pill').forEach(p => p.classList.remove('active'));
            label.classList.add('active');
            const radio = label.querySelector('input[type="radio"]');
            if (radio) radio.checked = true;
        }

        const ratingLabels = {
            1: '1 sao - Chưa hài lòng',
            2: '2 sao - Tạm được',
            3: '3 sao - Hài lòng',
            4: '4 sao - Rất tốt',
            5: '5 sao - Tuyệt vời'
        };

        const starPicker = document.getElementById('star-picker');
        const ratingInput = document.getElementById('review_rating_input');
        const starLabelText = document.getElementById('star-label-text');

        if (starPicker && ratingInput) {
            const starItems = starPicker.querySelectorAll('.star-item');
            
            function renderStars(rating) {
                starItems.forEach(star => {
                    const val = parseInt(star.getAttribute('data-val'));
                    if (val <= rating) {
                        star.classList.add('active');
                    } else {
                        star.classList.remove('active');
                    }
                });
                if (starLabelText && ratingLabels[rating]) {
                    starLabelText.textContent = ratingLabels[rating];
                }
            }

            starItems.forEach(star => {
                star.addEventListener('mouseover', function() {
                    const val = parseInt(this.getAttribute('data-val'));
                    renderStars(val);
                });

                star.addEventListener('mouseout', function() {
                    const currentVal = parseInt(ratingInput.value || 5);
                    renderStars(currentVal);
                });

                star.addEventListener('click', function() {
                    const val = parseInt(this.getAttribute('data-val'));
                    ratingInput.value = val;
                    renderStars(val);
                });
            });

            // Initialize star state
            renderStars(parseInt(ratingInput.value || 5));
        }

        async function likeReview(btn, reviewId) {
            if (!reviewId || btn.dataset.loading === '1') return;
            btn.dataset.loading = '1';

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            try {
                const res = await fetch(`/reviews/${reviewId}/helpful`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });
                const data = await res.json();
                if (res.ok && data && data.success) {
                    btn.classList.toggle('liked', Boolean(data.liked));
                    const countSpan = btn.querySelector('.like-count');
                    if (countSpan) {
                        countSpan.textContent = String(Number(data.helpful_count ?? 0));
                    }
                }
            } catch (err) {
                console.error('Helpful vote error:', err);
            } finally {
                delete btn.dataset.loading;
            }
        }

        /* --- XỬ LÝ GỬI ĐÁNH GIÁ QUA AJAX (HIỂN THỊ NGAY TỨC THÌ TRÊN TRANG) --- */
        const reviewForm = document.getElementById('review-main-form');
        const submitBtn = document.getElementById('review-submit-btn');
        const ajaxAlert = document.getElementById('review-ajax-alert');
        const listContainer = document.getElementById('reviews-list-container');

        if (reviewForm) {
            reviewForm.addEventListener('submit', function(e) {
                e.preventDefault();

                const guestNameInput = document.getElementById('review_guest_name');
                const commentInput = document.getElementById('review_comment');

                if (!guestNameInput || !guestNameInput.value.trim()) {
                    showAjaxAlert('error', 'Vui lòng nhập họ và tên của bạn.');
                    guestNameInput.focus();
                    return;
                }

                if (!commentInput || commentInput.value.trim().length < 2) {
                    showAjaxAlert('error', 'Vui lòng nhập nhận xét chi tiết (ít nhất 2 ký tự).');
                    commentInput.focus();
                    return;
                }

                // Loading State
                const originalBtnHtml = submitBtn.innerHTML;
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span>⏳ Đang đăng đánh giá...</span>';
                submitBtn.style.opacity = '0.7';

                const formData = new FormData(reviewForm);

                fetch(reviewForm.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(async response => {
                    const data = await response.json();
                    if (!response.ok) {
                        let errMsg = data.message || 'Đã có lỗi xảy ra khi lưu đánh giá.';
                        if (data.errors) {
                            const errList = Object.values(data.errors).flat();
                            errMsg = errList.join('<br>');
                        }
                        throw new Error(errMsg);
                    }
                    return data;
                })
                .then(data => {
                    // Hiển thị thông báo thành công
                    showAjaxAlert('success', '🎉 ' + (data.message || 'Đánh giá của bạn đã được đăng thành công!'));

                    // Chèn đánh giá mới vào ngay đầu danh sách
                    if (data.review && listContainer) {
                        const rev = data.review;
                        const initial = (rev.guest_name || 'K').charAt(0).toUpperCase();
                        
                        let starString = '';
                        for (let s = 1; s <= 5; s++) {
                            starString += s <= rev.rating ? '★' : '☆';
                        }

                        const newCard = document.createElement('div');
                        newCard.className = 'review-card';
                        newCard.style.border = '2px solid #10b981';
                        newCard.style.background = '#f0fdf4';
                        newCard.style.animation = 'fadeInReview 0.5s ease';

                        newCard.innerHTML = `
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 6px; flex-wrap: wrap; gap: 6px;">
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <div style="width: 32px; height: 32px; border-radius: 50%; background: #10b981; color: #ffffff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px;">
                                        ${initial}
                                    </div>
                                    <div>
                                        <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                                            <span style="font-weight: 700; font-size: 13.5px; color: #1e293b;">${escapeHtml(rev.guest_name)}</span>
                                            <span style="background: #dcfce7; color: #15803d; border: 1px solid #86efac; font-size: 10.5px; font-weight: 600; padding: 1px 6px; border-radius: 12px; display: inline-flex; align-items: center; gap: 3px;">
                                                ✓ Đã lưu trú
                                            </span>
                                            ${rev.trip_type ? `<span style="background: #f1f5f9; color: #475569; font-size: 11px; padding: 1px 7px; border-radius: 12px;">${escapeHtml(rev.trip_type)}</span>` : ''}
                                            <span style="background: #fef08a; color: #854d0e; font-size: 10.5px; font-weight: 700; padding: 1px 6px; border-radius: 6px;">Vừa đăng</span>
                                        </div>
                                        <div style="font-size: 11px; color: #15803d; font-weight: 600; margin-top: 1px;">
                                            Vừa xong
                                        </div>
                                    </div>
                                </div>
                                <div style="color: #f59e0b; font-size: 12px; font-weight: 700;">
                                    ${starString} <span style="color: #1e293b; margin-left: 2px;">${Number(rev.rating).toFixed(1)}</span>
                                </div>
                            </div>
                            ${rev.title ? `<div style="font-size: 13.5px; font-weight: 700; color: #1e3a8a; margin-bottom: 4px;">"${escapeHtml(rev.title)}"</div>` : ''}
                            <p style="font-size: 13px; color: #1e293b; margin: 0 0 8px 0; line-height: 1.5; font-weight: 500;">
                                ${escapeHtml(rev.comment)}
                            </p>
                            <div style="display: flex; justify-content: flex-end; align-items: center;">
                                <button type="button" class="helpful-btn" data-review-id="${rev.id}" onclick="likeReview(this, ${rev.id})">
                                    <i class="fa-regular fa-thumbs-up" style="font-size: 12px;"></i>
                                    <span>Hữu ích (<span class="like-count">${Number(rev.helpful_count ?? 0)}</span>)</span>
                                </button>
                            </div>
                        `;

                        // Xóa ô placeholder rỗng nếu có
                        const emptyBox = listContainer.querySelector('div[style*="border: 1px dashed"]');
                        if (emptyBox) emptyBox.remove();

                        listContainer.prepend(newCard);

                        // Cuộn mượt tới đánh giá vừa đăng
                        newCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }

                    // Cập nhật số điểm trung bình, nhãn đánh giá, số sao & phân bổ thanh sao
                    if (data.new_avg !== undefined) {
                        const avgEl = document.getElementById('avg-rating-number');
                        if (avgEl) avgEl.textContent = data.new_avg;
                    }
                    if (data.new_total !== undefined) {
                        const totalEl = document.getElementById('total-reviews-count');
                        if (totalEl) totalEl.textContent = data.new_total;
                    }
                    if (data.new_verdict) {
                        const verdictEl = document.getElementById('avg-rating-verdict');
                        if (verdictEl) verdictEl.textContent = data.new_verdict;
                    }
                    const starsEl = document.getElementById('avg-stars-display');
                    if (starsEl && data.new_avg !== undefined) {
                        const rounded = Math.round(parseFloat(data.new_avg) || 0);
                        const totalNum = parseInt(data.new_total || 0, 10);
                        let starsHtml = '';
                        for (let s = 1; s <= 5; s++) {
                            const filled = totalNum > 0 && s <= rounded;
                            starsHtml += `<i class="${filled ? 'fa-solid fa-star' : 'fa-regular fa-star'}" style="color: ${totalNum > 0 ? '#fbbf24' : 'rgba(255,255,255,0.5)'};"></i>`;
                        }
                        starsEl.innerHTML = starsHtml;
                    }
                    const metaRatingEl = document.getElementById('meta-rating-badge');
                    if (metaRatingEl && data.new_avg !== undefined && data.new_total !== undefined) {
                        metaRatingEl.innerHTML = `<i class="fa-solid fa-star" style="color: #f59e0b; margin-right: 4px;"></i>${data.new_avg} (${data.new_total} đánh giá)`;
                    }
                    if (data.rating_counts && data.new_total > 0) {
                        [5, 4, 3, 2, 1].forEach(star => {
                            const cnt = Number(data.rating_counts[star] || 0);
                            const pct = Math.round((cnt / data.new_total) * 100);
                            const bar = document.getElementById('rating-bar-' + star);
                            const cntEl = document.getElementById('rating-count-' + star);
                            if (bar) bar.style.width = pct + '%';
                            if (cntEl) cntEl.textContent = String(cnt);
                        });
                    }

                    // Làm trống ô nhận xét & tiêu đề
                    commentInput.value = '';
                    const titleInput = document.getElementById('review_title');
                    if (titleInput) titleInput.value = '';
                })
                .catch(err => {
                    showAjaxAlert('error', '⚠️ ' + err.message);
                })
                .finally(() => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnHtml;
                    submitBtn.style.opacity = '1';
                });
            });
        }

        function showAjaxAlert(type, message) {
            if (!ajaxAlert) return;
            ajaxAlert.style.display = 'block';
            if (type === 'success') {
                ajaxAlert.style.background = '#ecfdf5';
                ajaxAlert.style.border = '1.5px solid #10b981';
                ajaxAlert.style.color = '#065f46';
            } else {
                ajaxAlert.style.background = '#fef2f2';
                ajaxAlert.style.border = '1.5px solid #f87171';
                ajaxAlert.style.color = '#991b1b';
            }
            ajaxAlert.style.padding = '10px 14px';
            ajaxAlert.style.borderRadius = '8px';
            ajaxAlert.style.fontSize = '13px';
            ajaxAlert.style.fontWeight = '600';
            ajaxAlert.innerHTML = message;
        }

        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function applyRoomDetailTheme(isDark, animate = false) {
            document.body.classList.toggle('room-dark-active', isDark);
            document.documentElement.classList.toggle('ks3m-site-dark', isDark);
            const btn = document.getElementById('btnToggleDarkCards');
            const icon = document.getElementById('themeToggleIcon');
            if (icon) {
                if (animate) {
                    icon.classList.remove('theme-spin-animate');
                    void icon.offsetWidth;
                    icon.classList.add('theme-spin-animate');
                    setTimeout(() => {
                        icon.textContent = isDark ? '☀️' : '🌙';
                    }, 140);
                } else {
                    icon.textContent = isDark ? '☀️' : '🌙';
                }
            }
            if (btn) {
                btn.classList.toggle('active', isDark);
                btn.setAttribute('title', isDark ? 'Chuyển về Nền Sáng' : 'Chuyển sang Nền Tối');
            }
        }

        function toggleRoomDetailTheme() {
            const nextDark = !document.body.classList.contains('room-dark-active');
            localStorage.setItem('ql_dpks_cards_theme', nextDark ? 'dark' : 'light');
            applyRoomDetailTheme(nextDark, true);
            window.dispatchEvent(new CustomEvent('ks3m-theme-changed', { detail: { dark: nextDark } }));
        }

        document.addEventListener('DOMContentLoaded', function () {
            const savedTheme = localStorage.getItem('ql_dpks_cards_theme');
            applyRoomDetailTheme(savedTheme === 'dark', false);
        });
    </script>

    @include('components.vietqr-payment-modal')
    @include('components.footer')
    @include('components.chatbot-bubble')
</body>
</html>
