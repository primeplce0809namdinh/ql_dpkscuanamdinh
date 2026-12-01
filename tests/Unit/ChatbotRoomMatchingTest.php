<?php

namespace Tests\Unit;

use App\Services\GeminiService;
use PHPUnit\Framework\TestCase;

class ChatbotRoomMatchingTest extends TestCase
{
    private GeminiService $gemini;
    private array $sampleRooms;

    protected function setUp(): void
    {
        parent::setUp();
        $this->gemini = new GeminiService();
        $this->sampleRooms = [
            [
                'id' => 1,
                'name' => 'Khách sạn Mường Thanh - Phòng Tiêu Chuẩn',
                'category' => 'Tiêu chuẩn',
                'location' => 'Nha Trang, Việt Nam',
                'price_per_day' => 500000,
                'capacity' => 2,
                'bed_type' => '1 Giường Đôi',
                'size' => '28m²',
                'view' => 'Thành phố',
                'url' => '/rooms/1',
            ],
            [
                'id' => 2,
                'name' => 'InterContinental - Deluxe City View',
                'category' => 'Cao cấp',
                'location' => 'TP. Hồ Chí Minh, Việt Nam',
                'price_per_day' => 1500000,
                'capacity' => 2,
                'bed_type' => '1 Giường King',
                'size' => '35m²',
                'view' => 'Thành phố',
                'url' => '/rooms/2',
            ],
            [
                'id' => 3,
                'name' => 'Khách sạn Vinpearl Luxury - Grand Executive Suite',
                'category' => 'Thương gia',
                'location' => 'Đà Nẵng, Việt Nam',
                'price_per_day' => 4500000,
                'capacity' => 4,
                'bed_type' => '2 Giường King',
                'size' => '65m²',
                'view' => 'Biển Mỹ Khê',
                'url' => '/rooms/3',
            ],
            [
                'id' => 4,
                'name' => 'Khách sạn JW Marriott - Presidential Suite',
                'category' => 'Hạng sang',
                'location' => 'Phú Quốc, Việt Nam',
                'price_per_day' => 12000000,
                'capacity' => 6,
                'bed_type' => '3 Giường King',
                'size' => '120m²',
                'view' => 'Biển Bãi Khem',
                'url' => '/rooms/4',
            ],
            [
                'id' => 11,
                'name' => 'Khách sạn Silk Path Grand Sa Pa - Classic King Room',
                'category' => 'Cao cấp',
                'location' => 'Sa Pa, Việt Nam',
                'price_per_day' => 1200000,
                'capacity' => 2,
                'bed_type' => '1 Giường Đôi King Size',
                'size' => '38m²',
                'view' => 'Núi Fansipan & Thung lũng Mường Hoa',
                'url' => '/rooms/11',
            ],
        ];
    }

    public function test_matches_silk_path_when_user_types_khach_san_silk(): void
    {
        $match = $this->gemini->matchBestRoom('tôi muốn tìm Khách sạn Silk', $this->sampleRooms);
        $this->assertNotNull($match);
        $this->assertSame(11, $match['room']['id']);
        $this->assertStringContainsString('Silk Path', $match['room']['name']);
    }

    public function test_matches_silk_path_on_short_keyword(): void
    {
        $match = $this->gemini->matchBestRoom('khách sạn Silk', $this->sampleRooms);
        $this->assertNotNull($match);
        $this->assertSame(11, $match['room']['id']);

        $matchShort = $this->gemini->matchBestRoom('phòng silk', $this->sampleRooms);
        $this->assertNotNull($matchShort);
        $this->assertSame(11, $matchShort['room']['id']);
    }

    public function test_matches_silk_path_on_full_name(): void
    {
        $match = $this->gemini->matchBestRoom('tôi muốn đặt 1 phòng ở khách sạn Khách sạn Silk Path Grand Sa Pa - Classic King Room', $this->sampleRooms);
        $this->assertNotNull($match);
        $this->assertSame(11, $match['room']['id']);
    }

    public function test_detects_booking_intent_accurately(): void
    {
        $this->assertTrue($this->gemini->hasBookingIntent('tôi muốn đặt 1 phòng ở khách sạn Silk'));
        $this->assertTrue($this->gemini->hasBookingIntent('đặt phòng silk hộ tôi'));
        $this->assertTrue($this->gemini->hasBookingIntent('đặt phòng này hộ tôi'));
        $this->assertFalse($this->gemini->hasBookingIntent('tôi muốn tìm Khách sạn Silk'));
        $this->assertFalse($this->gemini->hasBookingIntent('cho tôi xem phòng silk'));
    }

    public function test_matches_other_hotels_accurately(): void
    {
        // Mường Thanh
        $matchMT = $this->gemini->matchBestRoom('cho tôi xem phòng mường thanh', $this->sampleRooms);
        $this->assertNotNull($matchMT);
        $this->assertSame(1, $matchMT['room']['id']);

        // JW Marriott
        $matchMarriott = $this->gemini->matchBestRoom('tôi muốn đặt phòng marriott', $this->sampleRooms);
        $this->assertNotNull($matchMarriott);
        $this->assertSame(4, $matchMarriott['room']['id']);

        // Vinpearl
        $matchVinpearl = $this->gemini->matchBestRoom('khách sạn vinpearl ở đà nẵng', $this->sampleRooms);
        $this->assertNotNull($matchVinpearl);
        $this->assertSame(3, $matchVinpearl['room']['id']);
    }

    public function test_detects_contextual_booking_intent(): void
    {
        $this->assertTrue($this->gemini->isContextualBookingIntent('đặt phòng này hộ tôi'));
        $this->assertTrue($this->gemini->isContextualBookingIntent('đặt phòng này'));
        $this->assertTrue($this->gemini->isContextualBookingIntent('đặt hộ tôi'));
        $this->assertTrue($this->gemini->isContextualBookingIntent('chốt phòng này'));
        $this->assertTrue($this->gemini->isContextualBookingIntent('tôi chọn phòng này'));
        $this->assertTrue($this->gemini->isContextualBookingIntent('lấy phòng này'));
        $this->assertFalse($this->gemini->isContextualBookingIntent('xin chào trợ lý'));
    }

    public function test_fallback_smart_reply_uses_context_room_not_random_room(): void
    {
        $context = [
            'user' => ['is_logged_in' => true],
            'rooms' => $this->sampleRooms,
            'last_matched_room' => $this->sampleRooms[4], // Silk Path Sa Pa (id: 11)
        ];

        $reply = $this->gemini->fallbackSmartReply('đặt phòng này hộ tôi', $context);

        // Phải nhắc đúng Khách sạn Silk Path Sa Pa, KHÔNG được gợi ý sang Mường Thanh
        $this->assertStringContainsString('Silk Path', $reply);
        $this->assertStringNotContainsString('Mường Thanh', $reply);
    }

    public function test_clean_bot_response_removes_asterisks(): void
    {
        $raw = "Dạ chào bạn! Mình là trợ lý của **Khách sạn 3 miền**. Khách sạn có các dịch vụ **tuyệt vời**!";
        $cleaned = $this->gemini->cleanBotResponse($raw);

        $this->assertStringNotContainsString('**', $cleaned);
        $this->assertStringContainsString('Khách sạn 3 miền', $cleaned);
    }

    public function test_city_search_does_not_hijack_to_single_room(): void
    {
        $match = $this->gemini->matchBestRoom('tìm phòng ở Đà Nẵng', $this->sampleRooms);
        $this->assertNull($match);
    }

    public function test_nonexistent_hotel_does_not_false_match_unrelated_room(): void
    {
        $match = $this->gemini->matchBestRoom('tìm phòng khách sạn Hoa Hồng Tím', $this->sampleRooms);
        $this->assertNull($match);
    }

    public function test_fallback_smart_reply_not_found_does_not_pretend_wrong_room(): void
    {
        $context = [
            'overview' => ['total_rooms' => 700],
            'rooms' => [],
            'alternatives' => [$this->sampleRooms[0]],
            'search_info' => [
                'mode' => 'not_found',
                'requested_name' => 'hoa hong tim',
                'relaxed_note' => 'Không tìm thấy phòng khớp tên "hoa hong tim".',
            ],
        ];

        $reply = $this->gemini->fallbackSmartReply('tìm phòng khách sạn Hoa Hồng Tím', $context);

        $this->assertStringContainsString('chưa tìm thấy', $reply);
        $this->assertStringContainsString('tham khảo', $reply);
    }

    public function test_fallback_smart_reply_search_list_returns_filtered_location_rooms(): void
    {
        $danangRooms = [$this->sampleRooms[2]]; // Vinpearl Đà Nẵng
        $context = [
            'overview' => ['total_rooms' => 700],
            'rooms' => $danangRooms,
            'search_info' => [
                'mode' => 'search_list',
                'total_matched' => 1,
            ],
        ];

        $reply = $this->gemini->fallbackSmartReply('tìm phòng ở Đà Nẵng', $context);

        $this->assertStringContainsString('Vinpearl Luxury', $reply);
        $this->assertStringContainsString('Đà Nẵng', $reply);
        $this->assertStringNotContainsString('Mường Thanh', $reply);
    }

    public function test_knowledge_service_searches_across_all_700_rooms_accurately(): void
    {
        $service = new class extends \App\Services\ChatbotKnowledgeService {
            public function getAllRooms(): array
            {
                return $this->loadRoomsFromJsonFallback();
            }
        };

        $all = $service->getAllRooms();
        $this->assertGreaterThanOrEqual(700, count($all));

        // 1. Tìm một khách sạn nằm ở cuối danh sách 700 khách sạn (VD: khách sạn thứ 650)
        $targetRoom = $all[649];
        $targetSearch = $service->analyzeAndSearchRooms('tìm phòng ' . $targetRoom['name'], 10);
        $this->assertSame('exact_room', $targetSearch['mode']);
        $this->assertSame($targetRoom['id'], $targetSearch['best_room']['id']);

        // 2. Tìm theo thành phố Đà Nẵng -> toàn bộ kết quả phải ở Đà Nẵng
        $danangSearch = $service->analyzeAndSearchRooms('tìm phòng ở Đà Nẵng', 10);
        $this->assertSame('search_list', $danangSearch['mode']);
        $this->assertNotEmpty($danangSearch['rooms']);
        foreach ($danangSearch['rooms'] as $r) {
            $locLower = mb_strtolower($r['location'] . ' ' . $r['name']);
            $this->assertTrue(str_contains($locLower, 'da nang') || str_contains($locLower, 'đà nẵng'));
        }

        // 3. Tìm phòng không tồn tại -> mode not_found, rooms rỗng
        $missingSearch = $service->analyzeAndSearchRooms('tìm phòng khách sạn Sao Băng Xanh XYZ', 10);
        $this->assertSame('not_found', $missingSearch['mode']);
        $this->assertEmpty($missingSearch['rooms']);

        // 4. Tìm phòng khác loại trừ các phòng đã gợi ý trước đó
        $excludedIds = [$danangSearch['rooms'][0]['id']];
        $diffSearch = $service->analyzeAndSearchRooms('tìm phòng khác ở Đà Nẵng', 10, $excludedIds);
        $this->assertSame('search_list', $diffSearch['mode']);
        $returnedIds = array_column($diffSearch['rooms'], 'id');
        $this->assertNotContains($excludedIds[0], $returnedIds);

        // 5. Định dạng thẻ phòng trực quan chuẩn giao diện trang chủ (kèm danh sách số phòng)
        $targetWithNumbers = $targetRoom;
        $targetWithNumbers['room_numbers'] = ['101', '102', '103'];
        $cards = $service->formatCardsForUi([$targetWithNumbers], 1);
        $this->assertCount(1, $cards);
        $this->assertArrayHasKey('image', $cards[0]);
        $this->assertArrayHasKey('voucher', $cards[0]);
        $this->assertArrayHasKey('orig_price_formatted', $cards[0]);
        $this->assertArrayHasKey('rating_score', $cards[0]);
        $this->assertSame('101, 102, 103', $cards[0]['room_numbers_text']);
        $this->assertSame('/rooms/' . $targetRoom['id'], $cards[0]['url']);

        // 6. Kiểm tra tìm Sunset Beach Resort KHÔNG bị lẫn HAIAN Beach (tỷ lệ khớp tên nghiêm ngặt)
        $sunsetSearch = $service->analyzeAndSearchRooms('tìm phòng Sunset Beach Resort', 10);
        $this->assertNotEmpty($sunsetSearch['rooms']);
        foreach ($sunsetSearch['rooms'] as $sr) {
            $this->assertStringContainsString('Sunset Beach', $sr['name']);
        }

        // 7. Kiểm tra bộ lọc tường minh từ Chatbot Filter Panel
        $explicitFiltered = $service->analyzeAndSearchRooms('Lọc phòng', 10, [], [
            'location' => 'Phu Quoc',
            'category' => 'Hạng sang',
            'price_range' => 'over_8m',
            'min_capacity' => 2,
            'sort' => 'price_asc',
        ]);
        $this->assertSame('search_list', $explicitFiltered['mode']);
        $this->assertNotEmpty($explicitFiltered['rooms']);
        foreach ($explicitFiltered['rooms'] as $fr) {
            $this->assertStringContainsString('Phu Quoc', $fr['location']);
            $this->assertSame('Hạng sang', $fr['category']);
            $this->assertGreaterThanOrEqual(8000000, $fr['price_per_day']);
            $this->assertGreaterThanOrEqual(2, $fr['capacity']);
        }
    }
}
