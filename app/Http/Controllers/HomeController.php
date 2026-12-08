<?php

namespace App\Http\Controllers;

use App\Http\Controllers\ReviewController;
use App\Models\ReservationRoom;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Service;
use App\Services\PromoCodeService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the home page with hotel room types search and availability filter.
     */
    public function index(Request $request)
    {
        // Đảm bảo hình nền lai giữa xanh dương đậm và trắng được lưu trữ sẵn sàng trong public/images
        $bgTarget = public_path('images/home-navy-white-bg.jpg');
        $bgSource = 'C:\Users\admin\.gemini\antigravity-ide\brain\9132afb4-6d38-4eae-b5d3-868eba22f16a\navy_white_bg_1791941095967.jpg';
        if (!file_exists($bgTarget) && file_exists($bgSource)) {
            if (!is_dir(public_path('images'))) {
                @mkdir(public_path('images'), 0755, true);
            }
            @copy($bgSource, $bgTarget);
        }

        $query = RoomType::with('rooms');
        if (\Illuminate\Support\Facades\Schema::hasTable('reviews')) {
            $query->withCount('reviews')->withAvg('reviews', 'rating');
        }

        // 1. Lọc theo từ khóa
        if ($request->filled('keyword')) {
            $kw = trim($request->keyword);
            $query->where(function ($q) use ($kw) {
                $q->where('name', 'like', "%{$kw}%")
                  ->orWhere('description', 'like', "%{$kw}%")
                  ->orWhere('location', 'like', "%{$kw}%");
            });
        }

        // 2. Lọc theo địa điểm / điểm đến
        if ($request->filled('location')) {
            $loc = trim($request->location);
            $query->where(function ($q) use ($loc) {
                $q->where('location', 'like', "%{$loc}%")
                  ->orWhere('name', 'like', "%{$loc}%");
            });
        }

        // 3. Lọc theo phân khúc
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // 4. Lọc theo khoảng giá an toàn
        $priceMin = $request->filled('price_min') ? (float) preg_replace('/[^0-9]/', '', $request->price_min) : 0;
        $priceMax = $request->filled('price_max') ? (float) preg_replace('/[^0-9]/', '', $request->price_max) : 0;

        if ($priceMin > 0 && $priceMax > 0 && $priceMin > $priceMax) {
            $temp = $priceMin;
            $priceMin = $priceMax;
            $priceMax = $temp;
        }

        if ($priceMin > 0) {
            $query->where('price_per_day', '>=', $priceMin);
        }

        if ($priceMax > 0) {
            $query->where('price_per_day', '<=', $priceMax);
        }

        // 5. Lọc theo sức chứa
        if ($request->filled('capacity')) {
            $query->where('capacity', '>=', (int)$request->capacity);
        }

        $checkIn = null;
        if ($request->filled('check_in')) {
            $val = trim($request->check_in);
            $checkIn = preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $val, $m)
                ? Carbon::createFromDate($m[3], $m[2], $m[1])->startOfDay()
                : Carbon::parse($val)->startOfDay();
        }

        $checkOut = null;
        if ($request->filled('check_out')) {
            $val = trim($request->check_out);
            $checkOut = preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $val, $m)
                ? Carbon::createFromDate($m[3], $m[2], $m[1])->startOfDay()
                : Carbon::parse($val)->startOfDay();
        }

        // Nếu ngày trả nhỏ hơn hoặc bằng ngày nhận, tự động điều chỉnh ngày trả = ngày nhận + 1
        if ($checkIn && $checkOut && $checkOut->lte($checkIn)) {
            $checkOut = $checkIn->copy()->addDay();
        }

        // Định nghĩa chính xác 12 khách sạn tiêu biểu chia đều cho 3 Voucher (100% Khách Sạn & Phòng Ngủ Khách Sạn)
        $designatedRooms = [
            // --- 4 PHÒNG DÀNH CHO SUMMER20 (Biển & Nghỉ dưỡng hè tại khách sạn) ---
            [
                'name' => 'Khách sạn Mường Thanh - Phòng Tiêu Chuẩn',
                'category' => 'Bình dân',
                'description' => 'Phòng khách sạn tiêu chuẩn tiện nghi, ấm cúng dành cho 2 khách, view thoáng đãng và dịch vụ lễ tân 24/7.',
                'location' => 'Nha Trang, Việt Nam',
                'price_per_day' => 500000,
                'price_per_week' => 3000000,
                'price_per_month' => 10000000,
                'capacity' => 2,
                'image' => 'https://images.unsplash.com/photo-1591088398332-8a7791972843?auto=format&fit=crop&w=1200&q=80',
                'rating' => 4.2,
            ],
            [
                'name' => 'Khách sạn Vinpearl Luxury - Grand Executive Suite',
                'category' => 'Cao cấp',
                'description' => 'Phòng khách sạn Executive Suite cao cấp chuẩn 5 sao, nội thất tinh tế cùng không gian tiếp khách và làm việc sang trọng.',
                'location' => 'Đà Nẵng, Việt Nam',
                'price_per_day' => 4500000,
                'price_per_week' => 28000000,
                'price_per_month' => 90000000,
                'capacity' => 4,
                'image' => 'https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=1200&q=80',
                'rating' => 4.9,
            ],
            [
                'name' => 'Khách sạn Meliá - Deluxe Grand Room',
                'category' => 'Trung bình',
                'description' => 'Phòng khách sạn hiện đại phong cách châu Âu trang nhã, giường King êm ái cùng đầy đủ tiện nghi chuẩn quốc tế.',
                'location' => 'Đà Nẵng, Việt Nam',
                'price_per_day' => 2200000,
                'price_per_week' => 14000000,
                'price_per_month' => 45000000,
                'capacity' => 2,
                'image' => 'https://images.unsplash.com/photo-1582719508461-905c673771fd?auto=format&fit=crop&w=1200&q=80',
                'rating' => 4.5,
            ],
            [
                'name' => 'Khách sạn The Imperial Vũng Tàu - King Luxury Suite',
                'category' => 'Siêu cao cấp',
                'description' => 'Phòng khách sạn phong cách cổ điển hoàng gia Anh Quốc tại Vũng Tàu, giường ngủ King đệm gấm hoàng gia sang trọng.',
                'location' => 'Vũng Tàu, Việt Nam',
                'price_per_day' => 8500000,
                'price_per_week' => 52000000,
                'price_per_month' => 170000000,
                'capacity' => 6,
                'image' => 'https://images.unsplash.com/photo-1590490359683-658d3d23f972?auto=format&fit=crop&w=1200&q=80',
                'rating' => 4.9,
            ],

            // --- 4 PHÒNG DÀNH CHO SWEETLOVE (Trăng mật & Cặp đôi lãng mạn) ---
            [
                'name' => 'Khách sạn JW Marriott - Presidential Suite',
                'category' => 'Siêu cao cấp',
                'description' => 'Phòng Tổng Thống sang trọng bậc nhất tại khách sạn 5 sao quốc tế, quản gia riêng 24/7 và tiện nghi đẳng cấp thượng lưu.',
                'location' => 'Phú Quốc, Việt Nam',
                'price_per_day' => 12000000,
                'price_per_week' => 75000000,
                'price_per_month' => 250000000,
                'capacity' => 6,
                'image' => 'https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7?auto=format&fit=crop&w=1200&q=80',
                'rating' => 5.0,
            ],
            [
                'name' => 'Khách sạn Sheraton - Royal King Suite',
                'category' => 'Siêu cao cấp',
                'description' => 'Phòng khách sạn hạng Royal Suite không gian rộng rãi, trang thiết bị nội thất thông minh cùng phòng tắm cẩm thạch ngắm vịnh biển.',
                'location' => 'Ninh Thuận, Việt Nam',
                'price_per_day' => 25000000,
                'price_per_week' => 160000000,
                'price_per_month' => 500000000,
                'capacity' => 3,
                'image' => 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=1200&q=80',
                'rating' => 5.0,
            ],
            [
                'name' => 'Khách sạn The Reverie Saigon - Panorama Suite',
                'category' => 'Siêu cao cấp',
                'description' => 'Phòng khách sạn 6 sao với tầm nhìn 360 độ ngắm trọn sông Sài Gòn, nội thất Italia dát vàng sang trọng bậc nhất.',
                'location' => 'TP. Hồ Chí Minh, Việt Nam',
                'price_per_day' => 15000000,
                'price_per_week' => 95000000,
                'price_per_month' => 300000000,
                'capacity' => 4,
                'image' => 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=1200&q=80',
                'rating' => 4.9,
            ],
            [
                'name' => 'Khách sạn Colline Đà Lạt - Deluxe Premium Room',
                'category' => 'Cao cấp',
                'description' => 'Khách sạn 4 sao ngay trung tâm phố núi Đà Lạt, phòng ngủ ấm áp sàn gỗ cao cấp với hệ thống điều hòa 2 chiều và bồn tắm đứng.',
                'location' => 'Đà Lạt, Việt Nam',
                'price_per_day' => 1800000,
                'price_per_week' => 11000000,
                'price_per_month' => 38000000,
                'capacity' => 2,
                'image' => 'https://images.unsplash.com/photo-1616046229478-9901c5536a45?auto=format&fit=crop&w=1200&q=80',
                'rating' => 4.8,
            ],

            // --- 4 PHÒNG DÀNH CHO EARLYBIRD (Khám phá, Di sản & Thành phố) ---
            [
                'name' => 'Khách sạn InterContinental - Deluxe City View',
                'category' => 'Trung bình',
                'description' => 'Phòng khách sạn Deluxe tiện nghi cao cấp, cửa sổ kính toàn cảnh ngắm nhìn trung tâm thành phố năng động.',
                'location' => 'TP. Hồ Chí Minh, Việt Nam',
                'price_per_day' => 1500000,
                'price_per_week' => 9000000,
                'price_per_month' => 30000000,
                'capacity' => 2,
                'image' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=1200&q=80',
                'rating' => 4.6,
            ],
            [
                'name' => 'Khách sạn Sofitel Legend Metropole - Opera Wing',
                'category' => 'Cao cấp',
                'description' => 'Phòng khách sạn di sản Pháp hơn 120 năm tuổi giữa lòng thủ đô Hà Nội, kiến trúc Đông Dương quý phái và thanh lịch.',
                'location' => 'Hà Nội, Việt Nam',
                'price_per_day' => 5500000,
                'price_per_week' => 35000000,
                'price_per_month' => 110000000,
                'capacity' => 2,
                'image' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1200&q=80',
                'rating' => 4.8,
            ],
            [
                'name' => 'Khách sạn FLC Grand Hotel - Standard Studio',
                'category' => 'Bình dân',
                'description' => 'Phòng khách sạn Studio thông minh tối ưu không gian, view đồi xanh nhìn về vịnh kỳ quan, thích hợp công tác và du lịch.',
                'location' => 'Hạ Long, Việt Nam',
                'price_per_day' => 850000,
                'price_per_week' => 5500000,
                'price_per_month' => 18000000,
                'capacity' => 2,
                'image' => 'https://images.unsplash.com/photo-1512918728675-ed5a9ecdebfd?auto=format&fit=crop&w=1200&q=80',
                'rating' => 4.1,
            ],
            [
                'name' => 'Khách sạn Silk Path Grand Sa Pa - Classic King Room',
                'category' => 'Trung bình',
                'description' => 'Khách sạn 5 sao giữa lòng thị xã Sa Pa, phòng nghỉ ấm áp có hệ thống sưởi thông minh, ban công nhìn ra mây trắng.',
                'location' => 'Sa Pa, Việt Nam',
                'price_per_day' => 1200000,
                'price_per_week' => 7500000,
                'price_per_month' => 26000000,
                'capacity' => 2,
                'image' => 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1200&q=80',
                'rating' => 4.7,
            ],
        ];

        // 1. Chuyển đổi tên các phòng cũ trong database sang chuẩn Khách sạn mới
        $renamedMap = [
            'Vinpearl Resort - Ocean View Villa' => 'Khách sạn Vinpearl Luxury - Grand Executive Suite',
            'Melia Resort - Guest Room' => 'Khách sạn Meliá - Deluxe Grand Room',
            'Vũng Tàu Imperial Beach Penthouse' => 'Khách sạn The Imperial Vũng Tàu - King Luxury Suite',
            'Amanoi Resort - Ocean Pavilion' => 'Khách sạn Sheraton - Royal King Suite',
            'Đà Lạt Pine Hill Chalet - Biệt Thự Nghỉ Dưỡng' => 'Khách sạn Colline Đà Lạt - Deluxe Premium Room',
            'Sa Pa Jade Hill - Mountain Cloud Lodge' => 'Khách sạn Silk Path Grand Sa Pa - Classic King Room',
            'InterContinental - Deluxe City View' => 'Khách sạn InterContinental - Deluxe City View',
            'JW Marriott - Presidential Suite' => 'Khách sạn JW Marriott - Presidential Suite',
            'Sofitel Legend Metropole - Opera Wing' => 'Khách sạn Sofitel Legend Metropole - Opera Wing',
            'The Reverie Saigon - Panorama Suite' => 'Khách sạn The Reverie Saigon - Panorama Suite',
            'FLC Grand Hotel - Standard Studio' => 'Khách sạn FLC Grand Hotel - Standard Studio',
        ];
        foreach ($renamedMap as $oldName => $newName) {
            $oldRt = RoomType::where('name', $oldName)->first();
            if ($oldRt) {
                $newRt = RoomType::where('name', $newName)->first();
                if (!$newRt) {
                    $oldRt->update(['name' => $newName]);
                } else {
                    Room::where('room_type_id', $oldRt->id)->update(['room_type_id' => $newRt->id]);
                    $oldRt->delete();
                }
            }
        }

        // 2. Dọn dẹp dứt điểm các bản ghi bị trùng lặp tên phòng trong database
        $allExisting = RoomType::all();
        $seen = [];
        foreach ($allExisting as $row) {
            $n = trim($row->name);
            if (!isset($seen[$n])) {
                $seen[$n] = $row->id;
            } else {
                // Di chuyển room vật lý sang ID gốc rồi xóa bản ghi trùng lặp
                Room::where('room_type_id', $row->id)->update(['room_type_id' => $seen[$n]]);
                $row->delete();
            }
        }

        // 3. Khởi tạo dữ liệu mẫu nếu CSDL chưa có bất kỳ hạng phòng nào
        if (RoomType::count() === 0) {
            $jsonPath = base_path('crawled_hotels.json');
            if (\Illuminate\Support\Facades\File::exists($jsonPath)) {
                \Illuminate\Support\Facades\Artisan::call('rooms:import-crawled', ['--clean' => true]);
            } else {
                foreach ($designatedRooms as $roomData) {
                    $rt = RoomType::create($roomData);
                    for ($i = 1; $i <= 3; $i++) {
                        Room::firstOrCreate(
                            ['room_number' => (string)(($rt->id * 100) + $i)],
                            [
                                'room_type_id' => $rt->id,
                                'floor' => 'Tầng ' . max(1, min(9, $rt->id)),
                                'status' => 'Clean',
                            ]
                        );
                    }
                }
            }
        }

        // 4. Lấy danh sách phòng từ CSDL: giữ nguyên withCount/withAvg reviews cho cả trang chủ mặc định lẫn khi lọc
        if (!$request->hasAny(['keyword', 'location', 'category', 'price_min', 'price_max', 'capacity'])) {
            $allRoomTypes = (clone $query)
                ->with('mediaFiles')
                ->orderBy('id', 'desc')
                ->get()
                ->unique('name')
                ->values();
        } else {
            $allRoomTypes = $query->with('mediaFiles')->get()->unique('name')->values();
        }

        // Đảm bảo mỗi hạng phòng luôn có phòng vật lý trong CSDL để khách hàng có thể đặt phòng ngay
        foreach ($allRoomTypes as $rt) {
            if ($rt->rooms->isEmpty()) {
                for ($i = 1; $i <= 3; $i++) {
                    Room::firstOrCreate(
                        ['room_number' => (string)(($rt->id * 100) + $i)],
                        [
                            'room_type_id' => $rt->id,
                            'floor' => 'Tầng ' . max(1, min(9, $rt->id)),
                            'status' => 'Clean',
                        ]
                    );
                }
                $rt->load('rooms');
            }
        }

        // 5. Tìm các phòng đang bận trong khoảng ngày được chọn (nếu chưa chọn ngày thì mặc định kiểm tra hôm nay -> ngày mai)
        $queryCheckIn = $checkIn ?: Carbon::today();
        $queryCheckOut = $checkOut ?: Carbon::tomorrow();

        $busyRoomIds = ReservationRoom::whereHas('reservation', function ($q) {
            $q->whereIn('status', ['Pending', 'Confirmed', 'Checked-in']);
        })
        ->where(function ($q) use ($queryCheckIn, $queryCheckOut) {
            $q->where('check_in_date', '<', $queryCheckOut)
              ->where('check_out_date', '>', $queryCheckIn);
        })
        ->pluck('room_id')
        ->toArray();

        // 6. Gán số lượng phòng trống khả dụng cho từng loại phòng
        $filteredRoomTypes = $allRoomTypes->map(function ($rt) use ($busyRoomIds) {
            $totalRooms = $rt->rooms->where('status', '!=', 'OOO');
            $availableRooms = $totalRooms->whereNotIn('id', $busyRoomIds);

            $rt->available_rooms_count = $availableRooms->count();
            $rt->total_rooms_count = $totalRooms->count();
            $realCount = (int) ($rt->reviews_count ?? 0);
            $rt->real_reviews_count = $realCount;
            $rt->real_avg_rating = $realCount > 0 ? round((float) ($rt->reviews_avg_rating ?? 0), 1) : 0.0;

            return $rt;
        });

        // 7. Nhận diện voucher khuyến mãi từ URL nếu có
        $activeVoucher = $request->filled('voucher') ? strtoupper(trim($request->voucher)) : null;

        // Trả về toàn bộ danh sách phòng thực tế từ cơ sở dữ liệu
        $roomTypes = $filteredRoomTypes->unique('name')->values();

        // Danh sách các địa điểm có sẵn cho dropdown tìm kiếm
        $locations = RoomType::query()
            ->select('location')
            ->whereNotNull('location')
            ->distinct()
            ->pluck('location')
            ->map(function ($loc) {
                return trim(explode(',', $loc)[0]); // Lấy tên thành phố chính
            })
            ->unique()
            ->values();

        return view('welcome', compact('roomTypes', 'checkIn', 'checkOut', 'locations', 'activeVoucher'));
    }

    /**
     * Show detail page for a room type.
     */
    public function show(Request $request, $id)
    {
        $roomType = RoomType::with(['rooms', 'mediaFiles'])->findOrFail($id);
        $services = Service::all();

        $checkIn = Carbon::today();
        if ($request->filled('check_in')) {
            $val = trim($request->check_in);
            $checkIn = preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $val, $m)
                ? Carbon::createFromDate($m[3], $m[2], $m[1])->startOfDay()
                : Carbon::parse($val)->startOfDay();
        }

        $checkOut = Carbon::tomorrow();
        if ($request->filled('check_out')) {
            $val = trim($request->check_out);
            $checkOut = preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $val, $m)
                ? Carbon::createFromDate($m[3], $m[2], $m[1])->startOfDay()
                : Carbon::parse($val)->startOfDay();
        }
        if ($checkOut->lte($checkIn)) {
            $checkOut = $checkIn->copy()->addDay();
        }

        $candidateRooms = $roomType->rooms->where('status', '!=', 'OOO');
        $busyRoomIds = ReservationRoom::whereIn('room_id', $candidateRooms->pluck('id'))
            ->whereHas('reservation', function ($q) {
                $q->whereIn('status', ['Pending', 'Confirmed', 'Checked-in']);
            })
            ->where(function ($q) use ($checkIn, $checkOut) {
                $q->where('check_in_date', '<', $checkOut)
                  ->where('check_out_date', '>', $checkIn);
            })
            ->pluck('room_id')
            ->toArray();

        $availableRoomsCount = $candidateRooms->whereNotIn('id', $busyRoomIds)->count();

        // Chuẩn bị danh sách số phòng vật lý kèm trạng thái thực tế để khách hàng xem và chọn phòng
        $physicalRoomsList = $roomType->rooms
            ->sortBy('room_number', SORT_NATURAL)
            ->values()
            ->map(function ($room) use ($busyRoomIds) {
                $isBusy = in_array($room->id, $busyRoomIds, true) || $room->status === 'Occupied';
                $isOoo = $room->status === 'OOO';
                $isAvailable = !$isBusy && !$isOoo;

                return [
                    'id' => $room->id,
                    'room_number' => $room->room_number,
                    'floor' => $room->floor ?: 'Tầng 1',
                    'status' => $room->status,
                    'is_available' => $isAvailable,
                    'is_ooo' => $isOoo,
                    'is_busy' => $isBusy,
                    'status_label' => $isOoo ? 'Đang bảo trì' : ($isBusy ? 'Đã có khách đặt' : 'Còn trống'),
                ];
            });

        // Tải danh sách đánh giá thực tế từ bảng reviews trong cơ sở dữ liệu
        ReviewController::ensureTableAndSeed($roomType);
        $reviews = $roomType->reviews()->with('user')->get();
        $totalReviews = $reviews->count();
        $avgRating = $totalReviews > 0 ? round((float) $reviews->avg('rating'), 1) : 0.0;

        // Thống kê phân bố số sao (1 đến 5 sao)
        $ratingCounts = [
            5 => $reviews->where('rating', 5)->count(),
            4 => $reviews->where('rating', 4)->count(),
            3 => $reviews->where('rating', 3)->count(),
            2 => $reviews->where('rating', 2)->count(),
            1 => $reviews->where('rating', 1)->count(),
        ];

        $promoSuggestions = app(PromoCodeService::class)->getSuggestionsForRoom($roomType);

        return view('rooms.show', compact(
            'roomType',
            'services',
            'availableRoomsCount',
            'physicalRoomsList',
            'checkIn',
            'checkOut',
            'reviews',
            'totalReviews',
            'avgRating',
            'ratingCounts',
            'promoSuggestions'
        ));
    }
}
