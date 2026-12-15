<?php

namespace Tests\Feature;

use App\Models\Guest;
use App\Models\Invoice;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PromoCodeBookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_room_detail_page_shows_promo_input_and_suggestions_without_auto_applied_voucher(): void
    {
        $user = User::factory()->create(['role' => 'customer']);
        $roomType = RoomType::create([
            'name' => 'Khách sạn JW Marriott - Presidential Suite',
            'category' => 'Siêu cao cấp',
            'location' => 'Phú Quốc, Việt Nam',
            'price_per_day' => 2000000,
            'capacity' => 2,
        ]);

        Room::create([
            'room_type_id' => $roomType->id,
            'room_number' => '101',
            'floor' => 'Tầng 1',
            'status' => 'Clean',
        ]);

        $response = $this->actingAs($user)->get(route('rooms.show', $roomType->id));

        $response->assertStatus(200);
        $response->assertSee('id="promo_code_input"', false);
        $response->assertSee('Đề xuất cho bạn', false);
        $response->assertDontSee('type="hidden" name="applied_voucher"', false);
    }

    public function test_promo_code_validation_endpoint_evaluates_valid_and_ineligible_codes(): void
    {
        $roomType = RoomType::create([
            'name' => 'Khách sạn Mường Thanh - Phòng Tiêu Chuẩn',
            'category' => 'Tiện nghi',
            'location' => 'Nha Trang, Việt Nam',
            'price_per_day' => 1000000,
            'capacity' => 2,
        ]);

        $this->postJson(route('promo-codes.validate'), [
            'code' => 'EARLYBIRD',
            'room_type_id' => $roomType->id,
            'start_date' => '2026-12-10',
            'end_date' => '2026-12-12',
            'rent_type' => 'custom',
        ])->assertOk()->assertJson([
            'valid' => true,
            'code' => 'EARLYBIRD',
            'discount_amount' => 300000,
            'nights' => 2,
        ]);

        $this->postJson(route('promo-codes.validate'), [
            'code' => 'SUMMER20',
            'room_type_id' => $roomType->id,
            'start_date' => '2026-12-10',
            'end_date' => '2026-12-11',
            'rent_type' => 'day',
        ])->assertOk()->assertJson([
            'valid' => false,
            'code' => 'SUMMER20',
            'discount_amount' => 0,
        ]);

        $this->postJson(route('promo-codes.validate'), [
            'code' => 'SUMMER20',
            'room_type_id' => $roomType->id,
            'start_date' => '2026-12-10',
            'end_date' => '2026-12-13',
            'rent_type' => 'custom',
        ])->assertOk()->assertJson([
            'valid' => true,
            'code' => 'SUMMER20',
            'discount_amount' => 600000,
            'nights' => 3,
        ]);
    }

    public function test_customer_can_book_with_self_applied_promo_code_and_invoice_records_discount(): void
    {
        $user = User::factory()->create(['role' => 'customer']);
        $roomType = RoomType::create([
            'name' => 'Khách sạn Colline Đà Lạt - Deluxe Premium Room',
            'category' => 'Cao cấp',
            'location' => 'Đà Lạt, Việt Nam',
            'price_per_day' => 2000000,
            'capacity' => 2,
        ]);

        $room = Room::create([
            'room_type_id' => $roomType->id,
            'room_number' => '201',
            'floor' => 'Tầng 2',
            'status' => 'Clean',
        ]);

        $response = $this->actingAs($user)->post(route('rooms.book', $roomType->id), [
            'name' => 'Nguyễn Văn A',
            'phone' => '0901234567',
            'email' => $user->email,
            'start_date' => '2026-12-15',
            'end_date' => '2026-12-16',
            'check_in_time' => '14:00',
            'check_out_time' => '12:00',
            'room_id' => $room->id,
            'rent_type' => 'day',
            'applied_voucher' => 'EARLYBIRD',
            'payment_method' => 'counter',
        ]);

        $response->assertRedirect(route('my.bookings'));

        $invoice = Invoice::first();
        $this->assertNotNull($invoice);
        $this->assertEquals(2000000.0, (float) $invoice->room_charge);
        $this->assertEquals(300000.0, (float) $invoice->discount);
        $this->assertEquals(1700000.0, (float) $invoice->gross_total);
    }

    public function test_customer_can_book_without_promo_code_and_discount_is_zero(): void
    {
        $user = User::factory()->create(['role' => 'customer']);
        $roomType = RoomType::create([
            'name' => 'Khách sạn Mường Thanh - Phòng Tiêu Chuẩn',
            'category' => 'Tiện nghi',
            'location' => 'Nha Trang, Việt Nam',
            'price_per_day' => 1000000,
            'capacity' => 2,
        ]);

        $room = Room::create([
            'room_type_id' => $roomType->id,
            'room_number' => '102',
            'floor' => 'Tầng 1',
            'status' => 'Clean',
        ]);

        $response = $this->actingAs($user)->post(route('rooms.book', $roomType->id), [
            'name' => 'Trần Thị B',
            'phone' => '0909888777',
            'email' => $user->email,
            'start_date' => '2026-12-18',
            'end_date' => '2026-12-19',
            'rent_type' => 'day',
            'room_id' => $room->id,
            'payment_method' => 'counter',
        ]);

        $response->assertRedirect(route('my.bookings'));

        $invoice = Invoice::first();
        $this->assertNotNull($invoice);
        $this->assertEquals(0.0, (float) $invoice->discount);
        $this->assertEquals(1000000.0, (float) $invoice->gross_total);
    }

    public function test_booking_fails_gracefully_with_invalid_promo_code(): void
    {
        $user = User::factory()->create(['role' => 'customer']);
        $roomType = RoomType::create([
            'name' => 'Khách sạn Sofitel - Opera Deluxe',
            'category' => 'Cao cấp',
            'location' => 'Hà Nội, Việt Nam',
            'price_per_day' => 1500000,
            'capacity' => 2,
        ]);

        Room::create([
            'room_type_id' => $roomType->id,
            'room_number' => '301',
            'floor' => 'Tầng 3',
            'status' => 'Clean',
        ]);

        $response = $this->actingAs($user)->post(route('rooms.book', $roomType->id), [
            'name' => 'Lê Văn C',
            'phone' => '0912345678',
            'email' => $user->email,
            'start_date' => '2026-12-20',
            'end_date' => '2026-12-21',
            'rent_type' => 'day',
            'applied_voucher' => 'INVALID99',
            'payment_method' => 'counter',
        ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseCount('reservations', 0);
    }

    public function test_customer_booking_with_shared_phone_does_not_reuse_admin_guest_identity(): void
    {
        Guest::create([
            'name' => 'Admin',
            'phone' => '0922537272',
            'email' => 'admin@gmail.com',
        ]);

        $customer = User::factory()->create([
            'name' => 'Kordon',
            'email' => 'kordon@example.com',
            'role' => User::ROLE_CUSTOMER,
        ]);

        $roomType = RoomType::create([
            'name' => 'Hotel Le Joyau Bleu Hanoi - Royal Family Suite',
            'category' => 'Cao cấp',
            'location' => 'Hanoi, VN',
            'price_per_day' => 2500000,
            'capacity' => 3,
        ]);

        $room = Room::create([
            'room_type_id' => $roomType->id,
            'room_number' => '69501',
            'floor' => 'Tầng 2',
            'status' => 'Clean',
        ]);

        $response = $this->actingAs($customer)->post(route('rooms.book', $roomType->id), [
            'name' => 'Kordon',
            'phone' => '0922537272',
            'email' => $customer->email,
            'start_date' => '2026-12-24',
            'end_date' => '2026-12-26',
            'rent_type' => 'day',
            'room_id' => $room->id,
            'payment_method' => 'counter',
        ]);

        $response->assertRedirect(route('my.bookings'));

        $reservation = Reservation::with('guest')->latest('id')->first();
        $this->assertNotNull($reservation);
        $this->assertSame('Kordon', $reservation->guest->name);
        $this->assertSame('kordon@example.com', $reservation->guest->email);
        $this->assertSame('0922537272', $reservation->guest->phone);
    }

    public function test_admin_custom_room_numbers_create_floors_and_booking_assigns_randomly_among_available_rooms(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $this->actingAs($admin)->post(route('admin.room-types.store'), [
            'name' => 'Khách sạn 3 Miền - Boutique Custom Rooms',
            'category' => 'Cao cấp',
            'location' => 'Đà Nẵng, Việt Nam',
            'capacity' => 2,
            'price_per_day' => 1500000,
            'custom_room_numbers' => '203, 302, 540',
        ])->assertRedirect(route('admin.room-types.index'));

        $roomType = RoomType::where('name', 'Khách sạn 3 Miền - Boutique Custom Rooms')->with('rooms')->first();
        $this->assertNotNull($roomType);
        $this->assertCount(3, $roomType->rooms);
        $this->assertSame('Tầng 2', $roomType->rooms->firstWhere('room_number', '203')?->floor);
        $this->assertSame('Tầng 3', $roomType->rooms->firstWhere('room_number', '302')?->floor);
        $this->assertSame('Tầng 5', $roomType->rooms->firstWhere('room_number', '540')?->floor);

        $detailPage = $this->actingAs($customer)->get(route('rooms.show', $roomType->id));
        $detailPage->assertOk();
        $detailPage->assertDontSee('id="booking_room_id"', false);
        $detailPage->assertDontSee('pickRandomAvailableRoom', false);
        $detailPage->assertDontSee('Chọn ngẫu nhiên 1 số phòng trống');

        $response = $this->actingAs($customer)->post(route('rooms.book', $roomType->id), [
            'name' => $customer->name,
            'phone' => '0908111222',
            'email' => $customer->email,
            'start_date' => '2026-12-28',
            'end_date' => '2026-12-29',
            'rent_type' => 'day',
            'payment_method' => 'counter',
        ]);

        $response->assertRedirect(route('my.bookings'));
        $bookingData = session('booking_success_data');
        $this->assertContains((string) ($bookingData['room_number'] ?? ''), ['203', '302', '540']);
    }

    public function test_customer_can_stack_two_or_more_promo_codes_during_validation_and_booking(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $roomType = RoomType::create([
            'name' => 'Khách sạn 3 Miền - Grand Stack Suite',
            'category' => 'Cao cấp',
            'location' => 'Đà Nẵng, Việt Nam',
            'price_per_day' => 2000000,
            'capacity' => 2,
        ]);

        Room::create([
            'room_type_id' => $roomType->id,
            'room_number' => '801',
            'floor' => 'Tầng 8',
            'status' => 'Clean',
        ]);

        $this->postJson(route('promo-codes.validate'), [
            'code' => 'EARLYBIRD, VIP200K',
            'room_type_id' => $roomType->id,
            'start_date' => '2026-12-20',
            'end_date' => '2026-12-21',
            'rent_type' => 'day',
        ])->assertOk()->assertJson([
            'valid' => true,
            'code' => 'EARLYBIRD, VIP200K',
            'codes' => ['EARLYBIRD', 'VIP200K'],
            'discount_amount' => 500000,
            'nights' => 1,
        ]);

        $detailPage = $this->actingAs($user)->get(route('rooms.show', $roomType->id));
        $detailPage->assertOk();
        $detailPage->assertSee('id="applied_promo_tags"', false);
        $detailPage->assertSee('evaluateMultiplePromosLocally', false);

        $response = $this->actingAs($user)->post(route('rooms.book', $roomType->id), [
            'name' => 'Nguyễn Văn D',
            'phone' => '0907778889',
            'email' => $user->email,
            'start_date' => '2026-12-22',
            'end_date' => '2026-12-23',
            'rent_type' => 'day',
            'applied_voucher' => 'EARLYBIRD, VIP200K',
            'payment_method' => 'counter',
        ]);

        $response->assertRedirect(route('my.bookings'));

        $invoice = Invoice::latest('id')->first();
        $this->assertNotNull($invoice);
        $this->assertEquals(2000000.0, (float) $invoice->room_charge);
        $this->assertEquals(500000.0, (float) $invoice->discount);
        $this->assertEquals(1500000.0, (float) $invoice->gross_total);
        $this->assertSame('EARLYBIRD, VIP200K', session('booking_success_data')['promo_code']);
    }
}
