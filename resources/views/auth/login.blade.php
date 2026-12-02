@php
    $srcImg = 'C:\Users\admin\.gemini\antigravity-ide\brain\0bb787de-2ce2-44cd-8bf5-40a5a836034f\hotel_painting_bg_1792163772122.jpg';
    $destImg = public_path('images/hotel_painting_bg.jpg');
    if (!file_exists($destImg) && file_exists($srcImg)) {
        if (!is_dir(public_path('images'))) {
            @mkdir(public_path('images'), 0777, true);
        }
        @copy($srcImg, $destImg);
    }
@endphp
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - Khách sạn 3 miền</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { margin: 0; padding: 0; font-family: 'Montserrat', sans-serif; height: 100vh; overflow: hidden; }
        .split-layout { display: flex; height: 100vh; width: 100vw; }
        
        /* Cột trái (Hình ảnh Khách sạn Nghệ thuật Hội họa) */
        .left-pane { 
            flex: 1; 
            background: url('{{ asset('images/hotel_painting_bg.jpg') }}') center/cover no-repeat; 
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 48px;
            color: #fff;
        }
        .left-pane::before {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.65) 0%, rgba(30, 58, 138, 0.25) 50%, rgba(15, 23, 42, 0.75) 100%);
            z-index: 1;
        }
        .left-content { position: relative; z-index: 2; }
        .logo { font-family: 'Playfair Display', serif; font-size: 28px; font-weight: 700; text-decoration: none; color: #fff; letter-spacing: 1px; }
        .quote-box { margin-bottom: 20px; }
        .quote-text { font-size: 24px; font-weight: 500; line-height: 1.5; margin-bottom: 16px; max-width: 500px; font-family: 'Playfair Display', serif; }
        .quote-author { font-size: 15px; opacity: 0.8; }
        .copyright { font-size: 13px; opacity: 0.6; }

        /* Cột phải (Form) */
        .right-pane {
            flex: 1;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            overflow-y: auto;
        }
        .form-container { width: 100%; max-width: 420px; }
        .form-header { text-align: center; margin-bottom: 40px; }
        .form-header h2 { font-size: 28px; color: #1a365d; margin: 0 0 12px 0; font-weight: 700; }
        .form-header p { color: #64748b; margin: 0; font-size: 15px; }
        
        .form-group { margin-bottom: 20px; position: relative; }
        .form-group label { display: block; margin-bottom: 8px; font-size: 14px; font-weight: 600; color: #334155; }
        .form-control { width: 100%; box-sizing: border-box; padding: 14px 16px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 15px; font-family: 'Montserrat', sans-serif; transition: 0.3s; background: #f8fafc; }
        .form-control:focus { border-color: #1a365d; background: #fff; outline: none; box-shadow: 0 0 0 4px rgba(26,54,93,0.1); }
        
        .options-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; font-size: 14px; }
        .remember-me { display: flex; align-items: center; gap: 8px; color: #475569; cursor: pointer; }
        .forgot-pwd { color: #1a365d; text-decoration: none; font-weight: 600; transition: 0.2s; }
        .forgot-pwd:hover { text-decoration: underline; }
        
        .btn-submit { width: 100%; padding: 14px; background: #1a365d; color: #fff; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: 0.3s; box-shadow: 0 4px 12px rgba(26,54,93,0.2); }
        .btn-submit:hover { background: #1e40af; transform: translateY(-1px); box-shadow: 0 6px 16px rgba(26,54,93,0.3); }
        
        .divider { display: flex; align-items: center; text-align: center; margin: 24px 0; color: #94a3b8; font-size: 14px; }
        .divider::before, .divider::after { content: ''; flex: 1; border-bottom: 1px solid #e2e8f0; }
        .divider span { padding: 0 16px; }
        
        .btn-google { width: 100%; padding: 14px; background: #fff; color: #334155; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 15px; font-weight: 600; cursor: pointer; transition: 0.3s; display: flex; align-items: center; justify-content: center; gap: 12px; }
        .btn-google:hover { background: #f8fafc; border-color: #cbd5e1; }
        .btn-google img { width: 20px; height: 20px; }
        
        .auth-footer { margin-top: 32px; text-align: center; font-size: 15px; color: #64748b; }
        .auth-footer a { color: #1a365d; text-decoration: none; font-weight: 600; }
        .auth-footer a:hover { text-decoration: underline; }
        
        .error-msg { color: #dc2626; font-size: 13px; margin-top: 6px; }

        @media (max-width: 900px) {
            .left-pane { display: none; }
        }
    </style>
</head>
<body>
    <div class="split-layout">
        <!-- BÊN TRÁI: Hình ảnh Khách sạn -->
        <div class="left-pane">
            <div class="left-content">
                <a href="/" class="logo" style="display: inline-block;">
                    <img src="{{ asset('images/logo-ks3m-cropped.png') }}" alt="Khách Sạn 3 Miền" style="height: 78px; width: auto; object-fit: contain; filter: drop-shadow(0 3px 10px rgba(0,0,0,0.5));">
                </a>
            </div>
            <div class="left-content quote-box">
                <div class="quote-text">"Trải nghiệm không gian nghỉ dưỡng đẳng cấp và dịch vụ hoàn hảo nhất cho kỳ nghỉ của bạn."</div>
                <div class="quote-author">— Khách sạn 3 miền</div>
            </div>
            <div class="left-content copyright">
                &copy; 2026 Khách sạn 3 miền. All rights reserved.
            </div>
        </div>

        <!-- BÊN PHẢI: Form Đăng nhập -->
        <div class="right-pane">
            <div class="form-container">
                <div class="form-header">
                    <h2>Đăng nhập</h2>
                    <p>Chào mừng trở lại! Vui lòng nhập thông tin của bạn.</p>
                </div>

                @if(session('google_error'))
                    <div style="background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; padding: 12px 14px; border-radius: 8px; font-size: 13.5px; margin-bottom: 18px; font-weight: 500;">
                        {{ session('google_error') }}
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="name@example.com" value="{{ old('email') }}" required autofocus>
                        @error('email')
                            <div class="error-msg">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Mật khẩu *</label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
                        @error('password')
                            <div class="error-msg">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="options-row">
                        <label class="remember-me">
                            <input type="checkbox" name="remember"> Ghi nhớ đăng nhập
                        </label>
                        <a href="#" class="forgot-pwd">Quên mật khẩu?</a>
                    </div>
                    
                    <button type="submit" class="btn-submit">Đăng nhập</button>
                </form>

                <div class="divider">
                    <span>Hoặc tiếp tục với</span>
                </div>

                <a href="{{ route('auth.google.redirect') }}" class="btn-google" style="text-decoration: none; box-sizing: border-box;">
                    <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google">
                    <span>Đăng nhập với Google</span>
                </a>
                
                <div class="auth-footer">
                    Chưa có tài khoản? <a href="{{ route('register') }}">Đăng ký miễn phí</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
