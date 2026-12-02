<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Throwable;

class GoogleAuthController extends Controller
{
    /**
     * Redirect the user to Google's OAuth 2.0 consent screen.
     */
    public function redirect(Request $request): RedirectResponse
    {
        $clientId = $this->cleanConfigValue(config('services.google.client_id'));
        $clientSecret = $this->cleanConfigValue(config('services.google.client_secret'));

        if ($clientId === '' || $clientSecret === '') {
            return redirect()
                ->route('login')
                ->with('google_error', 'Đăng nhập Google chưa được cấu hình (vui lòng thêm GOOGLE_CLIENT_ID và GOOGLE_CLIENT_SECRET).');
        }

        $state = Str::random(40);
        $request->session()->put('google_oauth_state', $state);

        $query = http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => $this->resolveRedirectUri(),
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
            'access_type' => 'online',
        ]);

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?' . $query);
    }

    /**
     * Handle Google's OAuth 2.0 callback for both registration and sign-in.
     */
    public function callback(Request $request): RedirectResponse
    {
        if ($request->filled('error')) {
            return redirect()
                ->route('login')
                ->with('google_error', 'Bạn đã hủy đăng nhập bằng tài khoản Google.');
        }

        $expectedState = (string) $request->session()->pull('google_oauth_state', '');
        $receivedState = (string) $request->input('state', '');

        if ($expectedState === '' || $receivedState === '' || ! hash_equals($expectedState, $receivedState)) {
            return redirect()
                ->route('login')
                ->with('google_error', 'Phiên xác thực Google không hợp lệ hoặc đã hết hạn. Vui lòng thử lại.');
        }

        $code = trim((string) $request->input('code', ''));
        if ($code === '') {
            return redirect()
                ->route('login')
                ->with('google_error', 'Không nhận được mã xác thực từ Google. Vui lòng thử lại.');
        }

        $clientId = $this->cleanConfigValue(config('services.google.client_id'));
        $clientSecret = $this->cleanConfigValue(config('services.google.client_secret'));
        if ($clientId === '' || $clientSecret === '') {
            return redirect()
                ->route('login')
                ->with('google_error', 'Cấu hình Google OAuth trên hệ thống chưa đầy đủ.');
        }

        try {
            $tokenResponse = Http::asForm()
                ->timeout(15)
                ->post('https://oauth2.googleapis.com/token', [
                    'code' => $code,
                    'client_id' => $clientId,
                    'client_secret' => $clientSecret,
                    'redirect_uri' => $this->resolveRedirectUri(),
                    'grant_type' => 'authorization_code',
                ]);

            if (! $tokenResponse->successful()) {
                Log::warning('Google OAuth token exchange failed', [
                    'status' => $tokenResponse->status(),
                ]);

                return redirect()
                    ->route('login')
                    ->with('google_error', 'Không thể kết nối xác thực với Google. Vui lòng thử lại sau.');
            }

            $accessToken = (string) $tokenResponse->json('access_token', '');
            if ($accessToken === '') {
                return redirect()
                    ->route('login')
                    ->with('google_error', 'Google không trả về token đăng nhập hợp lệ.');
            }

            $profileResponse = Http::withToken($accessToken)
                ->timeout(15)
                ->get('https://openidconnect.googleapis.com/v1/userinfo');

            if (! $profileResponse->successful()) {
                Log::warning('Google OAuth userinfo fetch failed', [
                    'status' => $profileResponse->status(),
                ]);

                return redirect()
                    ->route('login')
                    ->with('google_error', 'Không thể lấy thông tin tài khoản từ Google. Vui lòng thử lại.');
            }

            $googleUser = $profileResponse->json();
        } catch (Throwable $e) {
            Log::error('Google OAuth exception: ' . $e->getMessage());

            return redirect()
                ->route('login')
                ->with('google_error', 'Quá trình đăng nhập Google gặp sự cố kết nối. Vui lòng thử lại.');
        }

        $email = strtolower(trim((string) ($googleUser['email'] ?? '')));
        $googleId = trim((string) ($googleUser['sub'] ?? ''));
        $emailVerified = (bool) ($googleUser['email_verified'] ?? true);

        if ($email === '' || ! $emailVerified) {
            return redirect()
                ->route('login')
                ->with('google_error', 'Tài khoản Google chưa xác minh địa chỉ email.');
        }

        User::ensureProfileColumns();
        $hasGoogleIdCol = Schema::hasColumn('users', 'google_id');
        $hasAvatarCol = Schema::hasColumn('users', 'avatar');

        $user = null;
        if ($hasGoogleIdCol && $googleId !== '') {
            $user = User::where('google_id', $googleId)->first();
        }
        if (! $user) {
            $user = User::where('email', $email)->first();
        }

        $displayName = trim((string) ($googleUser['name'] ?? ''));
        if ($displayName === '') {
            $displayName = Str::before($email, '@');
        }

        $picture = trim((string) ($googleUser['picture'] ?? ''));
        $safePicture = str_starts_with($picture, 'https://') ? $picture : null;

        if ($user) {
            $dirty = false;
            if ($hasGoogleIdCol && $googleId !== '' && empty($user->google_id)) {
                $user->google_id = $googleId;
                $dirty = true;
            }
            if ($user->email_verified_at === null) {
                $user->email_verified_at = now();
                $dirty = true;
            }
            if ($hasAvatarCol && empty($user->avatar) && $safePicture !== null) {
                $user->avatar = $safePicture;
                $dirty = true;
            }
            if ($dirty) {
                $user->save();
            }
        } else {
            $createData = [
                'name' => $displayName,
                'email' => $email,
                'password' => Hash::make(Str::random(32)),
                'role' => User::ROLE_CUSTOMER,
            ];
            if ($hasGoogleIdCol && $googleId !== '') {
                $createData['google_id'] = $googleId;
            }
            if ($hasAvatarCol && $safePicture !== null) {
                $createData['avatar'] = $safePicture;
            }

            $user = new User($createData);
            $user->email_verified_at = now();
            $user->save();
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'));
        }

        return redirect()->intended(route('home'))->with('success', 'Đăng nhập bằng Google thành công! Chào mừng ' . $user->name . '.');
    }

    /**
     * Resolve the configured OAuth redirect URI or default to the named callback route.
     */
    private function resolveRedirectUri(): string
    {
        $configured = $this->cleanConfigValue(config('services.google.redirect'));

        return $configured !== '' ? $configured : route('auth.google.callback');
    }

    /**
     * Strip accidental surrounding quotes and whitespace from environment config values.
     */
    private function cleanConfigValue(mixed $value): string
    {
        return trim((string) $value, " \t\n\r\0\x0B\"'");
    }
}
