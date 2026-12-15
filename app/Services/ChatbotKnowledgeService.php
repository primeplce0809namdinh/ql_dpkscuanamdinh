<?php

namespace App\Services;

use App\Models\Review;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Service;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Throwable;

class ChatbotKnowledgeService
{
    /**
     * Bộ nhớ đệm cục bộ trong cùng một request để tránh truy vấn lặp lại.
     *
     * @var array<int, array<string, mixed>>|null
     */
    private ?array $requestRoomsCache = null;

    /**
     * Danh sách từ dừng (không mang nghĩa tên khách sạn riêng) để lọc nhiễu khi tìm kiếm.
     *
     * @var array<int, string>
     */
    private const STOP_WORDS = [
        'toi', 'minh', 'em', 'anh', 'chi', 'ban', 'quy', 'khach', 'ong', 'ba',
        'muon', 'can', 'tim', 'kiem', 'dat', 'book', 'giu', 'cho', 'xem', 'lay',
        'chot', 'chon', 'hoi', 'liet', 'ke', 'nhung',
        'cac', 'tat', 'ca', 'danh', 'sach', 'thong', 'tin', 'chi', 'tiet', 've',
        'cua', 'voi', 'va', 'hay', 'hoac', 'la', 'gi', 'nao', 'co', 'khong',
        'duoc', 'nhieu', 'bao', 'gia', 'tien', 'muc', 'khoang', 'duoi',
        'tren', 'tu', 'den', 'ngay', 'dem', 'nguoi', 'loai', 'hang', 'phan',
        'khuc', 'phong', 'hotel', 'khach', 'san', 'resort',
        'view', 'huong', 'dep', 'tot', 'nhat', 're', 'thap', 'khac', 'nua',
        'them', 'mot', 'sao', 'nhe', 'oi', 'giup', 'luon',
        'di', 'con', 'nay', 'day', 'kia', 'truoc', 'sau',
        'nhi', 'nha', 'thi', 'ma', 'nhu', 'the', 'trieu', 'nghin', 'ngan',
        'dong', 'vnd', 'tr', 'du', 'de', 'qua',
        'loc', 'bo', 'ap', 'dung', 'xin', 'chao', 'hi',
        'hello', 'alo', 'phai', 'it', 'gio', 'nhan', 'tra', 'luc', 'so',
        'do', 'ay', 'no', 'vay', 'thu', 'dau', 'cuoi', 'cung', 'ten',
    ];

    /**
     * Bản đồ ánh xạ địa điểm tiếng Việt (có/không dấu) & tiếng Anh trong CSDL.
     *
     * @var array<string, array<int, string>>
     */
    private const LOCATION_ALIASES = [
        'ha noi' => ['ha noi', 'hanoi'],
        'hanoi' => ['ha noi', 'hanoi'],
        'da nang' => ['da nang', 'danang'],
        'danang' => ['da nang', 'danang'],
        'nha trang' => ['nha trang', 'nhatrang', 'khanh hoa'],
        'nhatrang' => ['nha trang', 'nhatrang', 'khanh hoa'],
        'khanh hoa' => ['nha trang', 'khanh hoa', 'cam ranh'],
        'cam ranh' => ['cam ranh', 'nha trang', 'khanh hoa'],
        'phu quoc' => ['phu quoc', 'phuquoc', 'kien giang'],
        'phuquoc' => ['phu quoc', 'phuquoc', 'kien giang'],
        'ho chi minh' => ['ho chi minh', 'sai gon', 'saigon', 'tphcm'],
        'sai gon' => ['ho chi minh', 'sai gon', 'saigon', 'tphcm'],
        'saigon' => ['ho chi minh', 'sai gon', 'saigon', 'tphcm'],
        'tphcm' => ['ho chi minh', 'sai gon', 'saigon'],
        'tp hcm' => ['ho chi minh', 'sai gon', 'saigon'],
        'da lat' => ['da lat', 'dalat', 'lam dong'],
        'dalat' => ['da lat', 'dalat', 'lam dong'],
        'sa pa' => ['sa pa', 'sapa', 'lao cai'],
        'sapa' => ['sa pa', 'sapa', 'lao cai'],
        'vung tau' => ['vung tau', 'vungtau', 'ba ria'],
        'vungtau' => ['vung tau', 'vungtau', 'ba ria'],
        'hoi an' => ['hoi an', 'hoian', 'quang nam'],
        'hoian' => ['hoi an', 'hoian', 'quang nam'],
        'ha long' => ['ha long', 'halong', 'quang ninh'],
        'halong' => ['ha long', 'halong', 'quang ninh'],
        'quang ninh' => ['ha long', 'quang ninh'],
        'hue' => ['hue', 'thua thien'],
        'quy nhon' => ['quy nhon', 'quynhon', 'binh dinh'],
        'quynhon' => ['quy nhon', 'quynhon', 'binh dinh'],
        'ninh binh' => ['ninh binh'],
        'phan thiet' => ['phan thiet', 'mui ne', 'binh thuan'],
        'mui ne' => ['phan thiet', 'mui ne', 'binh thuan'],
        'can tho' => ['can tho'],
        'hai phong' => ['hai phong', 'cat ba'],
        'cat ba' => ['cat ba', 'hai phong'],
        'con dao' => ['con dao', 'ba ria'],
        'nam dinh' => ['nam dinh'],
        'ninh thuan' => ['ninh thuan', 'phan rang'],
        'thanh hoa' => ['thanh hoa'],
        'nghe an' => ['nghe an', 'cua lo', 'vinh'],
        'quang binh' => ['quang binh', 'dong hoi', 'phong nha'],
        'dong hoi' => ['dong hoi', 'quang binh'],
        'phu yen' => ['phu yen', 'tuy hoa'],
        'tuy hoa' => ['tuy hoa', 'phu yen'],
        'tam dao' => ['tam dao', 'vinh phuc'],
        'mai chau' => ['mai chau', 'hoa binh'],
        'moc chau' => ['moc chau', 'son la'],
        'buon ma thuot' => ['buon ma thuot', 'dak lak'],
        'pleiku' => ['pleiku', 'gia lai'],
    ];

    /**
     * Tạo mã định danh phiên bản dữ liệu (Data Version Fingerprint).
     * Tự động thay đổi ngay lập tức khi có hạng phòng, phòng vật lý hoặc dịch vụ được thêm/sửa/xóa.
     */
    public function getDataVersion(): string
    {
        try {
            $roomTypeCount = RoomType::count();
            $roomTypeMaxUpdate = RoomType::max('updated_at') ?? '0';
            $roomTypeMaxId = RoomType::max('id') ?? 0;
            $roomTypePriceSum = (int) RoomType::sum('price_per_day');

            $physicalCount = 0;
            $physicalMaxUpdate = '0';
            if (Schema::hasTable('rooms')) {
                $physicalCount = Room::count();
                $physicalMaxUpdate = Room::max('updated_at') ?? '0';
            }

            $serviceCount = 0;
            $serviceMaxUpdate = '0';
            if (Schema::hasTable('services')) {
                $serviceCount = Service::count();
                $serviceMaxUpdate = Service::max('updated_at') ?? '0';
            }

            $reviewCount = 0;
            $reviewMaxUpdate = '0';
            if (Schema::hasTable('reviews')) {
                $reviewCount = Review::count();
                $reviewMaxUpdate = Review::max('updated_at') ?? '0';
            }

            return md5(
                "v2_rt_{$roomTypeCount}_{$roomTypeMaxUpdate}_{$roomTypeMaxId}_{$roomTypePriceSum}_"
                ."rm_{$physicalCount}_{$physicalMaxUpdate}_"
                ."sv_{$serviceCount}_{$serviceMaxUpdate}_"
                ."rv_{$reviewCount}_{$reviewMaxUpdate}"
            );
        } catch (Throwable $e) {
            return 'v_'.time();
        }
    }

    /**
     * Tải toàn bộ dữ liệu tất cả hạng phòng và phòng vật lý theo thời gian thực từ CSDL.
     * Tự động làm mới ngay khi dữ liệu phòng thay đổi thông qua Data Version Fingerprint.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAllRooms(): array
    {
        if ($this->requestRoomsCache !== null) {
            return $this->requestRoomsCache;
        }

        $version = $this->getDataVersion();
        $cacheKey = 'chatbot_all_rooms_'.$version;

        try {
            $rooms = Cache::remember($cacheKey, 300, function () {
                return $this->fetchAllRoomsFromDatabase();
            });

            if (empty($rooms)) {
                $rooms = $this->loadRoomsFromJsonFallback();
            }

            $this->requestRoomsCache = $rooms;

            return $rooms;
        } catch (Throwable $e) {
            Log::warning('Chatbot getAllRooms cache/db error: '.$e->getMessage());

            try {
                $rooms = $this->fetchAllRoomsFromDatabase();
                if (! empty($rooms)) {
                    $this->requestRoomsCache = $rooms;

                    return $rooms;
                }
            } catch (Throwable $inner) {
                Log::warning('Chatbot fetchAllRoomsFromDatabase error: '.$inner->getMessage());
            }

            $fallback = $this->loadRoomsFromJsonFallback();
            $this->requestRoomsCache = $fallback;

            return $fallback;
        }
    }

    /**
     * Truy vấn toàn bộ RoomType cùng phòng vật lý từ MySQL.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function fetchAllRoomsFromDatabase(): array
    {
        $hasRoomsTable = Schema::hasTable('rooms');
        $query = RoomType::query()->orderBy('id');

        if ($hasRoomsTable) {
            $query->with('rooms');
        }
        if (Schema::hasTable('reviews')) {
            $query->withCount('reviews')->withAvg('reviews', 'rating');
        }

        $roomTypes = $query->get();
        if ($roomTypes->isEmpty()) {
            return [];
        }

        $formatted = [];
        foreach ($roomTypes as $rt) {
            $formatted[] = $this->formatSingleRoom($rt, $hasRoomsTable);
        }

        return $formatted;
    }

    /**
     * Chuẩn hóa dữ liệu 1 hạng phòng đầy đủ thông số + trường tìm kiếm đã chuẩn hóa.
     *
     * @return array<string, mixed>
     */
    protected function formatSingleRoom(RoomType $rt, bool $hasRoomsTable = true): array
    {
        $physicalRooms = ($hasRoomsTable && $rt->relationLoaded('rooms')) ? $rt->rooms : collect();
        $roomNumbers = $physicalRooms->pluck('room_number')->filter()->values()->toArray();
        sort($roomNumbers, SORT_NATURAL);
        $availableCount = $physicalRooms->whereNotIn('status', ['OOO', 'Occupied'])->count();
        $totalPhysical = $physicalRooms->count();

        $amenities = $rt->amenities_list;
        $bedType = $rt->display_bed_type ?? ($rt->bed_type ?: '1 Giường King/Queen');
        $size = $rt->display_size ?? (($rt->size_sqm ?: 35).' m²');
        $view = $rt->display_view ?? ($rt->view_type ?: 'Hướng nhìn đẹp');
        $location = $rt->location ?: 'Việt Nam';
        $description = trim((string) ($rt->description ?? ''));
        $pricePerDay = (int) $rt->price_per_day;
        $pricePerWeek = (int) ($rt->price_per_week ?: ($pricePerDay * 6));
        $pricePerMonth = (int) ($rt->price_per_month ?: ($pricePerDay * 22));

        $amenitiesStr = implode(', ', $amenities);
        $rawImage = (string) ($rt->image ?: ($rt->display_image ?? ''));
        $imageUrl = $this->normalizeImageUrl($rawImage, (int) $rt->id);
        $voucher = $rt->voucher;

        $reviewCount = (int) ($rt->reviews_count ?? 0);
        $ratingValue = $reviewCount > 0 ? round((float) ($rt->reviews_avg_rating ?? 0), 1) : 0.0;

        return [
            'id' => (int) $rt->id,
            'name' => (string) $rt->name,
            'category' => (string) $rt->category,
            'description' => $description,
            'location' => (string) $location,
            'price_per_day' => $pricePerDay,
            'price_per_week' => $pricePerWeek,
            'price_per_month' => $pricePerMonth,
            'price_formatted' => number_format($pricePerDay, 0, ',', '.').'đ/đêm',
            'price_week_formatted' => number_format($pricePerWeek, 0, ',', '.').'đ/tuần',
            'price_month_formatted' => number_format($pricePerMonth, 0, ',', '.').'đ/tháng',
            'capacity' => (int) ($rt->capacity ?: 2),
            'bed_type' => (string) $bedType,
            'size' => (string) $size,
            'size_sqm' => (int) ($rt->size_sqm ?: 35),
            'view' => (string) $view,
            'amenities' => $amenities,
            'amenities_text' => $amenitiesStr,
            'rating' => $ratingValue,
            'review_count' => $reviewCount,
            'image' => $imageUrl,
            'fallback_image' => $this->getFallbackImageById((int) $rt->id),
            'voucher' => $voucher,
            'url' => '/rooms/'.$rt->id,
            'room_numbers' => $roomNumbers,
            'available_rooms_count' => $availableCount,
            'total_physical_rooms' => $totalPhysical,
            '_norm_name' => $this->normalizeText((string) $rt->name),
            '_norm_location' => $this->normalizeText((string) $location),
            '_norm_category' => $this->normalizeText((string) $rt->category),
            '_norm_view' => $this->normalizeText((string) $view),
            '_norm_bed' => $this->normalizeText((string) $bedType),
            '_norm_amenities' => $this->normalizeText($amenitiesStr),
            '_norm_description' => $this->normalizeText($description),
        ];
    }

    /**
     * Lấy tóm tắt tổng quan tri thức hệ thống (Tự động cập nhật tức thì khi có dữ liệu mới).
     *
     * @return array<string, mixed>
     */
    public function getSystemOverview(): array
    {
        try {
            $allRooms = $this->getAllRooms();
            if (empty($allRooms)) {
                return $this->getFallbackOverview();
            }

            $totalRooms = count($allRooms);
            $prices = array_column($allRooms, 'price_per_day');
            $minPrice = ! empty($prices) ? min($prices) : 500000;
            $maxPrice = ! empty($prices) ? max($prices) : 15000000;

            $locationCounts = [];
            $categoryCounts = [];
            $totalPhysical = 0;
            $availablePhysical = 0;

            foreach ($allRooms as $room) {
                $parts = explode(',', (string) ($room['location'] ?? 'Việt Nam'));
                $city = trim($parts[0]);
                if (! empty($city)) {
                    $locationCounts[$city] = ($locationCounts[$city] ?? 0) + 1;
                }

                $cat = $room['category'] ?? 'Tiêu chuẩn';
                $categoryCounts[$cat] = ($categoryCounts[$cat] ?? 0) + 1;

                $totalPhysical += (int) ($room['total_physical_rooms'] ?? 0);
                $availablePhysical += (int) ($room['available_rooms_count'] ?? 0);
            }

            arsort($locationCounts);

            return [
                'total_rooms' => $totalRooms,
                'total_physical_rooms' => $totalPhysical,
                'available_physical_rooms' => $availablePhysical,
                'price_range' => [
                    'min' => (int) $minPrice,
                    'max' => (int) $maxPrice,
                    'min_formatted' => number_format($minPrice, 0, ',', '.').'đ/đêm',
                    'max_formatted' => number_format($maxPrice, 0, ',', '.').'đ/đêm',
                ],
                'locations' => array_keys($locationCounts),
                'location_counts' => $locationCounts,
                'categories' => array_keys($categoryCounts),
                'category_counts' => $categoryCounts,
                'services' => $this->getAllServices(),
                'updated_at' => now()->toDateTimeString(),
            ];
        } catch (Throwable $e) {
            Log::warning('Chatbot getSystemOverview fallback: '.$e->getMessage());

            return $this->getFallbackOverview();
        }
    }

    /**
     * Lấy danh sách tất cả các dịch vụ khách sạn kèm danh mục và đơn giá từ CSDL.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAllServices(): array
    {
        try {
            if (Schema::hasTable('services')) {
                $dbServices = Service::with('serviceCategory')->get();
                if ($dbServices->isNotEmpty()) {
                    return $dbServices->map(function ($s) {
                        return [
                            'id' => $s->id,
                            'name' => $s->name,
                            'price' => (int) $s->price,
                            'price_formatted' => number_format($s->price, 0, ',', '.').'đ',
                            'category' => $s->serviceCategory?->name ?? 'Ẩm thực & Tiện ích',
                        ];
                    })->toArray();
                }
            }
        } catch (Throwable $e) {
            Log::warning('Chatbot getAllServices error: '.$e->getMessage());
        }

        return [
            ['id' => 1, 'name' => 'Buffet sáng cao cấp', 'price' => 150000, 'price_formatted' => '150.000đ', 'category' => 'Ẩm thực & Tiện ích'],
            ['id' => 2, 'name' => 'Xe đưa đón sân bay 2 chiều', 'price' => 300000, 'price_formatted' => '300.000đ', 'category' => 'Vận chuyển & Đưa đón'],
            ['id' => 3, 'name' => 'Dịch vụ giặt ủi lấy ngay trong ngày', 'price' => 100000, 'price_formatted' => '100.000đ', 'category' => 'Dịch vụ phòng'],
            ['id' => 4, 'name' => 'Gói thư giãn Spa & Massage thảo dược', 'price' => 450000, 'price_formatted' => '450.000đ', 'category' => 'Sức khỏe & Làm đẹp'],
        ];
    }

    /**
     * Phân tích câu hỏi và tìm kiếm chính xác trên TOÀN BỘ 700+ phòng trong CSDL.
     * Hỗ trợ đồng thời tìm kiếm tự nhiên và bộ lọc cấu trúc trực tiếp từ giao diện (filters).
     *
     * @param  array<int, int>  $excludeIds
     * @param  array<string, mixed>|null  $explicitFilters
     * @return array<string, mixed>
     */
    public function analyzeAndSearchRooms(string $query, int $limit = 15, array $excludeIds = [], ?array $explicitFilters = null, ?int $preferredRoomId = null): array
    {
        $allRooms = $this->getAllRooms();
        $parsed = $this->parseSearchQuery($query, $allRooms);

        // Nếu có bộ lọc tường minh gửi từ giao diện Chatbot Filter -> Ghi đè / hợp nhất chính xác tuyệt đối
        if (! empty($explicitFilters) && is_array($explicitFilters)) {
            $parsed = $this->mergeExplicitFilters($parsed, $explicitFilters, $allRooms);
        }

        $emptyResponse = [
            'mode' => 'general',
            'rooms' => [],
            'alternatives' => [],
            'best_room' => null,
            'filters' => $parsed,
            'total_matched' => 0,
            'relaxed_note' => null,
            'filter_summary' => $this->buildFilterSummary($parsed),
        ];

        if (empty($allRooms)) {
            return $emptyResponse;
        }

        // 1. Tìm trực tiếp theo ID hạng phòng (/rooms/15 hoặc #15)
        if (! empty($parsed['room_id'])) {
            foreach ($allRooms as $room) {
                if ((int) $room['id'] === (int) $parsed['room_id']) {
                    $cleaned = $this->stripInternalFields($room);

                    return [
                        'mode' => 'exact_room',
                        'rooms' => [$cleaned],
                        'alternatives' => [],
                        'best_room' => $cleaned,
                        'filters' => $parsed,
                        'total_matched' => 1,
                        'relaxed_note' => null,
                        'filter_summary' => $this->buildFilterSummary($parsed),
                    ];
                }
            }

            return [
                'mode' => 'not_found',
                'rooms' => [],
                'alternatives' => $this->pickTopRooms($allRooms, 3, $excludeIds),
                'best_room' => null,
                'filters' => $parsed,
                'total_matched' => 0,
                'relaxed_note' => "Không tìm thấy hạng phòng có mã #{$parsed['room_id']} trong hệ thống.",
                'filter_summary' => $this->buildFilterSummary($parsed),
            ];
        }

        // 2. Tìm trực tiếp theo số phòng vật lý (VD: "phòng số 101", "số phòng 205")
        if (! empty($parsed['room_number'])) {
            $targetNum = mb_strtolower($parsed['room_number']);
            $matchedByNumber = [];
            foreach ($allRooms as $room) {
                foreach ($room['room_numbers'] ?? [] as $rn) {
                    if (mb_strtolower((string) $rn) === $targetNum) {
                        $matchedByNumber[] = $room;
                        break;
                    }
                }
            }

            if (! empty($matchedByNumber)) {
                $cleanedList = array_map([$this, 'stripInternalFields'], $matchedByNumber);

                return [
                    'mode' => count($cleanedList) === 1 ? 'exact_room' : 'search_list',
                    'rooms' => $cleanedList,
                    'alternatives' => [],
                    'best_room' => count($cleanedList) === 1 ? $cleanedList[0] : null,
                    'filters' => $parsed,
                    'total_matched' => count($cleanedList),
                    'relaxed_note' => null,
                    'filter_summary' => $this->buildFilterSummary($parsed),
                ];
            }

            return [
                'mode' => 'not_found',
                'rooms' => [],
                'alternatives' => $this->pickTopRooms($allRooms, 3, $excludeIds),
                'best_room' => null,
                'filters' => $parsed,
                'total_matched' => 0,
                'relaxed_note' => "Không tìm thấy số phòng {$parsed['room_number']} trong hệ thống.",
                'filter_summary' => $this->buildFilterSummary($parsed),
            ];
        }

        $nameTokens = $parsed['name_tokens'];
        $hasNameQuery = ! empty($nameTokens);
        $hasExplicit = ! empty($parsed['from_explicit_filter']);
        $hasStructuredFilters = ! empty($parsed['location_terms'])
            || ! empty($parsed['category'])
            || ! empty($parsed['voucher'])
            || ! empty($parsed['only_available'])
            || $parsed['min_price'] !== null
            || $parsed['max_price'] !== null
            || $parsed['min_capacity'] !== null
            || ! empty($parsed['feature_groups'])
            || $parsed['sort_price'] !== null
            || $parsed['wants_different']
            || $parsed['is_room_browse']
            || $hasExplicit;

        // Nếu câu hỏi mang tính chào hỏi / hỏi chính sách / giờ giấc / dịch vụ chung, không phải tìm phòng
        if (! $hasNameQuery && ! $hasStructuredFilters) {
            return [
                'mode' => 'general',
                'rooms' => $this->pickTopRooms($allRooms, min($limit, 6), $excludeIds),
                'alternatives' => [],
                'best_room' => null,
                'filters' => $parsed,
                'total_matched' => count($allRooms),
                'relaxed_note' => null,
                'filter_summary' => '',
            ];
        }

        // 3. Lọc ứng viên theo tiêu chí cấu trúc (địa điểm, phân khúc, giá, sức chứa, voucher, còn phòng, tiện ích)
        $pool = $allRooms;
        if ($parsed['wants_different'] && ! empty($excludeIds)) {
            $withoutExcluded = array_values(array_filter(
                $pool,
                fn (array $r): bool => ! in_array((int) $r['id'], $excludeIds, true)
            ));
            if (! empty($withoutExcluded)) {
                $pool = $withoutExcluded;
            }
        }

        $filtered = $this->applyStructuredFilters($pool, $parsed, true);
        $relaxedNote = null;

        // 4. TRƯỜNG HỢP A: Có từ khóa TÊN KHÁCH SẠN / TỪ KHÓA CỤ THỂ
        if ($hasNameQuery) {
            $searchSpace = ($hasExplicit || $parsed['has_explicit_location_prep'] || ! empty($parsed['category']) || $parsed['min_price'] !== null || $parsed['max_price'] !== null || $parsed['min_capacity'] !== null || ! empty($parsed['voucher']) || ! empty($parsed['only_available']))
                ? $filtered
                : $pool;

            $scoredMatches = $this->scoreRoomsByNameAndContext($searchSpace, $parsed, $preferredRoomId);

            // Nếu tìm bằng text tự nhiên kèm địa điểm mà tên khách sạn không có chữ địa điểm đó, thử tìm trên toàn pool rồi lọc lại
            if (empty($scoredMatches) && ! $hasExplicit && ! $parsed['has_explicit_location_prep'] && count($searchSpace) < count($pool)) {
                $scoredMatches = $this->scoreRoomsByNameAndContext($pool, $parsed, $preferredRoomId);
            }

            if (empty($scoredMatches)) {
                $alternatives = ! empty($filtered)
                    ? $this->sortAndLimitRooms($filtered, $parsed, min(4, $limit))
                    : $this->pickTopRooms($allRooms, 3, $excludeIds);

                return [
                    'mode' => 'not_found',
                    'rooms' => [],
                    'alternatives' => array_map([$this, 'stripInternalFields'], $alternatives),
                    'best_room' => null,
                    'filters' => $parsed,
                    'total_matched' => 0,
                    'requested_name' => implode(' ', $nameTokens),
                    'relaxed_note' => 'Không tìm thấy phòng/khách sạn khớp chính xác "'.implode(' ', $nameTokens).'" theo bộ lọc hiện tại.',
                    'filter_summary' => $this->buildFilterSummary($parsed),
                ];
            }

            $matchedRooms = array_map(fn (array $item): array => $this->stripInternalFields($item['room']), array_slice($scoredMatches, 0, $limit));
            $topItem = $scoredMatches[0];
            $secondItem = $scoredMatches[1] ?? null;

            $isClearSingleWinner = ! $hasExplicit && ! $parsed['wants_plural_list'] && (
                count($scoredMatches) === 1
                || $topItem['name_score'] >= ($secondItem['name_score'] ?? 0) + 150
                || ($topItem['exact_phrase'] && ! ($secondItem['exact_phrase'] ?? false))
                || (! empty($topItem['is_full_match']) && empty($secondItem['is_full_match']))
            );

            return [
                'mode' => $isClearSingleWinner ? 'exact_room' : 'search_list',
                'rooms' => $isClearSingleWinner ? [$matchedRooms[0]] : $matchedRooms,
                'alternatives' => [],
                'best_room' => $isClearSingleWinner ? $matchedRooms[0] : null,
                'filters' => $parsed,
                'total_matched' => $isClearSingleWinner ? 1 : count($scoredMatches),
                'relaxed_note' => null,
                'filter_summary' => $this->buildFilterSummary($parsed),
            ];
        }

        // 5. TRƯỜNG HỢP B: Tìm kiếm / Lọc danh sách theo tiêu chí (Địa điểm, Phân khúc, Giá, Sức chứa, Voucher, Tiện ích)
        if (empty($filtered)) {
            $summary = $this->buildFilterSummary($parsed);

            return [
                'mode' => 'not_found',
                'rooms' => [],
                'alternatives' => $this->pickTopRooms($allRooms, 3, $excludeIds),
                'best_room' => null,
                'filters' => $parsed,
                'total_matched' => 0,
                'relaxed_note' => 'Không có phòng nào thỏa mãn đồng thời bộ lọc'.($summary ? " ({$summary})" : '').'.',
                'filter_summary' => $summary,
            ];
        }

        $sortedRooms = $this->sortAndLimitRooms($filtered, $parsed, $limit);

        return [
            'mode' => 'search_list',
            'rooms' => array_map([$this, 'stripInternalFields'], $sortedRooms),
            'alternatives' => [],
            'best_room' => null,
            'filters' => $parsed,
            'total_matched' => count($filtered),
            'relaxed_note' => $relaxedNote,
            'filter_summary' => $this->buildFilterSummary($parsed),
        ];
    }

    /**
     * Tìm kiếm thông minh các phòng liên quan nhất với câu hỏi của khách hàng trong toàn bộ 700+ phòng.
     * Giữ tương thích ngược cho các lời gọi cũ.
     *
     * @return array<int, array<string, mixed>>
     */
    public function searchRelevantRooms(string $query, int $limit = 6): array
    {
        $analysis = $this->analyzeAndSearchRooms($query, $limit);

        if (! empty($analysis['rooms'])) {
            return $analysis['rooms'];
        }

        if ($analysis['mode'] === 'not_found') {
            return [];
        }

        return $analysis['alternatives'] ?? [];
    }

    /**
     * Phân tích cấu trúc truy vấn tìm phòng từ tiếng Việt / tiếng Anh tự nhiên.
     *
     * @param  array<int, array<string, mixed>>  $allRooms
     * @return array<string, mixed>
     */
    protected function parseSearchQuery(string $query, array $allRooms): array
    {
        // 1. Trích xuất ID phòng hoặc số phòng trước khi làm sạch
        $roomId = null;
        if (preg_match('/\/rooms\/(\d+)/i', $query, $m) || preg_match('/(?:id\s*phòng|mã\s*phòng|phòng\s*id|#)\s*(\d+)/iu', $query, $m)) {
            $roomId = (int) $m[1];
        }

        $roomNumber = null;
        if (preg_match('/(?:phòng\s*số|số\s*phòng)\s*([a-zA-Z0-9\-]+)/iu', $query, $m)) {
            $roomNumber = trim($m[1]);
        }

        // 2. Loại bỏ cụm ngày/giờ để các con số ngày tháng (VD: 26/11, 14:00, 3 đêm) không lẫn vào từ khóa tên phòng
        $strippedForSearch = preg_replace('/(?:từ\s*(?:ngày\s*)?)?\d{1,2}[\/\-]\d{1,2}(?:[\/\-]\d{2,4})?\s*(?:đến|-|->|tới|đến ngày)\s*\d{1,2}[\/\-]\d{1,2}(?:[\/\-]\d{2,4})?/iu', ' ', $query);
        $strippedForSearch = preg_replace('/\b\d{1,2}[\/\-]\d{1,2}(?:[\/\-]\d{2,4})?\b/', ' ', (string) $strippedForSearch);
        $strippedForSearch = preg_replace('/\b\d{1,2}:\d{2}\b/', ' ', (string) $strippedForSearch);
        $strippedForSearch = preg_replace('/\b\d+\s*(?:đêm|ngày)\b/iu', ' ', (string) $strippedForSearch);

        // Giữ lại số thập phân (VD: 1.5 triệu, 2,5tr) khi trích xuất khoảng giá
        $priceNorm = $this->normalizeTextKeepingDecimals((string) $strippedForSearch);
        $minPrice = null;
        $maxPrice = null;
        $sortPrice = null;

        if (preg_match('/\b(?:tu|khoang)?\s*(\d+(?:[\.,]\d+)?)\s*(?:den|toi|-)\s*(\d+(?:[\.,]\d+)?)\s*(?:trieu|tr|m)\b/', $priceNorm, $m)) {
            $minPrice = (int) round((float) str_replace(',', '.', $m[1]) * 1000000);
            $maxPrice = (int) round((float) str_replace(',', '.', $m[2]) * 1000000);
            $strippedForSearch = preg_replace('/(?:từ|khoảng)?\s*\d+(?:[\.,]\d+)?\s*(?:đến|tới|-)\s*\d+(?:[\.,]\d+)?\s*(?:triệu|tr|m)/iu', ' ', (string) $strippedForSearch);
        } elseif (preg_match('/\b(?:duoi|toi da|khong qua|nho hon)\s*(\d+(?:[\.,]\d+)?)\s*(trieu|tr|m|nghin|ngan|k)\b/', $priceNorm, $m)) {
            $mult = in_array($m[2], ['k', 'nghin', 'ngan'], true) ? 1000 : 1000000;
            $maxPrice = (int) round((float) str_replace(',', '.', $m[1]) * $mult);
            $strippedForSearch = preg_replace('/(?:dưới|tối đa|không quá|nhỏ hơn)\s*\d+(?:[\.,]\d+)?\s*(?:triệu|tr|m|nghìn|ngàn|k)/iu', ' ', (string) $strippedForSearch);
        } elseif (preg_match('/\b(?:tren|tu|lon hon)\s*(\d+(?:[\.,]\d+)?)\s*(trieu|tr|m|nghin|ngan|k)\b/', $priceNorm, $m)) {
            $mult = in_array($m[2], ['k', 'nghin', 'ngan'], true) ? 1000 : 1000000;
            $minPrice = (int) round((float) str_replace(',', '.', $m[1]) * $mult);
            $strippedForSearch = preg_replace('/(?:trên|từ|lớn hơn)\s*\d+(?:[\.,]\d+)?\s*(?:triệu|tr|m|nghìn|ngàn|k)/iu', ' ', (string) $strippedForSearch);
        } elseif (preg_match('/\b(\d+)\s*(?:tr|trieu)\s*(\d+)\b/', $priceNorm, $m)) {
            $center = (float) ($m[1].'.'.$m[2]) * 1000000;
            $minPrice = (int) round($center * 0.65);
            $maxPrice = (int) round($center * 1.35);
            $strippedForSearch = preg_replace('/\b\d+\s*(?:tr|triệu)\s*\d+\b/iu', ' ', (string) $strippedForSearch);
        } elseif (preg_match('/\b(?:tam|khoang|gia)?\s*(\d+(?:[\.,]\d+)?)\s*(trieu|tr|m|k)\b/', $priceNorm, $m)) {
            $mult = $m[2] === 'k' ? 1000 : 1000000;
            $center = (float) str_replace(',', '.', $m[1]) * $mult;
            $minPrice = (int) round($center * 0.65);
            $maxPrice = (int) round($center * 1.35);
            $strippedForSearch = preg_replace('/(?:tầm|khoảng|giá)?\s*\d+(?:[\.,]\d+)?\s*(?:triệu|tr|m|k)/iu', ' ', (string) $strippedForSearch);
        }

        $norm = $this->normalizeText((string) $strippedForSearch);

        $inquiryPhraseRegex = '/\b(?:bao nhieu tien|nhieu tien|may tien|gia bao nhieu|co gia bao nhieu|gia ca the nao|gia the nao|gia nhu the nao|gia thue|gia phong|muc gia|het bao nhieu|ton bao nhieu|bao nhieu|tien|la bao nhieu|la may|la gi|cho hoi|xin hoi|hoi ve|toi muon hoi|minh muon hoi|toi muon dat|minh muon dat|muon dat|dat phong|dat ho toi|dat giup toi|dat cho toi|dat ho|dat giup|book ho|tim kiem|tim giup|tu van|giup toi|ho toi|theo ngay|theo tuan|theo thang|gia ngay|gia tuan|gia thang|1 dem|mot dem|chi tiet|thong tin|con phong khong|con trong khong|co tot khong|co dep khong|o dau|phong nay|phong do|tien nghi|tien ich|quy dinh|noi quy|chinh sach|luu tru|noi that|trang bi|nhu the nao|nhu nao|ra sao|bao gom gi|co nhung gi|thu tuc|hoan tien)\b/';

        // Giữ lại cụm tên khách sạn/phòng nguyên vẹn (bao gồm "La", "Resort", "Hotel"...) trước khi tách stop words
        $rawNamePhrase = trim((string) preg_replace($inquiryPhraseRegex, ' ', $norm));
        $rawNamePhrase = trim((string) preg_replace('/\s+/', ' ', $rawNamePhrase));

        // 3. Nhận diện ý muốn xem phòng khác / danh sách nhiều phòng (loại trừ hoàn toàn câu lệnh đặt phòng / hỏi thuộc tính nối tiếp)
        $wantsDifferent = (bool) preg_match('/\b(phong khac|khac di|cai khac|lua chon khac|goi y khac|khach san khac|xem them|doi phong)\b/', $norm);
        $wantsPluralList = (bool) preg_match('/\b(cac phong|nhung phong|danh sach|tat ca|bao nhieu phong|co nhung|liet ke|goi y|nhieu phong|phong nao|o dau)\b/', $norm) || $wantsDifferent;
        $hasContextualPronoun = (bool) preg_match('/\b(phong nay|phong do|phong kia|phong ay|phong day|phong vua roi|phong truoc|khach san nay|khach san do|khach san kia|hang phong nay|hang phong do|can nay|can do|cai nay|cai do|cai kia|cai dau tien|phong dau tien|cai thu \d+|phong thu \d+|o do|o day|cua no)\b/', $norm);
        $isBookingCommandOnly = (bool) preg_match('/\b(dat phong|dat ho|dat giup|dat cho toi|dat ngay|dat luon|book phong|book ho|giu phong|chot phong)\b/', $norm)
            && ! preg_match('/\b(tim|kiem|liet ke|danh sach|goi y|phong nao|khach san nao|cac phong|nhung phong)\b/', $norm);
        $isPolicyOrAttrOnly = (bool) preg_match('/\b(tien nghi|tien ich|quy dinh|noi quy|chinh sach|luu tru|noi that|trang bi|thu tuc|hoan tien|gio nhan|gio tra|check in|check out|thong tin|chi tiet|mo ta|gioi thieu|danh gia|review|gia|bao nhieu|nhieu tien|may tien|muc gia|gia thue|gia phong|gia ngay|gia tuan|gia thang|theo ngay|theo tuan|theo thang|(?:\d+|mot)\s*(?:thang|tuan|ngay|dem))\b/', $norm)
            && ! preg_match('/\b(tim|kiem|liet ke|danh sach|goi y|phong nao|khach san nao|cac phong|nhung phong|re nhat|dat nhat|duoi|tren|khoang|tam)\b/', $norm);
        $isRoomBrowse = ! $isBookingCommandOnly
            && ! $isPolicyOrAttrOnly
            && ! $hasContextualPronoun
            && (bool) preg_match('/\b(tim|tim kiem|liet ke|danh sach|goi y|tu van|phong nao|khach san nao|cac phong|nhung phong|cho xem phong|xem phong)\b/', $norm);

        // 3.5 Nhận diện mã ưu đãi (Voucher) và yêu cầu phòng còn trống
        $voucher = null;
        if (preg_match('/\b(summer20|he ruc ro|giam 20)\b/', $norm)) {
            $voucher = 'SUMMER20';
            $norm = trim(preg_replace('/\b(summer20|he ruc ro|giam 20)\b/', ' ', $norm));
        } elseif (preg_match('/\b(sweetlove|goi lang man|lang man|trang mat)\b/', $norm)) {
            $voucher = 'SWEETLOVE';
            $norm = trim(preg_replace('/\b(sweetlove|goi lang man|lang man|trang mat)\b/', ' ', $norm));
        } elseif (preg_match('/\b(earlybird|early bird|dat som|giam 15)\b/', $norm)) {
            $voucher = 'EARLYBIRD';
            $norm = trim(preg_replace('/\b(earlybird|early bird|dat som|giam 15)\b/', ' ', $norm));
        }

        $onlyAvailable = (bool) preg_match('/\b(con phong|con trong|phong trong|dang trong)\b/', $norm);
        if ($onlyAvailable) {
            $norm = trim(preg_replace('/\b(con phong|con trong|phong trong|dang trong)\b/', ' ', $norm));
        }

        // 4. Nhận diện phân khúc phòng (Category)
        $category = null;
        $categoryPhrases = [
            'sieu cao cap' => 'Hạng sang',
            'hang sang' => 'Hạng sang',
            '5 sao' => 'Hạng sang',
            'thuong gia' => 'Thương gia',
            '4 sao' => 'Thương gia',
            'trung binh' => 'Cao cấp',
            'cao cap' => 'Cao cấp',
            '3 sao' => 'Cao cấp',
            'tieu chuan' => 'Tiêu chuẩn',
            'binh dan' => 'Tiêu chuẩn',
            '2 sao' => 'Tiêu chuẩn',
        ];
        foreach ($categoryPhrases as $phrase => $mappedCategory) {
            if (preg_match('/\b'.preg_quote($phrase, '/').'\b/', $norm)) {
                $category = $mappedCategory;
                $norm = trim(preg_replace('/\b'.preg_quote($phrase, '/').'\b/', ' ', $norm));
                break;
            }
        }

        // 5. Nhận diện yêu cầu rẻ nhất / đắt nhất
        if (preg_match('/\b(re nhat|gia re|gia thap|tiet kiem|thap nhat)\b/', $norm)) {
            $sortPrice = 'asc';
        } elseif (preg_match('/\b(dat nhat|cao nhat|sang nhat|vip nhat)\b/', $norm)) {
            $sortPrice = 'desc';
        }

        // 6. Nhận diện sức chứa (số người/khách)
        $minCapacity = null;
        if (preg_match('/\b(\d+)\s*(?:nguoi|khach)\b/', $norm, $m)) {
            $minCapacity = max(1, (int) $m[1]);
            $norm = trim(str_replace($m[0], ' ', $norm));
        } elseif (preg_match('/\b(gia dinh|nhom ban|dong nguoi)\b/', $norm)) {
            $minCapacity = 4;
            $norm = trim(preg_replace('/\b(gia dinh|nhom ban|dong nguoi)\b/', ' ', $norm));
        } elseif (preg_match('/\bphong doi\b/', $norm)) {
            $minCapacity = 2;
        } elseif (preg_match('/\bphong don\b/', $norm)) {
            $minCapacity = 1;
            $norm = trim(preg_replace('/\bphong don\b/', ' ', $norm));
        }

        // 7. Nhận diện tiện ích / hướng view / loại giường (mở rộng spa, bữa sáng, biển...)
        $featureGroups = [];
        $featureMap = $this->getFeatureSynonymsMap();
        $featureTriggers = [
            'bien' => ['view bien', 'huong bien', 'gan bien', 'mat bien', 'bai bien', 'ra bien', 'o bien', 'bien'],
            'nui' => ['view nui', 'huong nui', 'ngam nui', 'doi nui', 'tren nui'],
            'song' => ['view song', 'huong song', 'ven song'],
            'thanh_pho' => ['view thanh pho', 'huong thanh pho', 'trung tam thanh pho', 'gan trung tam'],
            'ho_boi' => ['ho boi', 'be boi', 'boi loi', 'vo cuc'],
            'spa' => ['co spa', 'dich vu spa', 'massage', 'spa'],
            'bua_sang' => ['bua sang', 'an sang', 'buffet sang', 'buffet'],
            'ban_cong' => ['ban cong', 'balcony'],
            'giuong_doi' => ['giuong doi', 'giuong lon', 'phong doi'],
            'hai_giuong' => ['2 giuong', 'hai giuong', 'twin'],
        ];
        foreach ($featureTriggers as $key => $triggers) {
            foreach ($triggers as $trigger) {
                if (preg_match('/\b'.preg_quote($trigger, '/').'\b/', $norm)) {
                    $featureGroups[$key] = $featureMap[$key];
                    $norm = trim(preg_replace('/\b'.preg_quote($trigger, '/').'\b/', ' ', $norm));
                    break;
                }
            }
        }

        // 8. Nhận diện địa điểm (từ bản đồ tĩnh + tự động quét thêm các thành phố mới có trong CSDL)
        $locationAliases = self::LOCATION_ALIASES;
        foreach ($allRooms as $r) {
            $cityPart = trim(explode(',', (string) ($r['location'] ?? ''))[0]);
            $normCity = $this->normalizeText($cityPart);
            if (strlen($normCity) >= 3 && ! isset($locationAliases[$normCity])) {
                $locationAliases[$normCity] = [$normCity];
            }
        }

        // Sắp xếp từ khóa địa điểm dài trước để khớp "ho chi minh" trước "chi"
        $aliasKeys = array_keys($locationAliases);
        usort($aliasKeys, fn (string $a, string $b): int => strlen($b) <=> strlen($a));

        $locationTerms = [];
        $matchedLocationKeyword = null;
        $hasExplicitLocationPrep = false;

        foreach ($aliasKeys as $locKey) {
            if (preg_match('/\b(?:o|tai|khu vuc|thanh pho|tp|tinh|gan|di|den|du lich)?\s*'.preg_quote($locKey, '/').'\b/', $norm, $locMatch)) {
                $fullMatched = trim($locMatch[0]);
                $hasExplicitLocationPrep = $fullMatched !== $locKey;
                $locationTerms = $locationAliases[$locKey];
                $matchedLocationKeyword = $locKey;

                // Nếu có giới từ địa điểm ("ở Đà Nẵng", "tại Hà Nội") thì loại khỏi token tên khách sạn
                if ($hasExplicitLocationPrep) {
                    $norm = trim(preg_replace('/\b'.preg_quote($fullMatched, '/').'\b/', ' ', $norm, 1));
                }
                break;
            }
        }

        // 9. Trích xuất các từ khóa TÊN KHÁCH SẠN / PHÒNG còn lại (loại bỏ cụm từ hội thoại theo cụm nguyên vẹn trước khi tách từ dừng)
        $normForTokens = trim((string) preg_replace(
            '/\b(?:tien nghi|tien ich|quy dinh|noi quy|chinh sach|luu tru|noi that|trang bi|nhu the nao|nhu nao|ra sao|bao gom gi|co nhung gi|thu tuc|hoan tien|huy phong|vui long|thanh pho|khu vuc|dia diem|danh sach|tat ca|tu van|goi y|tim kiem|hien nay|vua roi|trung tam|bua sang|uu dai|khuyen mai|mien phi|tieu chi|sap xep|san sang|gio nhan|gio tra|(?:\d+|mot|theo|gia)\s*(?:thang|tuan|ngay|dem)|(?:thang|tuan|ngay|dem)\s*(?:la bao nhieu|bao nhieu)|phong do|phong nay|phong kia|phong ay|phong day|phong vua roi|phong truoc|khach san do|khach san nay|khach san kia|hang phong do|hang phong nay|can do|can nay|cai do|cai nay|cai kia|cai dau tien|phong dau tien|cai thu \d+|phong thu \d+|o do|o day|cua no)\b/',
            ' ',
            $norm
        ));
        $rawTokens = array_values(array_filter(preg_split('/\s+/', $normForTokens) ?: [], fn (string $t): bool => strlen($t) >= 2));
        $nameTokens = array_values(array_filter($rawTokens, fn (string $t): bool => ! in_array($t, self::STOP_WORDS, true)));

        // Nếu không còn từ khóa nào khác ngoài tên thành phố (VD: "tìm phòng Đà Nẵng", "khách sạn Phú Quốc"), đây là tìm theo thành phố
        if ($matchedLocationKeyword !== null) {
            $locWords = explode(' ', $matchedLocationKeyword);
            $nonLocTokens = array_values(array_filter($nameTokens, fn (string $t): bool => ! in_array($t, $locWords, true)));
            if (empty($nonLocTokens)) {
                $nameTokens = [];
                $hasExplicitLocationPrep = true;
            }
        }

        return [
            'room_id' => $roomId,
            'room_number' => $roomNumber,
            'location' => $matchedLocationKeyword,
            'location_terms' => $locationTerms,
            'has_explicit_location_prep' => $hasExplicitLocationPrep,
            'category' => $category,
            'voucher' => $voucher,
            'only_available' => $onlyAvailable,
            'min_price' => $minPrice,
            'max_price' => $maxPrice,
            'sort_price' => $sortPrice,
            'min_capacity' => $minCapacity,
            'feature_groups' => $featureGroups,
            'name_tokens' => $nameTokens,
            'raw_name_phrase' => $rawNamePhrase,
            'wants_different' => $wantsDifferent,
            'wants_plural_list' => $wantsPluralList,
            'is_room_browse' => $isRoomBrowse,
            'from_explicit_filter' => false,
        ];
    }

    /**
     * Bản đồ từ đồng nghĩa tiện ích/view dùng chung cho cả NLP và Bộ lọc giao diện.
     *
     * @return array<string, array<int, string>>
     */
    protected function getFeatureSynonymsMap(): array
    {
        return [
            'bien' => ['bien', 'ocean', 'beach', 'sea', 'vinh'],
            'nui' => ['nui', 'mountain', 'fansipan', 'rung', 'doi'],
            'song' => ['song', 'river'],
            'thanh_pho' => ['thanh pho', 'city', 'trung tam'],
            'ho_boi' => ['ho boi', 'be boi', 'pool', 'vo cuc'],
            'spa' => ['spa', 'massage', 'xong hoi'],
            'bua_sang' => ['bua sang', 'an sang', 'buffet'],
            'ban_cong' => ['ban cong', 'balcony', 'san thuong'],
            'giuong_doi' => ['giuong doi', 'king', 'queen'],
            'hai_giuong' => ['2 giuong', 'hai giuong', 'twin'],
        ];
    }

    /**
     * Hợp nhất bộ lọc tường minh gửi từ Chatbot Filter Panel.
     *
     * @param  array<string, mixed>  $parsed
     * @param  array<string, mixed>  $explicit
     * @param  array<int, array<string, mixed>>  $allRooms
     * @return array<string, mixed>
     */
    protected function mergeExplicitFilters(array $parsed, array $explicit, array $allRooms): array
    {
        $parsed['from_explicit_filter'] = true;
        $parsed['wants_plural_list'] = true;
        $parsed['is_room_browse'] = true;
        $parsed['name_tokens'] = [];

        if (! empty($explicit['keyword'])) {
            $kwNorm = $this->normalizeText((string) $explicit['keyword']);
            $kwTokens = array_values(array_filter(
                preg_split('/\s+/', $kwNorm) ?: [],
                fn (string $t): bool => strlen($t) >= 2 && ! in_array($t, self::STOP_WORDS, true)
            ));
            $parsed['name_tokens'] = $kwTokens;
        }

        if (! empty($explicit['location'])) {
            $locNorm = $this->normalizeText((string) $explicit['location']);
            $aliases = self::LOCATION_ALIASES;
            foreach ($allRooms as $r) {
                $cityPart = trim(explode(',', (string) ($r['location'] ?? ''))[0]);
                $cNorm = $this->normalizeText($cityPart);
                if (strlen($cNorm) >= 3 && ! isset($aliases[$cNorm])) {
                    $aliases[$cNorm] = [$cNorm];
                }
            }
            $parsed['location'] = (string) $explicit['location'];
            $parsed['location_terms'] = $aliases[$locNorm] ?? [$locNorm];
            $parsed['has_explicit_location_prep'] = true;
        } else {
            $parsed['location'] = null;
            $parsed['location_terms'] = [];
            $parsed['has_explicit_location_prep'] = false;
        }

        $parsed['category'] = ! empty($explicit['category']) ? (string) $explicit['category'] : null;

        $priceRange = (string) ($explicit['price_range'] ?? '');
        $parsed['min_price'] = null;
        $parsed['max_price'] = null;
        if ($priceRange === 'under_1m') {
            $parsed['max_price'] = 1000000;
        } elseif ($priceRange === '1m_2m') {
            $parsed['min_price'] = 1000000;
            $parsed['max_price'] = 2000000;
        } elseif ($priceRange === '2m_4m') {
            $parsed['min_price'] = 2000000;
            $parsed['max_price'] = 4000000;
        } elseif ($priceRange === '4m_8m') {
            $parsed['min_price'] = 4000000;
            $parsed['max_price'] = 8000000;
        } elseif ($priceRange === 'over_8m') {
            $parsed['min_price'] = 8000000;
        }

        $parsed['min_capacity'] = ! empty($explicit['min_capacity']) ? (int) $explicit['min_capacity'] : null;
        $parsed['voucher'] = ! empty($explicit['voucher']) ? strtoupper((string) $explicit['voucher']) : null;
        $parsed['only_available'] = ! empty($explicit['only_available']);

        $parsed['feature_groups'] = [];
        if (! empty($explicit['feature'])) {
            $map = $this->getFeatureSynonymsMap();
            $featKey = (string) $explicit['feature'];
            if (isset($map[$featKey])) {
                $parsed['feature_groups'][$featKey] = $map[$featKey];
            }
        }

        $sort = (string) ($explicit['sort'] ?? '');
        $parsed['sort_price'] = match ($sort) {
            'price_asc' => 'asc',
            'price_desc' => 'desc',
            default => null,
        };

        return $parsed;
    }

    /**
     * Tạo chuỗi tóm tắt các bộ lọc đang áp dụng để hiển thị rõ cho người dùng.
     *
     * @param  array<string, mixed>  $parsed
     */
    protected function buildFilterSummary(array $parsed): string
    {
        $parts = [];
        if (! empty($parsed['name_tokens'])) {
            $parts[] = 'Từ khóa: '.implode(' ', $parsed['name_tokens']);
        }
        if (! empty($parsed['location'])) {
            $parts[] = 'Địa điểm: '.$parsed['location'];
        }
        if (! empty($parsed['category'])) {
            $parts[] = 'Phân khúc: '.$parsed['category'];
        }
        if ($parsed['min_price'] !== null && $parsed['max_price'] !== null) {
            $parts[] = 'Giá: '.number_format((int) $parsed['min_price'], 0, ',', '.').'đ - '.number_format((int) $parsed['max_price'], 0, ',', '.').'đ';
        } elseif ($parsed['max_price'] !== null) {
            $parts[] = 'Giá: ≤ '.number_format((int) $parsed['max_price'], 0, ',', '.').'đ';
        } elseif ($parsed['min_price'] !== null) {
            $parts[] = 'Giá: ≥ '.number_format((int) $parsed['min_price'], 0, ',', '.').'đ';
        }
        if (! empty($parsed['min_capacity'])) {
            $parts[] = 'Từ '.$parsed['min_capacity'].' khách';
        }
        if (! empty($parsed['voucher'])) {
            $parts[] = 'Mã: '.$parsed['voucher'];
        }
        if (! empty($parsed['feature_groups'])) {
            $featLabels = [
                'bien' => 'View biển',
                'nui' => 'View núi',
                'song' => 'View sông',
                'thanh_pho' => 'View thành phố',
                'ho_boi' => 'Hồ bơi',
                'spa' => 'Có Spa',
                'bua_sang' => 'Bữa sáng',
                'ban_cong' => 'Ban công',
                'giuong_doi' => 'Giường đôi lớn',
                'hai_giuong' => '2 giường',
            ];
            foreach (array_keys($parsed['feature_groups']) as $fk) {
                $parts[] = $featLabels[$fk] ?? $fk;
            }
        }
        if (! empty($parsed['only_available'])) {
            $parts[] = 'Còn phòng trống';
        }
        if ($parsed['sort_price'] === 'asc') {
            $parts[] = 'Giá thấp → cao';
        } elseif ($parsed['sort_price'] === 'desc') {
            $parts[] = 'Giá cao → thấp';
        }

        return implode(' • ', $parts);
    }

    /**
     * Lọc danh sách phòng theo tiêu chí cấu trúc (địa điểm, phân khúc, giá, sức chứa, voucher, còn phòng, tiện ích).
     *
     * @param  array<int, array<string, mixed>>  $rooms
     * @param  array<string, mixed>  $parsed
     * @return array<int, array<string, mixed>>
     */
    protected function applyStructuredFilters(array $rooms, array $parsed, bool $includeFeatures = true): array
    {
        return array_values(array_filter($rooms, function (array $room) use ($parsed, $includeFeatures): bool {
            if (! empty($parsed['location_terms'])) {
                $locText = $room['_norm_location'] ?? '';
                $locHit = false;
                foreach ($parsed['location_terms'] as $term) {
                    if (preg_match('/\b'.preg_quote($term, '/').'\b/', $locText)) {
                        $locHit = true;
                        break;
                    }
                }
                if (! $locHit) {
                    return false;
                }
            }

            if (! empty($parsed['category']) && ($room['category'] ?? '') !== $parsed['category']) {
                return false;
            }

            if (! empty($parsed['voucher']) && strtoupper((string) ($room['voucher']['code'] ?? '')) !== strtoupper((string) $parsed['voucher'])) {
                return false;
            }

            if (! empty($parsed['only_available'])) {
                $totalPhys = (int) ($room['total_physical_rooms'] ?? 0);
                $availCount = (int) ($room['available_rooms_count'] ?? 0);
                if ($totalPhys > 0 && $availCount <= 0) {
                    return false;
                }
            }

            if ($parsed['min_price'] !== null && (int) $room['price_per_day'] < (int) $parsed['min_price']) {
                return false;
            }

            if ($parsed['max_price'] !== null && (int) $room['price_per_day'] > (int) $parsed['max_price']) {
                return false;
            }

            if ($parsed['min_capacity'] !== null && (int) $room['capacity'] < (int) $parsed['min_capacity']) {
                return false;
            }

            if ($includeFeatures && ! empty($parsed['feature_groups'])) {
                $fullText = ($room['_norm_view'] ?? '').' '
                    .($room['_norm_bed'] ?? '').' '
                    .($room['_norm_amenities'] ?? '').' '
                    .($room['_norm_name'] ?? '').' '
                    .($room['_norm_description'] ?? '');

                foreach ($parsed['feature_groups'] as $synonyms) {
                    $hit = false;
                    foreach ($synonyms as $syn) {
                        if (preg_match('/\b'.preg_quote($syn, '/').'\b/', $fullText)) {
                            $hit = true;
                            break;
                        }
                    }
                    if (! $hit) {
                        return false;
                    }
                }
            }

            return true;
        }));
    }

    /**
     * Nới lỏng điều kiện phụ nếu tổ hợp điều kiện quá chặt trả về 0 kết quả,
     * nhưng vẫn giữ ưu tiên địa điểm nếu khách đã chọn địa điểm.
     *
     * @param  array<int, array<string, mixed>>  $pool
     * @param  array<string, mixed>  $parsed
     * @return array{rooms: array<int, array<string, mixed>>, note: string|null}
     */
    protected function relaxStructuredFilters(array $pool, array $parsed): array
    {
        // Thử bỏ điều kiện tiện ích/view trước
        if (! empty($parsed['feature_groups'])) {
            $attempt = $this->applyStructuredFilters($pool, $parsed, false);
            if (! empty($attempt)) {
                return [
                    'rooms' => $attempt,
                    'note' => 'Chưa có phòng khớp đầy đủ toàn bộ tiện ích phụ, em hiển thị các phòng phù hợp nhất theo địa điểm/mức giá của quý khách.',
                ];
            }
        }

        // Thử giữ địa điểm + sức chứa, bỏ giới hạn giá/phân khúc chặt
        if (! empty($parsed['location_terms'])) {
            $locOnly = $parsed;
            $locOnly['category'] = null;
            $locOnly['min_price'] = null;
            $locOnly['max_price'] = null;
            $locOnly['feature_groups'] = [];
            $attempt = $this->applyStructuredFilters($pool, $locOnly, false);
            if (! empty($attempt)) {
                return [
                    'rooms' => $attempt,
                    'note' => 'Hiện chưa có phòng đúng toàn bộ mức giá/phân khúc yêu cầu tại khu vực này, em gửi các lựa chọn gần nhất tại cùng địa điểm để quý khách tham khảo.',
                ];
            }
        }

        return ['rooms' => [], 'note' => null];
    }

    /**
     * Chấm điểm chính xác các phòng theo từ khóa TÊN KHÁCH SẠN / PHÒNG.
     * Sử dụng khớp ranh giới từ (word-boundary) để tránh từ ngắn (VD: "re", "la", "co") khớp nhầm vào bên trong từ khác.
     *
     * @param  array<int, array<string, mixed>>  $rooms
     * @param  array<string, mixed>  $parsed
     * @return array<int, array<string, mixed>>
     */
    protected function scoreRoomsByNameAndContext(array $rooms, array $parsed, ?int $preferredRoomId = null): array
    {
        $tokens = $parsed['name_tokens'];
        $rawNamePhrase = trim((string) ($parsed['raw_name_phrase'] ?? ''));
        $locWords = ! empty($parsed['location']) ? explode(' ', $parsed['location']) : [];
        $coreTokens = ! empty($locWords)
            ? array_values(array_filter($tokens, fn (string $t): bool => ! in_array($t, $locWords, true)))
            : $tokens;
        if (empty($coreTokens)) {
            $coreTokens = $tokens;
        }

        $exactPhrase = implode(' ', $tokens);
        $corePhrase = implode(' ', $coreTokens);
        $results = [];

        foreach ($rooms as $room) {
            $normName = $room['_norm_name'] ?? $this->normalizeText((string) ($room['name'] ?? ''));
            $normLoc = $room['_norm_location'] ?? $this->normalizeText((string) ($room['location'] ?? ''));
            $nameParts = explode(' - ', (string) ($room['name'] ?? ''), 2);
            $normHotelPart = $this->normalizeText($nameParts[0]);

            $nameScore = 0.0;
            $exactHit = false;
            $isFullMatch = false;

            // Khớp chính xác tuyệt đối toàn bộ tên khách sạn + hạng phòng (giữ cả "La", "Resort", "Hotel")
            if ($rawNamePhrase !== '' && $normName === $rawNamePhrase) {
                $nameScore += 3000.0;
                $exactHit = true;
                $isFullMatch = true;
            } elseif ($rawNamePhrase !== '' && strlen($rawNamePhrase) >= 5 && preg_match('/\b'.preg_quote($rawNamePhrase, '/').'\b/', $normName)) {
                $nameScore += 1800.0;
                $exactHit = true;
                $isFullMatch = true;
            }

            if (! empty($exactPhrase) && preg_match('/\b'.preg_quote($exactPhrase, '/').'\b/', $normName)) {
                $nameScore += 700.0;
                $exactHit = true;
            } elseif (! empty($corePhrase) && preg_match('/\b'.preg_quote($corePhrase, '/').'\b/', $normName)) {
                $nameScore += 550.0;
                $exactHit = true;
            }

            // Bigrams trong tên phòng
            for ($i = 0; $i < count($tokens) - 1; $i++) {
                $bigram = $tokens[$i].' '.$tokens[$i + 1];
                if (preg_match('/\b'.preg_quote($bigram, '/').'\b/', $normName)) {
                    $nameScore += 220.0;
                }
                if ($normHotelPart !== '' && preg_match('/\b'.preg_quote($bigram, '/').'\b/', $normHotelPart)) {
                    $nameScore += 240.0;
                }
            }

            $matchedCoreWords = 0;
            $matchedAllWords = 0;

            foreach ($tokens as $t) {
                $isWordInName = (bool) preg_match('/\b'.preg_quote($t, '/').'\b/', $normName);
                $isSubInName = strlen($t) >= 4 && str_contains($normName, $t);

                if ($isWordInName) {
                    $nameScore += 120.0;
                    if ($normHotelPart !== '' && preg_match('/\b'.preg_quote($t, '/').'\b/', $normHotelPart)) {
                        $nameScore += 160.0;
                    }
                    $matchedAllWords++;
                    if (in_array($t, $coreTokens, true)) {
                        $matchedCoreWords++;
                    }
                } elseif ($isSubInName) {
                    $nameScore += 45.0;
                    $matchedAllWords++;
                    if (in_array($t, $coreTokens, true)) {
                        $matchedCoreWords++;
                    }
                }
            }

            // Bắt buộc phải khớp ít nhất 1 từ khóa tên cốt lõi trong TÊN phòng
            if ($matchedCoreWords === 0) {
                continue;
            }

            // Nếu người dùng nhập >= 2 từ tên cốt lõi, yêu cầu tối thiểu > 50% (VD: 2 từ phải khớp cả 2, 3 từ phải khớp >= 2)
            $requiredCoverage = count($coreTokens) === 2 ? 1.0 : 0.65;
            if (count($coreTokens) >= 2 && ($matchedCoreWords / count($coreTokens)) < $requiredCoverage) {
                continue;
            }

            if ($matchedCoreWords === count($coreTokens)) {
                $nameScore += 450.0;
                $isFullMatch = true;
            }

            // Cộng điểm bổ sung nếu khớp luôn tiêu chí địa điểm/phân khúc/giá/sức chứa
            $totalScore = $nameScore;
            if ($preferredRoomId !== null && (int) $room['id'] === $preferredRoomId) {
                $totalScore += 220.0;
            }
            if (! empty($parsed['location_terms'])) {
                $locText = $normLoc.' '.$normName;
                foreach ($parsed['location_terms'] as $term) {
                    if (str_contains($locText, $term)) {
                        $totalScore += 180.0;
                        break;
                    }
                }
            }
            if (! empty($parsed['category']) && ($room['category'] ?? '') === $parsed['category']) {
                $totalScore += 60.0;
            }
            if ($parsed['min_capacity'] !== null && (int) $room['capacity'] >= (int) $parsed['min_capacity']) {
                $totalScore += 40.0;
            }
            if ($parsed['max_price'] !== null && (int) $room['price_per_day'] <= (int) $parsed['max_price']) {
                $totalScore += 40.0;
            }

            $results[] = [
                'score' => $totalScore,
                'name_score' => $nameScore,
                'exact_phrase' => $exactHit,
                'is_full_match' => $isFullMatch,
                'room' => $room,
            ];
        }

        // Nếu có phòng khớp đầy đủ 100% tên thương hiệu + hạng phòng, loại bỏ các phòng chỉ khớp một phần tên đuôi (tránh lẫn giữa 700 phòng)
        if (empty($parsed['wants_plural_list'])) {
            $fullMatches = array_values(array_filter($results, fn (array $item): bool => ! empty($item['is_full_match'])));
            if (! empty($fullMatches)) {
                $results = $fullMatches;
            }
        }

        usort($results, function (array $a, array $b): int {
            $cmp = $b['score'] <=> $a['score'];
            if ($cmp !== 0) {
                return $cmp;
            }

            $fullCmp = (int) ($b['is_full_match'] ?? false) <=> (int) ($a['is_full_match'] ?? false);
            if ($fullCmp !== 0) {
                return $fullCmp;
            }

            return ($b['room']['rating'] ?? 0) <=> ($a['room']['rating'] ?? 0);
        });

        return $results;
    }

    /**
     * Tính điểm độ trùng khớp ngữ nghĩa (Relevance Scoring) giữa tên phòng và từ khóa người dùng.
     *
     * @param  array<int, string>  $keyTokens
     */
    public function calculateRelevanceScore(string $roomName, string $location, array $keyTokens): float
    {
        $normName = $this->normalizeText($roomName);
        $normLoc = $this->normalizeText($location);

        $score = 0.0;

        $exactPhrase = implode(' ', $keyTokens);
        if (! empty($exactPhrase) && preg_match('/\b'.preg_quote($exactPhrase, '/').'\b/', $normName)) {
            $score += 600.0;
        }

        for ($i = 0; $i < count($keyTokens) - 1; $i++) {
            $bigram = $keyTokens[$i].' '.$keyTokens[$i + 1];
            if (preg_match('/\b'.preg_quote($bigram, '/').'\b/', $normName)) {
                $score += 180.0;
            }
        }

        $matchedTokenCount = 0;
        foreach ($keyTokens as $t) {
            if (preg_match('/\b'.preg_quote($t, '/').'\b/', $normName)) {
                $score += 100.0;
                $matchedTokenCount++;
            } elseif (strlen($t) >= 4 && str_contains($normName, $t)) {
                $score += 45.0;
                $matchedTokenCount++;
            } elseif (preg_match('/\b'.preg_quote($t, '/').'\b/', $normLoc)) {
                $score += 20.0;
            }
        }

        if (! empty($keyTokens) && $matchedTokenCount === count($keyTokens)) {
            $score += 400.0;
        }

        return $score;
    }

    /**
     * Sắp xếp và giới hạn danh sách phòng đã lọc.
     *
     * @param  array<int, array<string, mixed>>  $rooms
     * @param  array<string, mixed>  $parsed
     * @return array<int, array<string, mixed>>
     */
    protected function sortAndLimitRooms(array $rooms, array $parsed, int $limit): array
    {
        $sorted = $rooms;
        usort($sorted, function (array $a, array $b) use ($parsed): int {
            if ($parsed['sort_price'] === 'asc') {
                $pCmp = $a['price_per_day'] <=> $b['price_per_day'];
                if ($pCmp !== 0) {
                    return $pCmp;
                }
            } elseif ($parsed['sort_price'] === 'desc') {
                $pCmp = $b['price_per_day'] <=> $a['price_per_day'];
                if ($pCmp !== 0) {
                    return $pCmp;
                }
            }

            if ($parsed['min_capacity'] !== null) {
                $cCmp = $a['capacity'] <=> $b['capacity'];
                if ($cCmp !== 0) {
                    return $cCmp;
                }
            }

            $rCmp = $b['rating'] <=> $a['rating'];
            if ($rCmp !== 0) {
                return $rCmp;
            }

            return $a['id'] <=> $b['id'];
        });

        return array_slice($sorted, 0, $limit);
    }

    /**
     * Chọn top phòng đánh giá cao (dùng cho ngữ cảnh chung hoặc gợi ý thay thế).
     *
     * @param  array<int, array<string, mixed>>  $allRooms
     * @param  array<int, int>  $excludeIds
     * @return array<int, array<string, mixed>>
     */
    protected function pickTopRooms(array $allRooms, int $limit, array $excludeIds = []): array
    {
        $pool = ! empty($excludeIds)
            ? array_values(array_filter($allRooms, fn (array $r): bool => ! in_array((int) $r['id'], $excludeIds, true)))
            : $allRooms;

        if (empty($pool)) {
            $pool = $allRooms;
        }

        usort($pool, fn (array $a, array $b): int => ($b['rating'] <=> $a['rating']) ?: ($a['id'] <=> $b['id']));

        return array_map([$this, 'stripInternalFields'], array_slice($pool, 0, $limit));
    }

    /**
     * Loại bỏ các trường index nội bộ trước khi trả dữ liệu ra Controller / Prompt.
     *
     * @param  array<string, mixed>  $room
     * @return array<string, mixed>
     */
    protected function stripInternalFields(array $room): array
    {
        unset(
            $room['_norm_name'],
            $room['_norm_location'],
            $room['_norm_category'],
            $room['_norm_view'],
            $room['_norm_bed'],
            $room['_norm_amenities'],
            $room['_norm_description']
        );

        return $room;
    }

    /**
     * Tìm kiếm dịch vụ khách sạn khớp với câu hỏi của người dùng.
     *
     * @return array<int, array<string, mixed>>
     */
    public function searchRelevantServices(string $query): array
    {
        $allServices = $this->getAllServices();
        if (empty($allServices)) {
            return [];
        }

        $normalizedQ = $this->normalizeText($query);

        $serviceKeywords = [
            'dich vu', 'an uong', 'buffet', 'an sang', 'xe', 'dua don', 'san bay',
            'giat', 'giat la', 'giat ui', 'spa', 'massage', 'ho boi', 'gym', 'phong tap',
            'tien ich', 'menu', 'bang gia dich vu', 'phu phi',
        ];

        $hasServiceIntent = false;
        foreach ($serviceKeywords as $kw) {
            if (str_contains($normalizedQ, $this->normalizeText($kw))) {
                $hasServiceIntent = true;
                break;
            }
        }

        if (! $hasServiceIntent) {
            return [];
        }

        $matched = [];
        foreach ($allServices as $s) {
            $normName = $this->normalizeText($s['name']);
            if (str_contains($normalizedQ, $normName) || str_contains($normName, $normalizedQ)) {
                $matched[] = $s;
            } elseif (str_contains($normalizedQ, 'an') && (str_contains($normName, 'buffet') || str_contains($normName, 'an'))) {
                $matched[] = $s;
            } elseif ((str_contains($normalizedQ, 'xe') || str_contains($normalizedQ, 'san bay')) && str_contains($normName, 'xe')) {
                $matched[] = $s;
            } elseif (str_contains($normalizedQ, 'giat') && str_contains($normName, 'giat')) {
                $matched[] = $s;
            } elseif (str_contains($normalizedQ, 'spa') && str_contains($normName, 'spa')) {
                $matched[] = $s;
            }
        }

        return $matched ?: $allServices;
    }

    /**
     * Fallback đọc toàn bộ danh sách khách sạn từ crawled_hotels.json nếu CSDL chưa khả dụng.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function loadRoomsFromJsonFallback(): array
    {
        $jsonPath = dirname(__DIR__, 2).DIRECTORY_SEPARATOR.'crawled_hotels.json';
        if (! file_exists($jsonPath) && function_exists('app') && app()->bound('path.base')) {
            $jsonPath = base_path('crawled_hotels.json');
        }
        if (! file_exists($jsonPath)) {
            return [];
        }

        $hotels = json_decode((string) file_get_contents($jsonPath), true) ?: [];
        $rooms = [];

        foreach ($hotels as $idx => $h) {
            $id = $idx + 1;
            $name = (string) ($h['name'] ?? "Phòng #{$id}");
            $rawCat = (string) ($h['category'] ?? 'Tiêu chuẩn');
            $category = match ($rawCat) {
                'Trung bình' => 'Cao cấp',
                'Bình dân' => 'Tiêu chuẩn',
                'Siêu cao cấp' => 'Hạng sang',
                default => $rawCat ?: 'Tiêu chuẩn',
            };
            $location = (string) ($h['location'] ?? 'Việt Nam');
            $price = (int) ($h['price_per_day'] ?? 1000000);
            $priceWeek = (int) ($h['price_per_week'] ?? ($price * 6));
            $priceMonth = (int) ($h['price_per_month'] ?? ($price * 22));
            $bedType = (string) ($h['bed_type'] ?? '1 Giường King/Queen');
            $sizeSqm = (int) ($h['size_sqm'] ?? 35);
            $view = (string) ($h['view_type'] ?? 'Hướng nhìn đẹp');
            $description = (string) ($h['description'] ?? '');
            $amenitiesRaw = $h['amenities'] ?? [];
            $amenities = is_array($amenitiesRaw) ? $amenitiesRaw : (json_decode((string) $amenitiesRaw, true) ?: []);

            $rooms[] = [
                'id' => $id,
                'name' => $name,
                'category' => $category,
                'description' => $description,
                'location' => $location,
                'price_per_day' => $price,
                'price_per_week' => $priceWeek,
                'price_per_month' => $priceMonth,
                'price_formatted' => number_format($price, 0, ',', '.').'đ/đêm',
                'price_week_formatted' => number_format($priceWeek, 0, ',', '.').'đ/tuần',
                'price_month_formatted' => number_format($priceMonth, 0, ',', '.').'đ/tháng',
                'capacity' => (int) ($h['capacity'] ?? 2),
                'bed_type' => $bedType,
                'size' => $sizeSqm.' m²',
                'size_sqm' => $sizeSqm,
                'view' => $view,
                'amenities' => $amenities,
                'amenities_text' => implode(', ', $amenities),
                'rating' => (float) ($h['rating'] ?? 4.8),
                'image' => $this->normalizeImageUrl((string) ($h['image'] ?? ''), $id),
                'fallback_image' => $this->getFallbackImageById($id),
                'voucher' => $this->resolveVoucherForRoom($id, $name),
                'url' => '/rooms/'.$id,
                'room_numbers' => [],
                'available_rooms_count' => 3,
                'total_physical_rooms' => 3,
                '_norm_name' => $this->normalizeText($name),
                '_norm_location' => $this->normalizeText($location),
                '_norm_category' => $this->normalizeText($category),
                '_norm_view' => $this->normalizeText($view),
                '_norm_bed' => $this->normalizeText($bedType),
                '_norm_amenities' => $this->normalizeText(implode(', ', $amenities)),
                '_norm_description' => $this->normalizeText($description),
            ];
        }

        return $rooms;
    }

    /**
     * @return array<string, mixed>
     */
    protected function getFallbackOverview(): array
    {
        return [
            'total_rooms' => 700,
            'total_physical_rooms' => 0,
            'available_physical_rooms' => 0,
            'price_range' => [
                'min' => 450000,
                'max' => 15000000,
                'min_formatted' => '450.000đ/đêm',
                'max_formatted' => '15.000.000đ/đêm',
            ],
            'locations' => ['Hà Nội', 'Đà Nẵng', 'Nha Trang', 'Phú Quốc', 'TP. Hồ Chí Minh', 'Sa Pa', 'Đà Lạt', 'Vũng Tàu', 'Hội An', 'Hạ Long', 'Huế', 'Quy Nhơn'],
            'location_counts' => [],
            'categories' => ['Tiêu chuẩn', 'Cao cấp', 'Thương gia', 'Hạng sang'],
            'category_counts' => [],
            'services' => $this->getAllServices(),
            'updated_at' => now()->toDateTimeString(),
        ];
    }

    /**
     * Chuẩn hóa danh sách phòng thành dữ liệu thẻ hiển thị trực quan chuẩn giao diện trang chủ cho Chatbot UI.
     *
     * @param  array<int, array<string, mixed>>  $rooms
     * @return array<int, array<string, mixed>>
     */
    public function formatCardsForUi(array $rooms, int $limit = 5): array
    {
        $cards = [];
        foreach (array_slice($rooms, 0, $limit) as $r) {
            $id = (int) ($r['id'] ?? 0);
            if ($id <= 0) {
                continue;
            }

            $price = (int) ($r['price_per_day'] ?? 1000000);
            $origPrice = (int) round($price * 1.25);
            $totalPhysical = (int) ($r['total_physical_rooms'] ?? 0);
            $availCount = isset($r['available_rooms_count'])
                ? ($totalPhysical > 0 ? (int) $r['available_rooms_count'] : 2)
                : 2;
            $isSoldOut = $totalPhysical > 0 && $availCount === 0;
            $reviewCount = (int) ($r['review_count'] ?? 0);
            $rating = $reviewCount > 0 ? (float) ($r['rating'] ?? 0) : 0.0;
            $ratingVerdict = RoomType::resolveRatingVerdict($rating, $reviewCount);
            $name = (string) ($r['name'] ?? 'Phòng khách sạn');
            $voucher = $r['voucher'] ?? $this->resolveVoucherForRoom($id, $name);
            $image = $this->normalizeImageUrl((string) ($r['image'] ?? ''), $id);

            $roomNums = array_values(array_filter(array_map('strval', $r['room_numbers'] ?? [])));
            $roomNumsPreview = array_slice($roomNums, 0, 5);
            $roomNumbersText = ! empty($roomNumsPreview)
                ? implode(', ', $roomNumsPreview).(count($roomNums) > 5 ? ' (+'.(count($roomNums) - 5).')' : '')
                : '';

            $cards[] = [
                'id' => $id,
                'name' => $name,
                'category' => (string) ($r['category'] ?? 'Tiêu chuẩn'),
                'location' => (string) ($r['location'] ?? 'Việt Nam'),
                'price_formatted' => number_format($price, 0, ',', '.').'đ',
                'orig_price_formatted' => number_format($origPrice, 0, ',', '.').'đ',
                'capacity' => (int) ($r['capacity'] ?? 2),
                'bed_type' => (string) ($r['bed_type'] ?? '1 Giường Đôi Lớn'),
                'size' => (string) ($r['size'] ?? '35 m²'),
                'view' => (string) ($r['view'] ?? 'Hướng nhìn đẹp'),
                'rating_score' => number_format($rating, 1),
                'rating_verdict' => $ratingVerdict,
                'review_count' => number_format($reviewCount),
                'available_rooms_count' => $availCount,
                'is_sold_out' => $isSoldOut,
                'room_numbers' => $roomNums,
                'room_numbers_text' => $roomNumbersText,
                'image' => $image,
                'fallback_image' => $this->getFallbackImageById($id),
                'voucher' => $voucher,
                'url' => (string) ($r['url'] ?? ('/rooms/'.$id)),
            ];
        }

        return $cards;
    }

    /**
     * Chuẩn hóa đường dẫn ảnh để hiển thị được từ mọi trang (/chatbot, /rooms/1, /).
     */
    public function normalizeImageUrl(string $image, int $id): string
    {
        $trimmed = trim($image);
        if ($trimmed === '') {
            return $this->getFallbackImageById($id);
        }

        if (str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://') || str_starts_with($trimmed, '/')) {
            return $trimmed;
        }

        return '/'.ltrim($trimmed, '/');
    }

    /**
     * Lấy ảnh dự phòng chuẩn khách sạn theo ID phòng.
     */
    public function getFallbackImageById(int $id): string
    {
        $pool = [
            'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=800&q=80',
        ];

        return $pool[abs($id) % count($pool)];
    }

    /**
     * Xác định thông tin Voucher áp dụng đồng bộ với RoomType::getVoucherAttribute().
     *
     * @return array<string, mixed>
     */
    protected function resolveVoucherForRoom(int $id, string $name): array
    {
        $voucherMap = [
            0 => 'SUMMER20',
            1 => 'EARLYBIRD',
            2 => 'SUMMER20',
            3 => 'SWEETLOVE',
            4 => 'EARLYBIRD',
            5 => 'SWEETLOVE',
            6 => 'SWEETLOVE',
            7 => 'SUMMER20',
            8 => 'EARLYBIRD',
            9 => 'SWEETLOVE',
            10 => 'EARLYBIRD',
            11 => 'SUMMER20',
        ];

        $details = [
            'SUMMER20' => [
                'code' => 'SUMMER20',
                'badge' => 'Giảm 20% Hè Rực Rỡ',
                'tag' => 'MÃ: SUMMER20',
                'label' => 'TIẾT KIỆM 20%',
                'color' => '#60a5fa',
                'ribbon_bg' => 'linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%)',
            ],
            'SWEETLOVE' => [
                'code' => 'SWEETLOVE',
                'badge' => 'Gói Lãng Mạn Cặp Đôi',
                'tag' => 'MÃ: SWEETLOVE',
                'label' => 'GÓI LÃNG MẠN',
                'color' => '#f472b6',
                'ribbon_bg' => 'linear-gradient(135deg, #701a75 0%, #a21caf 100%)',
            ],
            'EARLYBIRD' => [
                'code' => 'EARLYBIRD',
                'badge' => 'Giảm 15% Early Bird',
                'tag' => 'MÃ: EARLYBIRD',
                'label' => 'ĐẶT SỚM GIẢM 15%',
                'color' => '#34d399',
                'ribbon_bg' => 'linear-gradient(135deg, #065f46 0%, #059669 100%)',
            ],
        ];

        if (str_contains($name, 'Mường Thanh') || str_contains($name, 'Vinpearl') || str_contains($name, 'Melia') || str_contains($name, 'Meliá') || str_contains($name, 'Imperial') || str_contains($name, 'Vũng Tàu')) {
            $code = 'SUMMER20';
        } elseif (str_contains($name, 'Marriott') || str_contains($name, 'Sheraton') || str_contains($name, 'Amanoi') || str_contains($name, 'Reverie') || str_contains($name, 'Colline') || str_contains($name, 'Pine Hill') || str_contains($name, 'Đà Lạt')) {
            $code = 'SWEETLOVE';
        } elseif (str_contains($name, 'InterContinental') || str_contains($name, 'Metropole') || str_contains($name, 'Sofitel') || str_contains($name, 'FLC') || str_contains($name, 'Silk Path') || str_contains($name, 'Jade Hill') || str_contains($name, 'Sa Pa')) {
            $code = 'EARLYBIRD';
        } else {
            $idx = ($id > 0 ? abs($id - 1) : 0) % 12;
            $code = $voucherMap[$idx] ?? 'SUMMER20';
        }

        return $details[$code];
    }

    /**
     * Loại bỏ dấu tiếng Việt và ký tự mở rộng châu Âu (Hôtel, Hanoï, Meliá...) về chữ Latin thường.
     */
    protected function stripAccentsToLower(string $str): string
    {
        $accents = [
            'a' => ['à', 'á', 'ả', 'ã', 'ạ', 'ă', 'ằ', 'ắ', 'ẳ', 'ẵ', 'ặ', 'â', 'ầ', 'ấ', 'ẩ', 'ẫ', 'ậ', 'ä', 'å'],
            'c' => ['ç'],
            'd' => ['đ'],
            'e' => ['è', 'é', 'ẻ', 'ẽ', 'ẹ', 'ê', 'ề', 'ế', 'ể', 'ễ', 'ệ', 'ë'],
            'i' => ['ì', 'í', 'ỉ', 'ĩ', 'ị', 'ï', 'î'],
            'n' => ['ñ'],
            'o' => ['ò', 'ó', 'ỏ', 'õ', 'ọ', 'ô', 'ồ', 'ố', 'ổ', 'ỗ', 'ộ', 'ơ', 'ờ', 'ớ', 'ở', 'ỡ', 'ợ', 'ö'],
            'u' => ['ù', 'ú', 'ủ', 'ũ', 'ụ', 'ư', 'ừ', 'ứ', 'ử', 'ữ', 'ự', 'ü', 'û'],
            'y' => ['ỳ', 'ý', 'ỷ', 'ỹ', 'ỵ', 'ÿ'],
        ];

        $str = mb_strtolower($str, 'UTF-8');
        foreach ($accents as $char => $variants) {
            $str = str_replace($variants, $char, $str);
        }

        return $str;
    }

    /**
     * Chuẩn hóa văn bản: bỏ dấu tiếng Việt, giữ lại dấu chấm/phẩy giữa các chữ số để phân tích giá thập phân.
     */
    protected function normalizeTextKeepingDecimals(string $str): string
    {
        $str = $this->stripAccentsToLower($str);

        return trim((string) preg_replace('/[^a-z0-9\.,\s]/', ' ', $str));
    }

    /**
     * Chuẩn hóa văn bản: bỏ dấu tiếng Việt, ký tự đặc biệt để so khớp chính xác.
     */
    public function normalizeText(string $str): string
    {
        $str = $this->stripAccentsToLower($str);

        return trim((string) preg_replace('/[^a-z0-9\s]/', ' ', $str));
    }
}
