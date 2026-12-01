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
}
