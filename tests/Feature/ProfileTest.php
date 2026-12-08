<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create([
            'name' => 'Nguyễn Minh Hoàng',
            'phone' => '0912345678',
            'wallet_balance' => 500000,
        ]);

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response->assertOk();
        $response->assertSee('Nguyễn Minh Hoàng');
        $response->assertSee('0912345678');
        $response->assertSee('500.000đ');
        $response->assertSee('Số dư ví:');
        $response->assertSee('Thành viên Đồng Priority');
        $response->assertSee('0 Điểm');
        $response->assertSee('Thẻ & Ngân hàng của tôi');
        $response->assertSee('Hoàn tiền & Hủy phòng');
        $response->assertSee('Mới!');
        $response->assertSee('togglePortalTheme', false);
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('Test User', $user->name);
        $this->assertSame('test@example.com', $user->email);
        $this->assertNull($user->email_verified_at);
    }

    public function test_extended_profile_details_and_bank_card_can_be_updated(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Nguyễn Minh Hoàng',
                'email' => $user->email,
                'phone' => '0912345678',
                'date_of_birth' => '1998-05-20',
                'gender' => 'male',
                'cccd' => '079200012345',
                'address' => '123 Lê Lợi, Quận 1, TP. Hồ Chí Minh',
                'payment_method_type' => 'bank',
                'bank_name' => 'TPBank',
                'bank_account_number' => '10002046759',
                'bank_account_holder' => 'nguyen minh hoang',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('Nguyễn Minh Hoàng', $user->name);
        $this->assertSame('0912345678', $user->phone);
        $this->assertSame('1998-05-20', $user->date_of_birth?->format('Y-m-d'));
        $this->assertSame('male', $user->gender);
        $this->assertSame('079200012345', $user->cccd);
        $this->assertSame('123 Lê Lợi, Quận 1, TP. Hồ Chí Minh', $user->address);
        $this->assertSame('bank', $user->payment_method_type);
        $this->assertSame('TPBank', $user->bank_name);
        $this->assertSame('10002046759', $user->bank_account_number);
        $this->assertSame('NGUYEN MINH HOANG', $user->bank_account_holder);
        $this->assertSame(100, $user->profile_completion);
    }

    public function test_invalid_cccd_and_gender_are_rejected_when_updating_profile(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->patch('/profile', [
                'name' => $user->name,
                'email' => $user->email,
                'cccd' => '123',
                'gender' => 'invalid_option',
                'date_of_birth' => '2999-01-01',
            ]);

        $response
            ->assertSessionHasErrors(['cccd', 'gender', 'date_of_birth'])
            ->assertRedirect('/profile');
    }

    public function test_email_verification_status_is_unchanged_when_the_email_address_is_unchanged(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => $user->email,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    public function test_user_can_delete_their_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->delete('/profile', [
                'password' => 'password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertNull($user->fresh());
    }

    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->delete('/profile', [
                'password' => 'wrong-password',
            ]);

        $response
            ->assertSessionHasErrorsIn('userDeletion', 'password')
            ->assertRedirect('/profile');

        $this->assertNotNull($user->fresh());
    }

    public function test_customer_avatar_does_not_fallback_to_stray_file_and_updates_with_unique_url(): void
    {
        $customer = User::factory()->create([
            'role' => 'customer',
            'avatar' => null,
        ]);

        $strayPath = public_path("uploads/avatars/avatar_{$customer->id}.jpg");
        if (! is_dir(dirname($strayPath))) {
            mkdir(dirname($strayPath), 0755, true);
        }
        $hadStrayBefore = file_exists($strayPath);
        if (! $hadStrayBefore) {
            file_put_contents($strayPath, 'stray-admin-image');
        }

        try {
            $this->assertNull($customer->avatar_url);

            $firstUpload = UploadedFile::fake()->image('first-avatar.jpg', 120, 120);
            $this->actingAs($customer)
                ->patch('/profile', [
                    'name' => $customer->name,
                    'email' => $customer->email,
                    'avatar' => $firstUpload,
                ])
                ->assertSessionHasNoErrors()
                ->assertRedirect('/profile');

            $customer->refresh();
            $firstAvatarPath = $customer->avatar;
            $firstAvatarUrl = $customer->avatar_url;

            $this->assertNotNull($firstAvatarPath);
            $this->assertNotNull($firstAvatarUrl);
            $this->assertFileExists(public_path($firstAvatarPath));

            $secondUpload = UploadedFile::fake()->image('second-avatar.png', 140, 140);
            $this->actingAs($customer)
                ->patch('/profile', [
                    'name' => $customer->name,
                    'email' => $customer->email,
                    'avatar' => $secondUpload,
                ])
                ->assertSessionHasNoErrors()
                ->assertRedirect('/profile');

            $customer->refresh();
            $secondAvatarPath = $customer->avatar;
            $secondAvatarUrl = $customer->avatar_url;

            $this->assertNotNull($secondAvatarPath);
            $this->assertNotSame($firstAvatarPath, $secondAvatarPath);
            $this->assertNotSame($firstAvatarUrl, $secondAvatarUrl);
            $this->assertFileDoesNotExist(public_path($firstAvatarPath));
            $this->assertFileExists(public_path($secondAvatarPath));
        } finally {
            if (! $hadStrayBefore && file_exists($strayPath)) {
                @unlink($strayPath);
            }
            foreach (glob(public_path("uploads/avatars/avatar_{$customer->id}_*")) ?: [] as $uploaded) {
                @unlink($uploaded);
            }
        }
    }
}
