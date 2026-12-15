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
            'Referer' => 'http://localhost/rooms/'.$laMer->id,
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

    public function test_amenities_and_policy_inquiries_answer_without_false_not_found(): void
    {
        config(['services.gemini.key' => null]);

        $laCasa = RoomType::create([
            'name' => 'La Casa Hanoi Hotel - Classic Garden View',
            'category' => 'Cao cấp',
            'location' => 'Hanoi, VN',
            'price_per_day' => 1850000,
            'capacity' => 2,
            'amenities' => json_encode(['Wi-Fi miễn phí', 'Bồn tắm nằm', 'Ban công vườn']),
        ]);

        $peridot = RoomType::create([
            'name' => 'Peridot Grand Luxury Boutique Hotel - Executive King Room',
            'category' => 'Hạng sang',
            'location' => 'Hanoi, VN',
            'price_per_day' => 3230000,
            'capacity' => 2,
            'amenities' => json_encode(['Hồ bơi vô cực', 'Spa', 'Máy pha cà phê']),
        ]);

        $generalAmenities = $this->postJson(route('chatbot.send'), [
            'message' => 'tiện nghi phòng như nào',
        ]);
        $generalAmenities->assertOk();
        $this->assertStringNotContainsString('Từ khóa: nghi', (string) $generalAmenities->json('reply'));
        $this->assertStringContainsString('tiện nghi', (string) $generalAmenities->json('reply'));

        $laCasaPolicy = $this->postJson(route('chatbot.send'), [
            'message' => 'La Casa Hanoi Hotel - Classic Garden View quy định lưu trú như nào',
        ]);
        $laCasaPolicy->assertOk();
        $this->assertSame($laCasa->id, $laCasaPolicy->json('cards.0.id'));
        $this->assertStringContainsString('Check-in từ 14:00', (string) $laCasaPolicy->json('reply'));

        $peridotAmenities = $this->postJson(route('chatbot.send'), [
            'message' => 'TIỆN NGHI PHÒNG Peridot Grand Luxury Boutique Hotel - Executive King Room NHƯ NÀO',
        ]);
        $peridotAmenities->assertOk();
        $this->assertSame($peridot->id, $peridotAmenities->json('cards.0.id'));
        $this->assertStringContainsString('Hồ bơi vô cực', (string) $peridotAmenities->json('reply'));
    }

    public function test_followup_pronoun_queries_stay_locked_on_previously_discussed_room_and_refuse_out_of_scope(): void
    {
        $doThanh = RoomType::create([
            'name' => 'Đô Thành Residence by City',
            'category' => 'Thương gia',
            'location' => 'Ho Chi Minh, VN',
            'price_per_day' => 1100000,
            'capacity' => 2,
            'amenities' => json_encode(['Bếp nhỏ', 'Wi-Fi']),
        ]);

        $halina = RoomType::create([
            'name' => 'Halina Hotel and Apartment - Superior Double',
            'category' => 'Cao cấp',
            'location' => 'Da Nang, VN',
            'price_per_day' => 1300000,
            'capacity' => 2,
            'amenities' => json_encode(['Ban công hướng biển', 'Bồn tắm nằm', 'Smart TV 55 inch']),
        ]);

        $turn1 = $this->postJson(route('chatbot.send'), [
            'message' => 'tôi muốn xin thông tin về Halina',
        ]);
        $turn1->assertOk();
        $this->assertSame($halina->id, $turn1->json('cards.0.id'));

        $turn2 = $this->postJson(route('chatbot.send'), [
            'message' => 'phòng đó có những tiện ích gì',
        ]);
        $turn2->assertOk();
        $this->assertSame($halina->id, $turn2->json('cards.0.id'));
        $this->assertNotSame($doThanh->id, $turn2->json('cards.0.id'));
        $this->assertStringContainsString('Halina', (string) $turn2->json('reply'));
        $this->assertStringContainsString('Ban công hướng biển', (string) $turn2->json('reply'));
        $this->assertStringNotContainsString('Từ khóa: do', (string) $turn2->json('reply'));
        $this->assertStringNotContainsString('Đô Thành', (string) $turn2->json('reply'));

        $outOfScope = $this->postJson(route('chatbot.send'), [
            'message' => 'viết code python giúp tôi',
        ]);
        $outOfScope->assertOk();
        $this->assertStringContainsString('chỉ hỗ trợ', (string) $outOfScope->json('reply'));
    }

    public function test_partial_hotel_name_like_thanh_long_hotel_matches_exact_room_across_catalog(): void
    {
        $otherRoom = RoomType::create([
            'name' => 'La Casa Hanoi Hotel - Classic Garden View',
            'category' => 'Cao cấp',
            'location' => 'Hanoi, VN',
            'price_per_day' => 1450000,
            'capacity' => 2,
        ]);

        $thanhLong = RoomType::create([
            'name' => 'Thanh Long Hotel - Tra Khuc - Premier Ocean Suite',
            'category' => 'Thương gia',
            'location' => 'Ho Chi Minh City, VN',
            'price_per_day' => 2010000,
            'capacity' => 2,
        ]);

        $response = $this->postJson(route('chatbot.send'), [
            'message' => 'thanh long hotel',
        ]);

        $response->assertOk();
        $this->assertSame($thanhLong->id, $response->json('cards.0.id'));
        $this->assertNotSame($otherRoom->id, $response->json('cards.0.id'));
        $this->assertStringContainsString('Thanh Long Hotel - Tra Khuc - Premier Ocean Suite', (string) $response->json('reply'));
        $this->assertStringNotContainsString('700 hạng phòng', (string) $response->json('reply'));

        $ttrMoonstone = RoomType::create([
            'name' => 'TTR Moonstone Apart Hotel - Royal Family Suite',
            'category' => 'Cao cấp',
            'location' => 'Da Lat, VN',
            'price_per_day' => 6960000,
            'capacity' => 4,
            'amenities' => json_encode(['Bồn tắm', 'Ban công view núi', 'Smart TV']),
        ]);

        $ttrTurn1 = $this->postJson(route('chatbot.send'), [
            'message' => 'phòng ttr moonstone',
        ]);
        $ttrTurn1->assertOk();
        $this->assertSame($ttrMoonstone->id, $ttrTurn1->json('cards.0.id'));

        $ttrTurn2 = $this->postJson(route('chatbot.send'), [
            'message' => 'thông tin phòng này',
        ]);
        $ttrTurn2->assertOk();
        $this->assertSame($ttrMoonstone->id, $ttrTurn2->json('cards.0.id'));
        $this->assertStringContainsString('TTR Moonstone Apart Hotel', (string) $ttrTurn2->json('reply'));
        $this->assertStringContainsString('6.960.000đ/đêm', (string) $ttrTurn2->json('reply'));
        $this->assertStringNotContainsString('hạng phòng phù hợp', (string) $ttrTurn2->json('reply'));

        $thangLong = RoomType::create([
            'name' => 'Thang Long Opera Hotel - Classic Garden View',
            'category' => 'Hạng sang',
            'location' => 'Hanoi, VN',
            'price_per_day' => 7650000,
            'capacity' => 2,
        ]);

        $ttrTurn3 = $this->postJson(route('chatbot.send'), [
            'message' => 'giá 1 tháng là bao nhiêu',
        ]);
        $ttrTurn3->assertOk();
        $this->assertSame($ttrMoonstone->id, $ttrTurn3->json('cards.0.id'));
        $this->assertNotSame($thangLong->id, $ttrTurn3->json('cards.0.id'));
        $this->assertStringContainsString('TTR Moonstone Apart Hotel', (string) $ttrTurn3->json('reply'));
        $this->assertStringNotContainsString('Thang Long Opera Hotel', (string) $ttrTurn3->json('reply'));

        $sonata = RoomType::create([
            'name' => 'Sonata Resort & Spa - Premier Ocean Suite',
            'category' => 'Cao cấp',
            'location' => 'Phan Thiet, VN',
            'price_per_day' => 1720000,
            'price_per_week' => 10320000,
            'price_per_month' => 37840000,
            'capacity' => 2,
        ]);

        $sonataTurn1 = $this->postJson(route('chatbot.send'), [
            'message' => 'phòng sonata',
        ]);
        $sonataTurn1->assertOk();
        $this->assertSame($sonata->id, $sonataTurn1->json('cards.0.id'));

        $sonataTurnMonth = $this->postJson(route('chatbot.send'), [
            'message' => 'giá phòng 1 tháng',
        ]);
        $sonataTurnMonth->assertOk();
        $this->assertSame($sonata->id, $sonataTurnMonth->json('cards.0.id'));
        $this->assertStringContainsString('Sonata Resort & Spa', (string) $sonataTurnMonth->json('reply'));
        $this->assertStringContainsString('37.840.000đ/tháng', (string) $sonataTurnMonth->json('reply'));
        $this->assertStringNotContainsString('hạng phòng phù hợp', (string) $sonataTurnMonth->json('reply'));

        $sonataTurnWeek = $this->postJson(route('chatbot.send'), [
            'message' => 'giá theo tuần',
        ]);
        $sonataTurnWeek->assertOk();
        $this->assertSame($sonata->id, $sonataTurnWeek->json('cards.0.id'));
        $this->assertStringContainsString('10.320.000đ/tuần', (string) $sonataTurnWeek->json('reply'));

        $sonataTurnDay = $this->postJson(route('chatbot.send'), [
            'message' => 'giá theo ngày',
        ]);
        $sonataTurnDay->assertOk();
        $this->assertSame($sonata->id, $sonataTurnDay->json('cards.0.id'));
        $this->assertStringContainsString('1.720.000đ/đêm', (string) $sonataTurnDay->json('reply'));

        $sanMarino = RoomType::create([
            'name' => 'San Marino Boutique Danang - Studio Deluxe',
            'category' => 'Hạng sang',
            'location' => 'Da Nang, VN',
            'price_per_day' => 6430000,
            'capacity' => 3,
        ]);

        $sanTurn1 = $this->postJson(route('chatbot.send'), [
            'message' => 'san marino',
        ]);
        $sanTurn1->assertOk();
        $this->assertSame($sanMarino->id, $sanTurn1->json('cards.0.id'));

        $sanBook = $this->postJson(route('chatbot.send'), [
            'message' => 'ĐẶT PHÒNG CHO TÔI',
        ]);
        $sanBook->assertOk();
        $this->assertSame($sanMarino->id, $sanBook->json('cards.0.id'));
        $this->assertStringContainsString('Chi tiết lưu trú', (string) $sanBook->json('reply'));
        $this->assertStringNotContainsString('hạng phòng phù hợp', (string) $sanBook->json('reply'));

        $joyauBleu = RoomType::create([
            'name' => 'Hôtel Le Joyau Bleu Hanoï - Royal Family Suite',
            'category' => 'Hạng sang',
            'location' => 'Hanoi, VN',
            'price_per_day' => 5523500,
            'capacity' => 3,
        ]);

        $frenchAccentSearch = $this->postJson(route('chatbot.send'), [
            'message' => 'le joyau bleu hanoi',
        ]);
        $frenchAccentSearch->assertOk();
        $this->assertSame($joyauBleu->id, $frenchAccentSearch->json('cards.0.id'));
        $this->assertStringContainsString('Joyau Bleu', (string) $frenchAccentSearch->json('reply'));
    }
}
