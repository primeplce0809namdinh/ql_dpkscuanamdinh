<?php

namespace Tests\Feature;

use App\Models\Review;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $roomType = RoomType::create([
            'name' => 'Khách sạn 3 Miền - Deluxe',
            'category' => 'Cao cấp',
            'location' => 'Đà Nẵng, Việt Nam',
            'price_per_day' => 1500000,
            'capacity' => 2,
        ]);

        Room::create([
            'room_type_id' => $roomType->id,
            'room_number' => '101',
            'floor' => 'Tầng 1',
            'status' => 'Clean',
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_homepage_displays_real_review_count_and_average_rating_without_filters(): void
    {
        $roomType = RoomType::create([
            'name' => 'La Casa Hanoi Hotel - Classic Garden View',
            'category' => 'Cao cấp',
            'location' => 'Hanoi, VN',
            'price_per_day' => 1450000,
            'capacity' => 2,
            'rating' => 0,
        ]);

        Room::create([
            'room_type_id' => $roomType->id,
            'room_number' => '70001',
            'floor' => 'Tầng 7',
            'status' => 'Clean',
        ]);

        Review::create([
            'room_type_id' => $roomType->id,
            'guest_name' => 'leminhtung',
            'rating' => 5,
            'trip_type' => 'Cặp đôi',
            'title' => 'sach se',
            'comment' => 'phong dep',
            'is_verified' => true,
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('La Casa Hanoi Hotel - Classic Garden View');
        $response->assertSee('5.0');
        $response->assertSee('1 đánh giá');
        $response->assertDontSee('0 đánh giá');
        $response->assertSee('XEM THÊM PHÒNG');
        $response->assertSee('btn-liquid-more-rooms', false);
        $response->assertSee('hero-slideshow', false);
        $response->assertSee('01 / 08', false);
        $response->assertSee('html.ks3m-site-dark .agoda-search-card', false);
        $response->assertSee('html.ks3m-site-dark .top-destinations-section', false);
        $response->assertSee('html.ks3m-site-dark #explore-section', false);
        $response->assertSee('html.ks3m-site-dark .offer-card', false);
    }
}
