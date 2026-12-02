<?php

namespace Tests\Feature;

use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChatbotPriceInquiryTest extends TestCase
{
    use RefreshDatabase;

    public function test_price_inquiry_matches_exact_hotel_among_similar_room_tiers_and_replies_with_exact_price(): void
    {
        config(['services.gemini.key' => null]);

        $laVela = RoomType::create([
            'name' => 'La Vela Saigon Hotel - Premier Ocean Suite',
            'category' => 'Cao cấp',
            'location' => 'Ho Chi Minh City, VN',
            'price_per_day' => 3550000,
            'price_per_week' => 21300000,
            'price_per_month' => 78100000,
            'capacity' => 4,
        ]);

        $interCon = RoomType::create([
            'name' => 'InterContinental Danang Sun Peninsula Resort by IHG - Premier Ocean Suite',
            'category' => 'Hạng sang',
            'location' => 'Da Nang, VN',
            'price_per_day' => 9800000,
            'price_per_week' => 58800000,
            'price_per_month' => 215600000,
            'capacity' => 4,
        ]);

        $laMer = RoomType::create([
            'name' => 'La Mer Resort - Premier Ocean Suite',
            'category' => 'Cao cấp',
            'location' => 'Phu Quoc, VN',
            'price_per_day' => 1140000,
            'price_per_week' => 6840000,
            'price_per_month' => 25080000,
            'capacity' => 4,
        ]);

        Room::create([
            'room_type_id' => $laMer->id,
            'room_number' => '6901',
            'floor' => 'Tầng 1',
            'status' => 'Clean',
        ]);

        $response = $this->postJson(route('chatbot.send'), [
            'message' => 'La Mer Resort - Premier Ocean Suite bao nhiêu tiền',
        ]);

        $response->assertOk();
        $cards = $response->json('cards');
        $reply = (string) $response->json('reply');

        $this->assertCount(1, $cards);
        $this->assertSame($laMer->id, $cards[0]['id']);
        $this->assertSame('La Mer Resort - Premier Ocean Suite', $cards[0]['name']);
        $this->assertStringContainsString('1.140.000đ/đêm', $reply);
        $this->assertStringContainsString('6.840.000đ/tuần', $reply);
        $this->assertStringContainsString('25.080.000đ/tháng', $reply);
        $this->assertStringNotContainsString($laVela->name, $reply);
        $this->assertStringNotContainsString($interCon->name, $reply);
    }

    public function test_price_inquiry_on_room_detail_page_uses_current_page_room_context(): void
    {
        config(['services.gemini.key' => null]);

        RoomType::create([
            'name' => 'La Vela Saigon Hotel - Premier Ocean Suite',
            'category' => 'Cao cấp',
            'location' => 'Ho Chi Minh City, VN',
            'price_per_day' => 3550000,
            'capacity' => 4,
        ]);

        $laMer = RoomType::create([
            'name' => 'La Mer Resort - Premier Ocean Suite',
            'category' => 'Cao cấp',
            'location' => 'Phu Quoc, VN',
            'price_per_day' => 1140000,
            'price_per_week' => 6840000,
            'price_per_month' => 25080000,
            'capacity' => 4,
        ]);

        $response = $this->withHeaders([
            'Referer' => 'http://localhost/rooms/' . $laMer->id,
        ])->postJson(route('chatbot.send'), [
            'message' => 'bao nhiêu tiền',
        ]);

        $response->assertOk();
        $cards = $response->json('cards');
        $reply = (string) $response->json('reply');

        $this->assertCount(1, $cards);
        $this->assertSame($laMer->id, $cards[0]['id']);
        $this->assertStringContainsString('1.140.000đ/đêm', $reply);
    }
}
