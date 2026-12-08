<?php

namespace Tests\Feature;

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
}
