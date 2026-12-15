<?php

namespace Tests\Feature;

use App\Models\Guest;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\RefundRequest;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerTransactionsRefundsTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_transactions_page_displays_only_own_payments_and_invoices(): void
    {
        $customer = User::factory()->create([
            'email' => 'customer-tx@example.com',
            'role' => User::ROLE_CUSTOMER,
        ]);

        $otherCustomer = User::factory()->create([
            'email' => 'other-tx@example.com',
            'role' => User::ROLE_CUSTOMER,
        ]);

        $myGuest = Guest::create(['name' => $customer->name, 'email' => $customer->email]);
        $otherGuest = Guest::create(['name' => $otherCustomer->name, 'email' => $otherCustomer->email]);

        $myReservation = Reservation::create([
            'user_id' => $customer->id,
            'guest_id' => $myGuest->id,
            'source' => 'Website',
            'status' => 'Confirmed',
            'check_in_expected' => now()->addDays(2),
            'check_out_expected' => now()->addDays(4),
            'deposit' => 1500000,
        ]);

        $otherReservation = Reservation::create([
            'user_id' => $otherCustomer->id,
            'guest_id' => $otherGuest->id,
            'source' => 'Website',
            'status' => 'Confirmed',
            'check_in_expected' => now()->addDays(3),
            'check_out_expected' => now()->addDays(5),
            'deposit' => 3000000,
        ]);

        $myInvoice = Invoice::create([
            'reservation_id' => $myReservation->id,
            'room_charge' => 3000000,
            'net_total' => 3000000,
            'gross_total' => 3000000,
            'status' => 'Partial',
        ]);

        $otherInvoice = Invoice::create([
            'reservation_id' => $otherReservation->id,
            'room_charge' => 6000000,
            'net_total' => 6000000,
            'gross_total' => 6000000,
            'status' => 'Partial',
        ]);

        Payment::create([
            'invoice_id' => $myInvoice->id,
            'amount' => 1500000,
            'payment_method' => 'Chuyển khoản QR',
            'reference_code' => 'TXN_MY_001',
        ]);

        Payment::create([
            'invoice_id' => $otherInvoice->id,
            'amount' => 3000000,
            'payment_method' => 'Chuyển khoản QR',
            'reference_code' => 'TXN_OTHER_999',
        ]);

        $response = $this->actingAs($customer)->get(route('my.transactions'));

        $response->assertOk();
        $response->assertSee('TXN_MY_001');
        $response->assertSee('1.500.000đ');
        $response->assertDontSee('TXN_OTHER_999');
    }

    public function test_customer_can_submit_refund_request_and_cannot_target_other_user_booking(): void
    {
        $customer = User::factory()->create([
            'email' => 'refund-user@example.com',
            'role' => User::ROLE_CUSTOMER,
            'payment_method_type' => 'bank',
            'bank_name' => 'TPBank',
            'bank_account_number' => '10002046759',
            'bank_account_holder' => 'NGUYEN VAN A',
        ]);

        $otherUser = User::factory()->create([
            'email' => 'other-refund@example.com',
            'role' => User::ROLE_CUSTOMER,
        ]);

        $myGuest = Guest::create(['name' => $customer->name, 'email' => $customer->email]);
        $otherGuest = Guest::create(['name' => $otherUser->name, 'email' => $otherUser->email]);

        $myReservation = Reservation::create([
            'user_id' => $customer->id,
            'guest_id' => $myGuest->id,
            'source' => 'Website',
            'status' => 'Pending',
            'check_in_expected' => now()->addDays(4),
            'check_out_expected' => now()->addDays(6),
            'deposit' => 1200000,
        ]);

        $otherReservation = Reservation::create([
            'user_id' => $otherUser->id,
            'guest_id' => $otherGuest->id,
            'source' => 'Website',
            'status' => 'Pending',
            'check_in_expected' => now()->addDays(4),
            'check_out_expected' => now()->addDays(6),
        ]);

        $refundPage = $this->actingAs($customer)->get(route('my.refunds'));
        $refundPage->assertOk();
        $refundPage->assertSee('TPBank');
        $refundPage->assertSee('10002046759');

        $forbidden = $this->actingAs($customer)->post(route('my.refunds.store'), [
            'reservation_id' => $otherReservation->id,
            'refund_method' => 'bank',
            'bank_name' => 'TPBank',
            'bank_account_number' => '10002046759',
            'bank_account_holder' => 'NGUYEN VAN A',
            'reason' => 'Thử gửi đơn người khác',
        ]);
        $forbidden->assertNotFound();

        $created = $this->actingAs($customer)->post(route('my.refunds.store'), [
            'reservation_id' => $myReservation->id,
            'refund_method' => 'bank',
            'bank_name' => 'TPBank',
            'bank_account_number' => '10002046759',
            'bank_account_holder' => 'NGUYEN VAN A',
            'reason' => 'Thay đổi lịch trình công tác đột xuất',
        ]);

        $created->assertRedirect(route('my.refunds'));

        $refundsPage = $this->actingAs($customer)->get(route('my.refunds'));
        $refundsPage->assertOk();
        $refundsPage->assertSee('GỬI YÊU CẦU HOÀN TIỀN THÀNH CÔNG!');
        $refundsPage->assertDontSee('ĐẶT PHÒNG THÀNH CÔNG!');

        $this->assertDatabaseHas('refund_requests', [
            'user_id' => $customer->id,
            'reservation_id' => $myReservation->id,
            'requested_amount' => 1200000,
            'status' => RefundRequest::STATUS_PENDING,
        ]);

        $myReservation->refresh();
        $this->assertSame('Canceled', $myReservation->status);
    }

    public function test_admin_can_view_and_approve_refund_requests_on_pms_and_dashboard(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin-refund@example.com',
            'role' => User::ROLE_ADMIN,
        ]);

        $customer = User::factory()->create([
            'name' => 'Trần Thị Khách',
            'email' => 'tran-khach@example.com',
            'role' => User::ROLE_CUSTOMER,
        ]);

        $guest = Guest::create(['name' => $customer->name, 'email' => $customer->email]);
        $reservation = Reservation::create([
            'user_id' => $customer->id,
            'guest_id' => $guest->id,
            'source' => 'Website',
            'status' => 'Confirmed',
            'check_in_expected' => now()->addDays(2),
            'check_out_expected' => now()->addDays(3),
            'deposit' => 2000000,
        ]);

        $refund = RefundRequest::create([
            'user_id' => $customer->id,
            'reservation_id' => $reservation->id,
            'requested_amount' => 2000000,
            'refund_method' => 'bank',
            'bank_name' => 'Vietcombank',
            'bank_account_number' => '0123456789',
            'bank_account_holder' => 'TRAN THI KHACH',
            'reason' => 'Không thể đi đúng ngày dự kiến',
            'status' => RefundRequest::STATUS_PENDING,
        ]);

        $dashboardResponse = $this->actingAs($admin)->get(route('admin.dashboard'));
        $dashboardResponse->assertOk();
        $dashboardResponse->assertSee('Giao Dịch, Hoàn Tiền & Thành Viên Khách Hàng');
        $dashboardResponse->assertSee('Trần Thị Khách');

        $adminRefundsPage = $this->actingAs($admin)->get(route('admin.refunds.index'));
        $adminRefundsPage->assertOk();
        $adminRefundsPage->assertSee('Vietcombank');
        $adminRefundsPage->assertSee('0123456789');

        $approveResponse = $this->actingAs($admin)->post(route('admin.refunds.approve', $refund->id), [
            'approved_amount' => 1800000,
            'admin_note' => 'Duyệt hoàn 90% tiền cọc theo chính sách',
        ]);

        $approveResponse->assertRedirect();
        $refund->refresh();
        $reservation->refresh();

        $this->assertSame(RefundRequest::STATUS_APPROVED, $refund->status);
        $this->assertSame(1800000.0, $refund->approved_amount);
        $this->assertSame('Canceled', $reservation->status);

        $this->assertDatabaseHas('notifications', [
            'user_id' => $customer->id,
            'reservation_id' => $reservation->id,
            'title' => 'YÊU CẦU HOÀN TIỀN ĐÃ ĐƯỢC DUYỆT!',
        ]);
    }

    public function test_customer_vouchers_page_displays_promo_codes_and_links(): void
    {
        $customer = User::factory()->create([
            'email' => 'voucher-user@example.com',
            'role' => User::ROLE_CUSTOMER,
        ]);

        $response = $this->actingAs($customer)->get(route('my.vouchers'));

        $response->assertOk();
        $response->assertSee('Ví Ưu Đãi & Mã Giảm Giá Thành Viên');
        $response->assertSee('SUMMER20');
        $response->assertSee('EARLYBIRD');
        $response->assertSee('SWEETLOVE');
        $response->assertSee('3 Mã');
        $response->assertSee('Đối tác thanh toán (Payment Partners)');
        $response->assertSee('Hợp tác cùng Khách Sạn 3 Miền');
        $response->assertSee('ĐÃ ĐĂNG KÝ');
        $response->assertSee('TPBank');
        $response->assertSee('Vietcombank');
    }
}
