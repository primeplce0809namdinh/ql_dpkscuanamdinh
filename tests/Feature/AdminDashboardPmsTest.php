<?php

namespace Tests\Feature;

use App\Models\Guest;
use App\Models\Invoice;
use App\Models\Reservation;
use App\Models\ReservationRoom;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardPmsTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_route_redirects_admin_to_pms_and_shows_customer_overview(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->create(['role' => 'customer', 'name' => 'Khách Hàng Test']);

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertRedirect(route('admin.dashboard'));

        $customerResponse = $this->actingAs($customer)->get('/dashboard');
        $customerResponse->assertOk();
        $customerResponse->assertSee('Xin chào, Khách Hàng Test!');
        $customerResponse->assertDontSee("You're logged in!", false);
    }

    public function test_non_admin_cannot_access_pms_dashboard_or_export(): void
    {
        $this->get(route('admin.dashboard.export'))->assertRedirect('/login');

        $customer = User::factory()->create(['role' => 'customer']);

        $this->actingAs($customer)->get(route('admin.dashboard'))->assertStatus(403);
        $this->actingAs($customer)->get(route('admin.dashboard.export'))->assertStatus(403);
    }

    public function test_pms_dashboard_displays_real_database_kpis_charts_room_grid_and_live_db(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Quản Lý PMS']);

        $roomType = RoomType::create([
            'name' => 'Khách sạn JW Marriott - Suite',
            'category' => 'Cao cấp',
            'location' => 'Phú Quốc, Việt Nam',
            'price_per_day' => 2500000,
            'capacity' => 2,
        ]);

        $roomClean = Room::create(['room_type_id' => $roomType->id, 'room_number' => '101', 'floor' => 'Tầng 1', 'status' => 'Clean']);
        $roomOccupied = Room::create(['room_type_id' => $roomType->id, 'room_number' => '102', 'floor' => 'Tầng 1', 'status' => 'Occupied']);
        Room::create(['room_type_id' => $roomType->id, 'room_number' => '103', 'floor' => 'Tầng 1', 'status' => 'Dirty']);
        Room::create(['room_type_id' => $roomType->id, 'room_number' => '104', 'floor' => 'Tầng 1', 'status' => 'OOO']);

        $guest = Guest::create([
            'name' => 'Trần Văn Nam',
            'phone' => '0901234567',
            'email' => 'nam@example.com',
        ]);

        $res = Reservation::create([
            'user_id' => $admin->id,
            'guest_id' => $guest->id,
            'source' => 'Website',
            'status' => 'Checked-in',
            'check_in_expected' => Carbon::now('Asia/Ho_Chi_Minh')->subHours(2),
            'check_out_expected' => Carbon::now('Asia/Ho_Chi_Minh')->addDay(),
            'deposit' => 500000,
        ]);

        ReservationRoom::create([
            'reservation_id' => $res->id,
            'room_id' => $roomOccupied->id,
            'check_in_date' => $res->check_in_expected,
            'check_out_date' => $res->check_out_expected,
            'price' => 2500000,
        ]);

        Invoice::create([
            'reservation_id' => $res->id,
            'room_charge' => 2500000,
            'service_charge' => 0,
            'discount' => 0,
            'net_total' => 2500000,
            'gross_total' => 2500000,
            'status' => 'Partial',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('Bảng Điều Khiển Quản Trị');
        $response->assertDontSee('+ Thêm phòng');
        $response->assertDontSee('Đơn đặt &amp; Hóa đơn', false);
        $response->assertSee('Danh sách đặt phòng');
        $response->assertSee('Xin chào, Quản Lý PMS!');
        $response->assertSee('2.500.000đ');
        $response->assertSee('Trần Văn Nam');
        $response->assertSee('P.101');
        $response->assertSee('P.102');
        $response->assertSee('P.103');
        $response->assertSee('P.104');
        $response->assertSee('Cơ sở dữ liệu trực tiếp', false);
        $response->assertSee('pmsRevenueChart', false);
        $response->assertSee('pmsRoomStatusChart', false);
        $response->assertSee('pmsBookingStatusChart', false);
        $response->assertSee('pmsBookingSourceChart', false);
        $this->assertSame('Clean', $roomClean->status);

        $this->actingAs($admin)
            ->get(route('admin.booking-calendar.index'))
            ->assertOk()
            ->assertSee('Lịch Đặt Phòng Theo Thời Gian (Gantt Calendar)')
            ->assertSee('Phòng 102')
            ->assertSee('Trần Văn Nam');
    }

    public function test_pms_dashboard_supports_period_filters_search_and_csv_export(): void
    {
        $admin = User::factory()->admin()->create();
        $guest = Guest::create(['name' => 'Lê Thị Hoa', 'phone' => '0988777666']);
        Reservation::create([
            'guest_id' => $guest->id,
            'source' => 'Direct',
            'status' => 'Pending',
            'check_in_expected' => Carbon::now()->addDay(),
            'check_out_expected' => Carbon::now()->addDays(2),
            'deposit' => 0,
        ]);

        foreach (['today', '7d', '30d', 'this_month', 'last_month'] as $period) {
            $this->actingAs($admin)
                ->get(route('admin.dashboard', ['period' => $period]))
                ->assertOk();
        }

        $searchRes = $this->actingAs($admin)->get(route('admin.dashboard', [
            'period' => 'custom',
            'start_date' => Carbon::now()->subDays(5)->format('Y-m-d'),
            'end_date' => Carbon::now()->addDays(1)->format('Y-m-d'),
            'search' => 'Lê Thị Hoa',
            'booking_status' => 'Pending',
        ]));
        $searchRes->assertOk();
        $searchRes->assertSee('Lê Thị Hoa');

        $csvRes = $this->actingAs($admin)->get(route('admin.dashboard.export', [
            'booking_status' => 'Pending',
        ]));
        $csvRes->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csvRes->headers->get('Content-Type'));
    }

    public function test_pms_separated_pages_render_independently_and_store_service(): void
    {
        $admin = User::factory()->admin()->create();
        $roomType = RoomType::create([
            'name' => 'Suite Biển PMS',
            'category' => 'Hạng sang',
            'location' => 'Đà Nẵng',
            'capacity' => 2,
            'price_per_day' => 1800000,
        ]);
        Room::create([
            'room_type_id' => $roomType->id,
            'room_number' => '201',
            'floor' => '2',
            'status' => 'Clean',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.checkin-out.index'))
            ->assertOk()
            ->assertSee('Quản Lý Check-in &amp; Check-out', false);

        $this->actingAs($admin)
            ->get(route('admin.staying-guests.index'))
            ->assertOk()
            ->assertSee('Quản Lý Khách Lưu Trú Hiện Tại');

        $this->actingAs($admin)
            ->get(route('admin.room-status.index'))
            ->assertOk()
            ->assertSee('Sơ Đồ Tình Trạng Phòng Khách Sạn')
            ->assertSee('P.201');

        $this->actingAs($admin)
            ->get(route('admin.services-invoices.index'))
            ->assertOk()
            ->assertSee('Quản Lý Dịch Vụ &amp; Hóa Đơn Thanh Toán', false);

        $this->actingAs($admin)
            ->post(route('admin.services-invoices.services.store'), [
                'name' => 'Giặt ủi cao cấp',
                'price' => 150000,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('services', [
            'name' => 'Giặt ủi cao cấp',
            'price' => 150000,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.activities.index'))
            ->assertOk()
            ->assertSee('Nhật Ký Hoạt Động Hệ Thống');

        $this->actingAs($admin)
            ->get(route('admin.booking-calendar.index'))
            ->assertOk()
            ->assertSee('Lịch Đặt Phòng Theo Thời Gian (Gantt Calendar)')
            ->assertSee('Phòng 201');
    }
}
