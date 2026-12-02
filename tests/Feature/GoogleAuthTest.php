<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GoogleAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_google_redirect_fails_gracefully_when_not_configured(): void
    {
        config([
            'services.google.client_id' => null,
            'services.google.client_secret' => null,
        ]);

        $response = $this->get(route('auth.google.redirect'));

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('google_error');
        $this->assertGuest();
    }

    public function test_google_redirect_sends_user_to_google_oauth_with_state(): void
    {
        config([
            'services.google.client_id' => 'test-google-client-id',
            'services.google.client_secret' => 'test-google-secret',
            'services.google.redirect' => 'https://example.com/auth/google/callback',
        ]);

        $response = $this->get(route('auth.google.redirect'));

        $response->assertRedirect();
        $location = (string) $response->headers->get('Location');
        $this->assertStringStartsWith('https://accounts.google.com/o/oauth2/v2/auth?', $location);
        $this->assertStringContainsString('client_id=test-google-client-id', $location);
        $this->assertStringContainsString('redirect_uri=https%3A%2F%2Fexample.com%2Fauth%2Fgoogle%2Fcallback', $location);
        $this->assertNotEmpty(session('google_oauth_state'));
    }

    public function test_google_redirect_strips_accidental_quotes_from_config_values(): void
    {
        config([
            'services.google.client_id' => '"quoted-client-id"',
            'services.google.client_secret' => "'quoted-client-secret'",
            'services.google.redirect' => '"https://example.com/auth/google/callback"',
        ]);

        $response = $this->get(route('auth.google.redirect'));

        $response->assertRedirect();
        $location = (string) $response->headers->get('Location');
        $this->assertStringContainsString('client_id=quoted-client-id', $location);
        $this->assertStringNotContainsString('%22', $location);
        $this->assertStringContainsString('redirect_uri=https%3A%2F%2Fexample.com%2Fauth%2Fgoogle%2Fcallback', $location);
    }

    public function test_google_callback_rejects_invalid_state(): void
    {
        config([
            'services.google.client_id' => 'test-google-client-id',
            'services.google.client_secret' => 'test-google-secret',
        ]);

        $response = $this->withSession(['google_oauth_state' => 'expected-state'])
            ->get(route('auth.google.callback', [
                'state' => 'wrong-state',
                'code' => 'fake-code',
            ]));

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('google_error');
        $this->assertGuest();
    }

    public function test_google_callback_registers_and_logs_in_new_customer(): void
    {
        config([
            'services.google.client_id' => 'test-google-client-id',
            'services.google.client_secret' => 'test-google-secret',
            'services.google.redirect' => 'https://example.com/auth/google/callback',
        ]);

        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response([
                'access_token' => 'fake-access-token',
                'token_type' => 'Bearer',
            ], 200),
            'https://openidconnect.googleapis.com/v1/userinfo' => Http::response([
                'sub' => 'google-uid-123456',
                'name' => 'Lê Anh Tiến',
                'email' => 'leanhtien@gmail.com',
                'email_verified' => true,
                'picture' => 'https://lh3.googleusercontent.com/a/example-avatar',
            ], 200),
        ]);

        $response = $this->withSession(['google_oauth_state' => 'valid-state'])
            ->get(route('auth.google.callback', [
                'state' => 'valid-state',
                'code' => 'auth-code-123',
            ]));

        $response->assertRedirect(route('home'));
        $this->assertAuthenticated();

        $user = User::where('email', 'leanhtien@gmail.com')->first();
        $this->assertNotNull($user);
        $this->assertSame('Lê Anh Tiến', $user->name);
        $this->assertSame('google-uid-123456', $user->google_id);
        $this->assertSame(User::ROLE_CUSTOMER, $user->role);
        $this->assertNotNull($user->email_verified_at);
        $this->assertSame('https://lh3.googleusercontent.com/a/example-avatar', $user->avatar);
    }

    public function test_google_callback_links_existing_user_and_preserves_role(): void
    {
        config([
            'services.google.client_id' => 'test-google-client-id',
            'services.google.client_secret' => 'test-google-secret',
        ]);

        $admin = User::factory()->admin()->create([
            'email' => 'admin@gmail.com',
            'google_id' => null,
            'avatar' => 'uploads/avatars/custom_admin.jpg',
        ]);

        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response([
                'access_token' => 'fake-access-token',
            ], 200),
            'https://openidconnect.googleapis.com/v1/userinfo' => Http::response([
                'sub' => 'google-uid-admin',
                'name' => 'Google Admin Name',
                'email' => 'admin@gmail.com',
                'email_verified' => true,
                'picture' => 'https://lh3.googleusercontent.com/a/admin-google-pic',
            ], 200),
        ]);

        $response = $this->withSession(['google_oauth_state' => 'admin-state'])
            ->get(route('auth.google.callback', [
                'state' => 'admin-state',
                'code' => 'admin-code',
            ]));

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $admin->refresh();
        $this->assertSame('google-uid-admin', $admin->google_id);
        $this->assertSame(User::ROLE_ADMIN, $admin->role);
        $this->assertSame('uploads/avatars/custom_admin.jpg', $admin->avatar);
        $this->assertSame(1, User::where('email', 'admin@gmail.com')->count());
    }
}
