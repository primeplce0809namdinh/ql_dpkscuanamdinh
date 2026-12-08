@props([
    'title' => 'Tài Khoản Khách Hàng - Khách sạn 3 miền',
])

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <script src="https://cdn.tailwindcss.com"></script>
    @include('components.portal-theme-sync')
    <style>
        body { font-family: 'Montserrat', sans-serif; background-color: #f8fafc; color: #1e293b; }
        .serif-font { font-family: 'Playfair Display', serif; }
        .header { background-color: #1a365d; padding: 18px 0; }
        .header a.logo { color: #fff; font-size: 22px; font-weight: 700; text-decoration: none; font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between">
    @include('components.flash-notification')

    <header class="header">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center gap-4">
            <a href="{{ route('home') }}" class="logo" style="display: flex; align-items: center; text-decoration: none;" title="Khách Sạn 3 Miền">
                <img src="{{ asset('images/logo-ks3m-cropped.png') }}" alt="Khách Sạn 3 Miền" style="height: 52px; width: auto; object-fit: contain;">
            </a>
            <div class="flex items-center gap-3 flex-wrap">
                <a href="{{ route('home') }}" class="text-white text-sm hover:underline whitespace-nowrap mr-1">&larr; Về trang chủ</a>
                @auth
                    <x-member-account-menu variant="dark" />
                @endauth
                <button type="button" data-portal-theme-btn onclick="togglePortalTheme()" class="portal-theme-btn portal-theme-btn--dark-header" title="Chuyển chế độ Nền Tối / Sáng" aria-label="Chuyển chế độ Nền Tối / Sáng">
                    <span data-portal-theme-icon>🌙</span>
                </button>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex-grow w-full">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <aside class="lg:col-span-3 lg:sticky lg:top-6">
                <x-member-account-menu mode="sidebar" />
            </aside>

            <div class="lg:col-span-9 min-w-0">
                {{ $slot }}
            </div>
        </div>
    </main>

    @include('components.footer')

    {{ $modals ?? '' }}
    @include('components.chatbot-bubble')
</body>
</html>
