<?php

namespace Tests\Feature;

use App\Models\Guest;
use App\Models\Notification;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerNotificationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_customer_does_not_see_unrelated_or_null_user_notifications(): void
    {
        $otherGuest = Guest::create([
            'name' => 'Khách Khác',
            'email' => 'other-guest@example.com',
        ]);

        $otherReservation = Reservation::create([
            'guest_id' => $otherGuest->id,
            'source' => 'Direct',
            'status' => 'Pending',
            'check_in_expected' => now()->addDays(2),
            'check_out_expected' => now()->addDays(4),
        ]);

        Notification::create([
            'user_id' => null,
            'reservation_id' => null,
            'type' => 'success',
            'title' => 'ĐẶT PHÒNG THÀNH CÔNG!',
            'message' => 'Mã đơn: #15 phòng số 1901 không thuộc về khách mới.',
            'action_url' => '/my-bookings',
            'is_read' => false,
        ]);

        Notification::create([
            'user_id' => null,
            'reservation_id' => $otherReservation->id,
            'type' => 'success',
            'title' => 'ĐẶT PHÒNG THÀNH CÔNG!',
            'message' => 'Đơn của khách khác không được lộ ra.',
            'action_url' => '/my-bookings',
            'is_read' => false,
        ]);

        $newCustomer = User::factory()->create([
            'email' => 'new-customer@example.com',
            'role' => User::ROLE_CUSTOMER,
        ]);

        $response = $this->actingAs($newCustomer)->get(route('my.bookings'));

        $response->assertOk();
        $response->assertDontSee('Mã đơn: #15 phòng số 1901 không thuộc về khách mới.');
        $response->assertDontSee('Đơn của khách khác không được lộ ra.');
    }

    public function test_customer_sees_own_notifications_and_matched_email_guest_notifications(): void
    {
        $customer = User::factory()->create([
            'email' => 'customer@example.com',
            'role' => User::ROLE_CUSTOMER,
        ]);

        $matchingGuest = Guest::create([
            'name' => 'Khách Đã Đặt Trước',
            'email' => 'customer@example.com',
        ]);

        $matchingReservation = Reservation::create([
            'guest_id' => $matchingGuest->id,
            'source' => 'Direct',
            'status' => 'Pending',
            'check_in_expected' => now()->addDays(3),
            'check_out_expected' => now()->addDays(5),
        ]);

        Notification::create([
            'user_id' => $customer->id,
            'reservation_id' => null,
            'type' => 'success',
            'title' => 'ĐẶT PHÒNG THÀNH CÔNG!',
            'message' => 'Thông báo riêng của tài khoản khách hàng.',
            'action_url' => '/my-bookings',
            'is_read' => false,
        ]);

        Notification::create([
            'user_id' => null,
            'reservation_id' => $matchingReservation->id,
            'type' => 'success',
            'title' => 'ĐẶT PHÒNG THÀNH CÔNG!',
            'message' => 'Thông báo đơn đặt phòng trùng email trước khi đăng nhập.',
            'action_url' => '/my-bookings',
            'is_read' => false,
        ]);

        $response = $this->actingAs($customer)->get(route('my.bookings'));

        $response->assertOk();
        $response->assertSee('Thông báo riêng của tài khoản khách hàng.');
        $response->assertSee('Thông báo đơn đặt phòng trùng email trước khi đăng nhập.');
    }
}
