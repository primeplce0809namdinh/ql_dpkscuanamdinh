<?php

namespace Tests\Feature;

use App\Models\Guest;
use App\Models\Invoice;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class VietQrRealPaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_qr_online_booking_waits_for_real_transfer_before_marking_paid_and_renders_dark_mode_modal(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $roomType = RoomType::create([
            'name' => 'La Casa Hanoi Hotel - Classic Garden View',
            'category' => 'Cao cấp',
            'location' => 'Hanoi, VN',
            'price_per_day' => 1600000,
            'capacity' => 2,
        ]);

        $room = Room::create([
            'room_type_id' => $roomType->id,
            'room_number' => '70001',
            'floor' => 'Tầng 7',
            'status' => 'Clean',
        ]);

        $response = $this->actingAs($user)->post(route('rooms.book', $roomType->id), [
            'name' => $user->name,
            'phone' => '0901234567',
            'email' => $user->email,
            'start_date' => '2026-12-20',
            'end_date' => '2026-12-21',
            'rent_type' => 'day',
            'room_id' => $room->id,
            'payment_method' => 'qr_online',
            'deposit_type' => 'deposit_20',
        ]);

        $response->assertRedirect(route('my.bookings'));
        $response->assertSessionHas('booking_success_data');

        $bookingData = session('booking_success_data');
        $reservation = Reservation::first();
        $invoice = Invoice::first();

        $this->assertNotNull($reservation);
        $this->assertNotNull($invoice);
        $this->assertSame('Pending', $reservation->status);
        $this->assertEquals(0.0, (float) $reservation->deposit);
        $this->assertSame('Unpaid', $invoice->status);
        $this->assertSame(0, Payment::count());
        $this->assertSame('DPKS'.$reservation->id, $bookingData['transfer_content']);
        $this->assertEquals(320000.0, (float) $bookingData['pay_amount']);
        $this->assertStringContainsString('https://img.vietqr.io/image/', $bookingData['qr_image']);
        $this->assertStringContainsString('amount=320000', $bookingData['qr_image']);

        $bookingsPage = $this->actingAs($user)->get(route('my.bookings'));
        $bookingsPage->assertOk();
        $bookingsPage->assertSee('html.ks3m-portal-dark .ks3m-qr-card', false);
        $bookingsPage->assertSee('html.ks3m-site-dark .ks3m-qr-card', false);
        $bookingsPage->assertSee('body.room-dark-active .ks3m-qr-card', false);
    }

    public function test_sepay_webhook_verifies_secret_records_payment_idempotently_and_confirms_reservation(): void
    {
        config()->set('services.sepay.webhook_secret', 'super-secret-sepay-key');

        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $guest = Guest::create(['name' => $customer->name, 'email' => $customer->email, 'phone' => '0901237272']);
        $reservation = Reservation::create([
            'user_id' => $customer->id,
            'guest_id' => $guest->id,
            'source' => 'Website',
            'status' => 'Pending',
            'check_in_expected' => now()->addDays(2),
            'check_out_expected' => now()->addDays(3),
            'deposit' => 0,
        ]);

        Invoice::create([
            'reservation_id' => $reservation->id,
            'room_charge' => 1600000,
            'net_total' => 1600000,
            'gross_total' => 1600000,
            'status' => 'Unpaid',
        ]);

        $this->postJson(route('webhooks.sepay'), [
            'transferType' => 'in',
            'transferAmount' => 320000,
            'content' => 'DPKS'.$reservation->id,
            'referenceCode' => 'FT261209001',
        ], [
            'Authorization' => 'Apikey wrong-secret',
        ])->assertStatus(401);

        $this->postJson(route('webhooks.sepay'), [
            'transferType' => 'in',
            'transferAmount' => 320000,
            'content' => 'MBVCB CHUYEN KHOAN DPKS '.$reservation->id,
            'referenceCode' => 'FT261209001',
        ], [
            'Authorization' => 'Apikey super-secret-sepay-key',
        ])->assertOk()->assertJson([
            'success' => true,
            'reservation_id' => $reservation->id,
            'recorded' => true,
            'duplicate' => false,
        ]);

        // Gửi lặp lại cùng referenceCode phải được bỏ qua (chống cộng tiền 2 lần)
        $this->postJson(route('webhooks.sepay'), [
            'transferType' => 'in',
            'transferAmount' => 320000,
            'content' => 'DPKS'.$reservation->id,
            'referenceCode' => 'FT261209001',
        ], [
            'Authorization' => 'Apikey super-secret-sepay-key',
        ])->assertOk()->assertJson([
            'success' => true,
            'recorded' => false,
            'duplicate' => true,
        ]);

        $reservation->refresh()->load('invoices.payments');
        $invoice = $reservation->invoices->first();
        $this->assertNotNull($invoice);
        $this->assertSame('Confirmed', $reservation->status);
        $this->assertEquals(320000.0, (float) $reservation->deposit);
        $this->assertSame('Partial', $invoice->status);
        $this->assertSame(1, $invoice->payments->count());
        $this->assertSame(1, Notification::where('user_id', $customer->id)->count());
    }

    public function test_localhost_polling_endpoint_syncs_sepay_api_and_restricts_other_users(): void
    {
        config()->set('services.sepay.api_token', 'local-sepay-api-token');

        $owner = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $stranger = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $guest = Guest::create(['name' => $owner->name, 'email' => $owner->email, 'phone' => '0909111222']);

        $reservation = Reservation::create([
            'user_id' => $owner->id,
            'guest_id' => $guest->id,
            'source' => 'Website',
            'status' => 'Pending',
            'check_in_expected' => now()->addDays(2),
            'check_out_expected' => now()->addDays(3),
            'deposit' => 0,
        ]);

        Invoice::create([
            'reservation_id' => $reservation->id,
            'room_charge' => 1000000,
            'net_total' => 1000000,
            'gross_total' => 1000000,
            'status' => 'Unpaid',
        ]);

        Http::fake([
            'https://my.sepay.vn/userapi/transactions/list*' => Http::response([
                'status' => 200,
                'transactions' => [
                    [
                        'id' => '998877',
                        'amount_in' => '1000000.00',
                        'transaction_content' => 'THANH TOAN DPKS'.$reservation->id,
                        'reference_number' => 'TPB998877',
                    ],
                ],
            ], 200),
        ]);

        $this->actingAs($stranger)
            ->getJson(route('payments.vietqr.status', $reservation->id))
            ->assertStatus(403);

        $statusResponse = $this->actingAs($owner)
            ->getJson(route('payments.vietqr.status', $reservation->id));

        $statusResponse->assertOk()->assertJson([
            'reservation_id' => $reservation->id,
            'paid' => true,
            'fully_paid' => true,
            'reservation_status' => 'Confirmed',
            'invoice_status' => 'Paid',
            'paid_amount' => 1000000.0,
            'latest_reference' => 'SEPAY_TPB998877',
            'sepay_api_enabled' => true,
        ]);
    }

    public function test_admin_can_manually_reconcile_real_payment_and_non_admin_is_forbidden(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $guest = Guest::create(['name' => $customer->name, 'email' => $customer->email, 'phone' => '0909333444']);

        $reservation = Reservation::create([
            'user_id' => $customer->id,
            'guest_id' => $guest->id,
            'source' => 'Website',
            'status' => 'Pending',
            'check_in_expected' => now()->addDays(2),
            'check_out_expected' => now()->addDays(3),
            'deposit' => 0,
        ]);

        Invoice::create([
            'reservation_id' => $reservation->id,
            'room_charge' => 1500000,
            'net_total' => 1500000,
            'gross_total' => 1500000,
            'status' => 'Unpaid',
        ]);

        $this->actingAs($customer)
            ->post(route('admin.reservations.confirm-payment', $reservation->id), ['amount' => 300000])
            ->assertStatus(403);

        $this->actingAs($admin)
            ->post(route('admin.reservations.confirm-payment', $reservation->id), ['amount' => 300000])
            ->assertRedirect();

        $reservation->refresh()->load('invoices.payments');
        $invoice = $reservation->invoices->first();
        $this->assertSame('Confirmed', $reservation->status);
        $this->assertEquals(300000.0, (float) $reservation->deposit);
        $this->assertSame('Partial', $invoice->status);
        $this->assertSame(1, $invoice->payments->count());

        $this->actingAs($admin)
            ->post(route('admin.reservations.confirm-payment', $reservation->id))
            ->assertRedirect();

        $reservation->refresh()->load('invoices.payments');
        $invoice = $reservation->invoices->first();
        $this->assertEquals(1500000.0, (float) $reservation->deposit);
        $this->assertSame('Paid', $invoice->status);
        $this->assertSame(2, $invoice->payments->count());
        $this->assertSame(2, Notification::where('user_id', $customer->id)->count());
    }
}
