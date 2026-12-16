<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $response = $this->get('/admin/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_regular_user_cannot_access_admin_dashboard(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
        ]);

        $response = $this->actingAs($user)->get('/admin/dashboard');

        $response->assertStatus(403);
    }

    public function test_admin_can_access_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Bảng Điều Khiển Quản Trị');
    }

    public function test_admin_can_access_room_types_and_rooms_and_reservations(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin/room-types')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/rooms')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/reservations')->assertStatus(200);
    }

    public function test_customer_can_access_my_bookings(): void
    {
        $customer = User::factory()->create([
            'role' => 'customer',
        ]);

        $response = $this->actingAs($customer)->get('/my-bookings');

        $response->assertStatus(200);
        $response->assertSee('Lịch Sử Đặt Phòng Của Tôi');
    }

    public function test_admin_can_promote_user_to_admin_and_non_admin_is_forbidden(): void
    {
        $admin = User::factory()->admin()->create();
        $regularUser = User::factory()->create([
            'email' => 'promote-me@example.com',
            'role' => User::ROLE_USER,
        ]);
        $otherCustomer = User::factory()->create([
            'email' => 'promote-by-email@example.com',
            'role' => User::ROLE_CUSTOMER,
        ]);

        // User thường không được phép tự nâng quyền hay gọi route phân quyền
        $this->actingAs($regularUser)
            ->post(route('admin.users.role', $regularUser->id), ['role' => User::ROLE_ADMIN])
            ->assertStatus(403);

        $this->actingAs($regularUser)
            ->post(route('admin.users.promote-by-email'), ['email' => $otherCustomer->email])
            ->assertStatus(403);

        // Trang danh sách người dùng hiển thị nút nâng quyền nổi bật
        $usersPage = $this->actingAs($admin)->get(route('admin.users.index'));
        $usersPage->assertOk();
        $usersPage->assertSee('Nâng lên Admin');

        // Admin nâng phân quyền từng dòng từ user -> admin
        $this->actingAs($admin)
            ->post(route('admin.users.role', $regularUser->id), ['role' => User::ROLE_ADMIN])
            ->assertRedirect();

        $this->assertTrue($regularUser->fresh()->isAdmin());
        $this->actingAs($regularUser->fresh())->get('/admin/dashboard')->assertOk();

        // Admin nâng phân quyền nhanh theo email từ customer -> admin
        $this->actingAs($admin)
            ->post(route('admin.users.promote-by-email'), ['email' => $otherCustomer->email])
            ->assertRedirect();

        $this->assertTrue($otherCustomer->fresh()->isAdmin());

        // Lệnh Artisan user:make-admin cũng nâng/hạ quyền chuẩn xác
        $thirdUser = User::factory()->create(['email' => 'cli-user@example.com', 'role' => User::ROLE_USER]);
        $this->artisan('user:make-admin', ['email' => $thirdUser->email])->assertExitCode(0);
        $this->assertTrue($thirdUser->fresh()->isAdmin());
    }
}
