<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Invoice;
use App\Models\Notification;
use App\Models\Reservation;
use App\Models\ReservationRoom;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use App\Services\ChatbotKnowledgeService;
use App\Services\GeminiService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Throwable;

class ChatbotController extends Controller
{
    /**
     * Hiển thị trang chat độc lập.
     */
    public function index()
    {
        return view('chatbot');
    }

    /**
     * Nhận câu hỏi, tổng hợp ngữ cảnh an toàn từ CSDL và tài khoản người dùng, gọi Gemini hoặc smart fallback.
     */
    public function send(Request $request, GeminiService $gemini, ChatbotKnowledgeService $knowledge): JsonResponse
    {
        $data = $request->validate([
            'message' => 'nullable|string|max:1000',
            'filters' => 'nullable|array',
            'filters.keyword' => 'nullable|string|max:150',
            'filters.location' => 'nullable|string|max:100',
            'filters.category' => 'nullable|string|max:50',
            'filters.price_range' => 'nullable|string|max:30',
            'filters.min_capacity' => 'nullable|integer|min:1|max:20',
            'filters.voucher' => 'nullable|string|max:30',
            'filters.feature' => 'nullable|string|max:50',
            'filters.sort' => 'nullable|string|in:rating,price_asc,price_desc',
            'filters.only_available' => 'nullable|boolean',
        ], [
            'message.max' => 'Câu hỏi tối đa 1000 ký tự.',
        ]);

        $explicitFilters = ! empty($data['filters']) && is_array($data['filters']) ? $data['filters'] : null;
        $rawMessage = trim((string) ($data['message'] ?? ''));
        if ($rawMessage === '' && empty($explicitFilters)) {
            return response()->json([
                'message' => 'Bạn chưa nhập câu hỏi hoặc chọn tiêu chí lọc.',
            ], 422);
        }
        $data['message'] = $rawMessage !== '' ? $rawMessage : 'Lọc phòng theo tiêu chí đã chọn';

        $history = session('chat_history', []);

        // 1. Tự động nhận diện tri thức thời gian thực từ TOÀN BỘ 700+ phòng & dịch vụ trong CSDL
        $overview = $knowledge->getSystemOverview();
        $relevantServices = $explicitFilters ? [] : $knowledge->searchRelevantServices($data['message']);

        // 2. Thu thập thông tin tài khoản và đơn đặt phòng hiện tại (an toàn tuyệt đối)
        $user = auth()->user();
        $userContext = [
            'is_logged_in' => false,
        ];

        if ($user) {
            $userContext['is_logged_in'] = true;
            $userContext['name'] = $user->name;
            $userContext['email'] = $user->email;
            $userContext['latest_booking'] = null;

            try {
                $query = Reservation::query();

                // Chỉ truy vấn cột user_id nếu cột này thực sự tồn tại trong CSDL MySQL
                if (Schema::hasColumn('reservations', 'user_id')) {
                    $query->where(function ($q) use ($user) {
                        $q->where('user_id', $user->id)
                            ->orWhereHas('guest', fn ($g) => $g->where('email', $user->email));
                    });
                } else {
                    $query->whereHas('guest', fn ($g) => $g->where('email', $user->email));
                }

                $latestRes = $query->with(['reservationRooms.room.roomType'])
                    ->latest('id')
                    ->first();

                if ($latestRes) {
                    $roomRel = $latestRes->reservationRooms->first();
                    $userContext['latest_booking'] = [
                        'id' => $latestRes->id,
                        'room_name' => $roomRel?->room?->roomType?->name ?? 'Phòng khách sạn',
                        'room_number' => $roomRel?->room?->room_number ?? 'Sẽ được xếp khi nhận phòng',
                        'check_in' => $latestRes->check_in_expected ? $latestRes->check_in_expected->timezone('Asia/Ho_Chi_Minh')->format('H:i - d/m/Y') : '14:00',
                        'check_out' => $latestRes->check_out_expected ? $latestRes->check_out_expected->timezone('Asia/Ho_Chi_Minh')->format('H:i - d/m/Y') : '12:00',
                        'status' => $latestRes->status,
                    ];
                }
            } catch (Throwable $e) {
                Log::warning('Chatbot context booking error: '.$e->getMessage());
            }
        }

        // 2.5 KIỂM TRA CẬP NHẬT GIỜ NHẬN/TRẢ PHÒNG HOẶC PHẢN HỒI ĐẶT CỌC (CÓ) / THANH TOÁN 1 LẦN (KHÔNG)
        $pendingBooking = session('pending_booking');
        $lowerMsg = mb_strtolower($data['message']);

        if ($pendingBooking && ! $explicitFilters && preg_match('/(?:cập nhật giờ|đổi giờ|giờ nhận phòng|giờ trả phòng)/iu', $data['message'])) {
            $parsedTimes = $this->extractCustomTimes($data['message']);
            if ($parsedTimes['has_custom_times']) {
                $curIn = Carbon::parse($pendingBooking['check_in'])->timezone('Asia/Ho_Chi_Minh');
                $curOut = Carbon::parse($pendingBooking['check_out'])->timezone('Asia/Ho_Chi_Minh');

                if ($parsedTimes['in_hour'] !== null) {
                    $curIn->setTime($parsedTimes['in_hour'], $parsedTimes['in_minute'], 0);
                }
                if ($parsedTimes['out_hour'] !== null) {
                    $curOut->setTime($parsedTimes['out_hour'], $parsedTimes['out_minute'], 0);
                }
                if ($curOut->lte($curIn)) {
                    $curOut->addDay();
                }

                $pendingBooking['check_in'] = $curIn->toIso8601String();
                $pendingBooking['check_out'] = $curOut->toIso8601String();
                session(['pending_booking' => $pendingBooking]);

                $inTimeStr = $curIn->format('H:i');
                $outTimeStr = $curOut->format('H:i');
                $inFull = $curIn->format('H:i - d/m/Y');
                $outFull = $curOut->format('H:i - d/m/Y');
                $nights = (int) ($pendingBooking['nights'] ?? 1);
                $totalPriceFmt = number_format((float) ($pendingBooking['total_price'] ?? 0), 0, ',', '.').'đ';
                $depositPriceFmt = number_format((float) ($pendingBooking['deposit_price'] ?? 0), 0, ',', '.').'đ';
                $remainPriceFmt = number_format((float) (($pendingBooking['total_price'] ?? 0) - ($pendingBooking['deposit_price'] ?? 0)), 0, ',', '.').'đ';

                $cards = ! empty($pendingBooking['room']) ? $knowledge->formatCardsForUi([$pendingBooking['room']], 1) : [];
                $reply = "✅ Em đã cập nhật giờ nhận & trả phòng cho đơn dự kiến của quý khách:\n\n"
                    ."⏰ Thời gian lưu trú mới: Nhận phòng {$inFull} → Trả phòng {$outFull} ({$nights} đêm)\n"
                    ."• Tổng chi phí (100%): {$totalPriceFmt} | Đặt cọc trước (50%): {$depositPriceFmt} (Còn lại {$remainPriceFmt} thanh toán khi nhận phòng)\n\n"
                    ."[TIME_PICKER: {$inTimeStr} | {$outTimeStr}]\n\n"
                    ."Quý khách chọn hình thức thanh toán bên dưới để em chốt đơn ngay nhé:\n\n"
                    ."[BUTTON: Có (Đặt cọc 50%: {$depositPriceFmt}) | Tôi chọn Có: đặt cọc trước {$depositPriceFmt}]\n"
                    ."[BUTTON: Không (Thanh toán 1 lần {$totalPriceFmt}) | Tôi chọn Không: thanh toán 1 lần {$totalPriceFmt}]";

                return $this->respondWithHistory($data['message'], $reply, $cards);
            }
        }

        $isDepositChoice = ! $explicitFilters && (preg_match('/(?:^|\b|\s)(?:có|chọn có|đặt cọc|tiền cọc|cọc trước|trả trước|cọc\s*50%)(?:\b|\s|$)/iu', $data['message']) || str_contains($lowerMsg, 'đặt cọc trước') || str_contains($lowerMsg, 'tôi chọn có'));
        $isFullPayChoice = ! $explicitFilters && (preg_match('/(?:^|\b|\s)(?:không|chọn không|thanh toán 1 lần|trả 1 lần|thanh toán hết|trả hết|toàn bộ|100%)(?:\b|\s|$)/iu', $data['message']) || str_contains($lowerMsg, 'thanh toán 1 lần') || str_contains($lowerMsg, 'tôi chọn không'));

        if ($pendingBooking && ($isDepositChoice || $isFullPayChoice)) {
            $isDeposit = $isDepositChoice;
            if (! $user) {
                $choiceLabel = $isDeposit ? 'Đặt cọc 50%' : 'Thanh toán 1 lần 100%';
                $reply = "Dạ, em đã ghi nhận lựa chọn hình thức [{$choiceLabel}] cho phòng ".($pendingBooking['room']['name'] ?? 'Khách sạn')." của quý khách!\n\n"
                    ."Theo quy định bắt buộc của hệ thống Khách Sạn 3 Miền, để em có thể kích hoạt tạo mã đơn chính thức gắn vào tài khoản của quý khách:\n"
                    ."1. Đăng ký tài khoản: Quý khách tạo tài khoản mới tại trang /register\n"
                    ."2. Đăng nhập: Sau đó sử dụng tài khoản vừa tạo để đăng nhập tại /login\n\n"
                    ."Sau khi đăng nhập xong, quý khách chỉ cần nhắn lại 'Xác nhận đặt phòng ".($pendingBooking['room']['name'] ?? '')."' là em sẽ tạo đơn giữ phòng ngay lập tức cho quý khách ạ!";

                return $this->respondWithHistory($data['message'], $reply);
            }

            try {
                $bookingReply = $this->executeBookingWithPaymentChoice($user, $pendingBooking, $isDeposit);
                session()->forget('pending_booking');

                return $this->respondWithHistory($data['message'], $bookingReply);
            } catch (Throwable $e) {
                Log::error('Chatbot executeBookingWithPaymentChoice error: '.$e->getMessage());
                $fallbackReply = "Dạ, em đã ghi nhận yêu cầu đặt phòng của quý khách. Hệ thống đang xử lý, quý khách có thể bấm trực tiếp vào liên kết sau để xem chi tiết và hoàn tất đơn trong 30 giây ạ:\n"
                    .'👉 Xem và đặt phòng: '.($pendingBooking['room']['url'] ?? '/rooms/'.($pendingBooking['room']['id'] ?? ''));

                return $this->respondWithHistory($data['message'], $fallbackReply);
            }
        }

        // 3. TÌM KIẾM CHÍNH XÁC TRÊN TOÀN BỘ DỮ LIỆU PHÒNG TRONG CSDL (700+ HẠNG PHÒNG & PHÒNG VẬT LÝ)
        $excludeIds = session('last_suggested_room_ids', []);
        $lastMatchedSession = session('last_matched_room');
        if (! empty($lastMatchedSession['id'])) {
            $excludeIds[] = (int) $lastMatchedSession['id'];
        }
        $excludeIds = array_values(array_unique(array_filter(array_map('intval', $excludeIds))));

        $currentPageRoom = $this->resolveRoomFromReferer($request);
        $preferredRoomId = ! empty($currentPageRoom['id']) ? (int) $currentPageRoom['id'] : null;

        $searchResult = $knowledge->analyzeAndSearchRooms($data['message'], 15, $excludeIds, $explicitFilters, $preferredRoomId);
        $searchMode = $searchResult['mode'] ?? 'general';
        $relevantRooms = $searchResult['rooms'] ?? [];
        $filterSummary = $searchResult['filter_summary'] ?? '';

        $isBooking = ! $explicitFilters && $gemini->hasBookingIntent($data['message']);
        $isContextual = ! $explicitFilters && $gemini->isContextualBookingIntent($data['message']);
        $hasContextualRef = ! $explicitFilters && $gemini->hasContextualRoomReference($data['message']);
        $isPriceInquiry = ! $explicitFilters && $gemini->hasPriceInquiry($data['message']);
        $isAmenitiesInquiry = ! $explicitFilters && $gemini->hasAmenitiesInquiry($data['message']);
        $isPolicyInquiry = ! $explicitFilters && $gemini->hasPolicyInquiry($data['message']);
        $stayInfo = $this->parseStayDates($data['message']);

        // Nếu không tìm thấy phòng đúng tên/bộ lọc khách hàng yêu cầu -> KHÔNG đánh tráo sang phòng khác hoặc phòng cũ
        if ($searchMode === 'not_found') {
            session()->forget('pending_booking');
            $alternatives = $searchResult['alternatives'] ?? [];
            $cards = ! empty($alternatives) ? $knowledge->formatCardsForUi($alternatives, 3) : [];

            $context = [
                'user' => $userContext,
                'overview' => $overview,
                'rooms' => [],
                'alternatives' => $alternatives,
                'services' => $relevantServices ?: ($overview['services'] ?? []),
                'current_page_room' => $currentPageRoom,
                'ui_renders_cards' => ! empty($cards),
                'search_info' => [
                    'mode' => 'not_found',
                    'total_matched' => 0,
                    'requested_name' => $searchResult['requested_name'] ?? null,
                    'relaxed_note' => $searchResult['relaxed_note'] ?? null,
                    'filter_summary' => $filterSummary,
                    'from_explicit_filter' => (bool) $explicitFilters,
                    'filters' => $searchResult['filters'] ?? [],
                ],
            ];

            if ($explicitFilters) {
                $reply = $gemini->fallbackSmartReply($data['message'], $context);
            } else {
                try {
                    $reply = $gemini->chat($history, $data['message'], $context);
                } catch (Throwable $e) {
                    Log::error('Chatbot service error (not_found)', ['error' => $e->getMessage()]);
                    $reply = $gemini->fallbackSmartReply($data['message'], $context);
                }
            }

            return $this->respondWithHistory($data['message'], $gemini->cleanBotResponse($reply), $cards);
        }

        // Nếu người dùng tìm kiếm/lọc danh sách theo địa điểm, phân khúc, mức giá, sức chứa, view, voucher hoặc "phòng khác"
        if ($searchMode === 'search_list') {
            session()->forget(['pending_booking', 'last_matched_room']);
            if (! empty($relevantRooms)) {
                session(['last_suggested_room_ids' => array_slice(array_column($relevantRooms, 'id'), 0, 10)]);
            }
            $cards = $knowledge->formatCardsForUi($relevantRooms, 8);

            $context = [
                'user' => $userContext,
                'overview' => $overview,
                'rooms' => $relevantRooms,
                'services' => $relevantServices ?: ($overview['services'] ?? []),
                'current_page_room' => $currentPageRoom,
                'ui_renders_cards' => ! empty($cards),
                'search_info' => [
                    'mode' => 'search_list',
                    'total_matched' => $searchResult['total_matched'] ?? count($relevantRooms),
                    'relaxed_note' => $searchResult['relaxed_note'] ?? null,
                    'filter_summary' => $filterSummary,
                    'from_explicit_filter' => (bool) $explicitFilters,
                    'is_price_inquiry' => $isPriceInquiry,
                    'filters' => $searchResult['filters'] ?? [],
                ],
            ];

            if ($explicitFilters) {
                $reply = $gemini->fallbackSmartReply($data['message'], $context);
            } else {
                try {
                    $reply = $gemini->chat($history, $data['message'], $context);
                } catch (Throwable $e) {
                    Log::error('Chatbot service error (search_list)', ['error' => $e->getMessage()]);
                    $reply = $gemini->fallbackSmartReply($data['message'], $context);
                }
            }

            return $this->respondWithHistory($data['message'], $gemini->cleanBotResponse($reply), $cards);
        }

        // Xác định phòng cụ thể (khớp đích danh hoặc ngữ cảnh "phòng đó / cái đầu tiên / đặt phòng này" hoặc hỏi nối tiếp giá/tiện ích/quy định)
        $exactMatchedRoom = ($searchMode === 'exact_room') ? ($searchResult['best_room'] ?? null) : null;
        $isSystemWideAsk = (bool) preg_match('/\b(hệ thống|tất cả|bên bạn|khách sạn bạn|rẻ nhất|đắt nhất|khoảng giá|từ bao nhiêu|chung)\b/iu', $lowerMsg);

        if (! $exactMatchedRoom && $searchMode === 'general' && ($hasContextualRef || $isContextual || $isBooking || (($isPriceInquiry || $isAmenitiesInquiry || $isPolicyInquiry) && ! $isSystemWideAsk && session()->has('last_matched_room')))) {
            $contextRoom = $this->resolveActiveContextRoom($request, $history, $data['message']);
            if ($contextRoom) {
                $exactMatchedRoom = $contextRoom;
                $relevantRooms = [$contextRoom];
                $searchMode = 'exact_room';
            }
        }

        // Nếu người dùng dùng đại từ ngữ cảnh nhưng chưa từng nhắc hoặc xem phòng nào trước đó
        if (($isContextual || $hasContextualRef) && ! $exactMatchedRoom && $searchMode === 'general') {
            $reply = $isContextual
                ? "Dạ, hiện tại em chưa rõ quý khách đang muốn đặt phòng tại khách sạn hoặc chi nhánh nào ạ.\n\n"
                    .'Quý khách vui lòng cho em biết tên khách sạn (ví dụ: Halina, La Casa, Peridot Grand...) hoặc địa điểm mong muốn (Sa Pa, Đà Nẵng, Nha Trang, Đà Lạt...), em sẽ tìm phòng và hỗ trợ đặt giữ phòng ngay cho quý khách nhé!'
                : "Dạ, hiện tại em chưa rõ quý khách đang hỏi về phòng hoặc khách sạn nào ạ.\n\n"
                    .'Quý khách vui lòng nhắn tên khách sạn (ví dụ: Halina, Silk Path Sa Pa, Mường Thanh...) để em kiểm tra chính xác thông tin và tiện nghi cho quý khách nhé!';

            return $this->respondWithHistory($data['message'], $reply);
        }

        // Nếu có phòng đích danh & khách có ý định đặt phòng (hoặc kèm ngày lưu trú cụ thể) -> Trả thẻ phòng + bảng tính đặt cọc & nút chọn
        if ($exactMatchedRoom) {
            session(['last_matched_room' => $exactMatchedRoom]);
            $exactCards = $knowledge->formatCardsForUi([$exactMatchedRoom], 1);

            if ($isBooking || $stayInfo['has_custom_dates']) {
                $nights = $stayInfo['nights'];
                $checkIn = $stayInfo['check_in'];
                $checkOut = $stayInfo['check_out'];
                $unitPrice = (float) $exactMatchedRoom['price_per_day'];
                $totalPrice = $unitPrice * $nights;
                $depositPrice = (float) round($totalPrice * 0.5);

                session([
                    'pending_booking' => [
                        'room' => $exactMatchedRoom,
                        'check_in' => $checkIn->toIso8601String(),
                        'check_out' => $checkOut->toIso8601String(),
                        'nights' => $nights,
                        'total_price' => $totalPrice,
                        'deposit_price' => $depositPrice,
                    ],
                ]);

                $checkInTimeStr = $checkIn->format('H:i');
                $checkOutTimeStr = $checkOut->format('H:i');
                $checkInFmt = $checkIn->format('H:i - d/m/Y');
                $checkOutFmt = $checkOut->format('H:i - d/m/Y');
                $unitPriceFmt = number_format($unitPrice, 0, ',', '.').'đ';
                $totalPriceFmt = number_format($totalPrice, 0, ',', '.').'đ';
                $depositPriceFmt = number_format($depositPrice, 0, ',', '.').'đ';
                $remainPriceFmt = number_format($totalPrice - $depositPrice, 0, ',', '.').'đ';

                $reply = "Dạ, em gửi quý khách thẻ thông tin phòng kèm kế hoạch lưu trú và chi phí dự kiến:\n\n"
                    ."📋 Chi tiết lưu trú & thanh toán:\n"
                    ."• Nhận phòng: {$checkInFmt} → Trả phòng: {$checkOutFmt} ({$nights} đêm)\n"
                    ."• Đơn giá: {$unitPriceFmt}/đêm | Tổng chi phí (100%): {$totalPriceFmt}\n"
                    ."• Đặt cọc trước (50%): {$depositPriceFmt} (Còn lại {$remainPriceFmt} thanh toán khi nhận phòng)\n\n"
                    ."[TIME_PICKER: {$checkInTimeStr} | {$checkOutTimeStr}]\n\n"
                    ."Quý khách muốn đặt cọc trước ({$depositPriceFmt}) hay thanh toán 1 lần ({$totalPriceFmt}) ạ?\n\n"
                    ."[BUTTON: Có (Đặt cọc 50%: {$depositPriceFmt}) | Tôi chọn Có: đặt cọc trước {$depositPriceFmt}]\n"
                    ."[BUTTON: Không (Thanh toán 1 lần {$totalPriceFmt}) | Tôi chọn Không: thanh toán 1 lần {$totalPriceFmt}]";

                return $this->respondWithHistory($data['message'], $reply, $exactCards);
            }
        } else {
            session()->forget('pending_booking');
        }

        // Nếu đang xem trang chi tiết phòng và hỏi về "phòng này" hoặc hỏi giá/tiện nghi/quy định trực tiếp trên trang phòng đó -> lấy đúng phòng đang mở
        $isSystemWidePriceAsk = (bool) preg_match('/\b(hệ thống|tất cả|bên bạn|khách sạn bạn|rẻ nhất|đắt nhất|khoảng giá|từ bao nhiêu)\b/iu', $lowerMsg);
        if ($searchMode === 'general' && empty($exactMatchedRoom) && $currentPageRoom && (str_contains($lowerMsg, 'phòng này') || (($isPriceInquiry || $isAmenitiesInquiry || $isPolicyInquiry) && ! $isSystemWidePriceAsk))) {
            $exactMatchedRoom = $currentPageRoom;
            $relevantRooms = [$currentPageRoom];
            session(['last_matched_room' => $currentPageRoom]);
        }

        $showCardsForCurrentTurn = $exactMatchedRoom !== null;
        $cards = $showCardsForCurrentTurn ? $knowledge->formatCardsForUi([$exactMatchedRoom], 1) : [];

        $context = [
            'user' => $userContext,
            'overview' => $overview,
            'rooms' => $relevantRooms,
            'services' => $relevantServices ?: ($overview['services'] ?? []),
            'last_matched_room' => $exactMatchedRoom ?: $this->refreshRoomFromDatabase($lastMatchedSession),
            'current_page_room' => $currentPageRoom,
            'ui_renders_cards' => ! empty($cards),
            'search_info' => [
                'mode' => $exactMatchedRoom ? 'exact_room' : $searchMode,
                'total_matched' => $exactMatchedRoom ? 1 : ($searchResult['total_matched'] ?? count($relevantRooms)),
                'relaxed_note' => $searchResult['relaxed_note'] ?? null,
                'is_price_inquiry' => $isPriceInquiry,
                'is_amenities_inquiry' => $isAmenitiesInquiry,
                'is_policy_inquiry' => $isPolicyInquiry,
                'filters' => $searchResult['filters'] ?? [],
            ],
        ];

        // 4. Gọi Gemini Service hoặc Smart Fallback an toàn (không bao giờ lộ mã lỗi SQL)
        try {
            $reply = $gemini->chat($history, $data['message'], $context);
        } catch (Throwable $e) {
            Log::error('Chatbot service error', ['error' => $e->getMessage()]);
            $reply = $gemini->fallbackSmartReply($data['message'], $context);
        }

        // Đảm bảo loại bỏ hoàn toàn các ký tự ** nếu còn sót
        $reply = $gemini->cleanBotResponse($reply);

        return $this->respondWithHistory($data['message'], $reply, $cards);
    }

    /**
     * Lấy thông tin phòng mới nhất từ CSDL dựa trên bản ghi đã lưu trong session.
     *
     * @param  array<string, mixed>|null  $roomData
     * @return array<string, mixed>|null
     */
    protected function refreshRoomFromDatabase(?array $roomData): ?array
    {
        if (empty($roomData['id'])) {
            return $roomData;
        }

        try {
            $rt = RoomType::with('rooms')->find((int) $roomData['id']);
            if ($rt) {
                return $this->formatRoomContextItem($rt);
            }
        } catch (Throwable $e) {
            Log::warning('Chatbot refreshRoomFromDatabase error: '.$e->getMessage());
        }

        return $roomData;
    }

    /**
     * Lấy phòng từ URL Referer nếu khách đang mở trang /rooms/{id}.
     *
     * @return array<string, mixed>|null
     */
    protected function resolveRoomFromReferer(Request $request): ?array
    {
        $referer = $request->headers->get('referer', '');
        if (preg_match('/\/rooms\/(\d+)/', $referer, $matches)) {
            try {
                $rt = RoomType::with('rooms')->find((int) $matches[1]);
                if ($rt) {
                    return $this->formatRoomContextItem($rt);
                }
            } catch (Throwable $e) {
                Log::warning('Chatbot resolveRoomFromReferer error: '.$e->getMessage());
            }
        }

        return null;
    }

    /**
     * Tìm phòng ngữ cảnh gần nhất (Thứ tự danh sách vừa gợi ý -> Session -> Lịch sử chat -> Referer) và làm mới từ CSDL.
     *
     * @param  array<int, array<string, mixed>>  $history
     * @return array<string, mixed>|null
     */
    protected function resolveActiveContextRoom(Request $request, array $history, ?string $message = null): ?array
    {
        $suggestedIds = session('last_suggested_room_ids', []);
        if (is_string($message) && $message !== '' && ! empty($suggestedIds)) {
            $normMsg = mb_strtolower($message);
            $targetIdx = null;
            if (preg_match('/(?:cái|phòng|hạng phòng)?\s*(?:đầu tiên|thứ nhất|thứ 1|số 1)\b/iu', $normMsg)) {
                $targetIdx = 0;
            } elseif (preg_match('/(?:cái|phòng|hạng phòng)?\s*(?:thứ|số)\s*(\d+)\b/iu', $normMsg, $m)) {
                $targetIdx = max(0, ((int) $m[1]) - 1);
            } elseif (preg_match('/(?:cái|phòng|hạng phòng)?\s*cuối cùng\b/iu', $normMsg)) {
                $targetIdx = count($suggestedIds) - 1;
            }

            if ($targetIdx !== null && isset($suggestedIds[$targetIdx])) {
                $rt = RoomType::with('rooms')->find((int) $suggestedIds[$targetIdx]);
                if ($rt) {
                    return $this->formatRoomContextItem($rt);
                }
            }
        }

        $contextRoom = $this->refreshRoomFromDatabase(session('last_matched_room'));
        if ($contextRoom) {
            return $contextRoom;
        }

        if (! empty($suggestedIds)) {
            $rt = RoomType::with('rooms')->find((int) $suggestedIds[0]);
            if ($rt) {
                return $this->formatRoomContextItem($rt);
            }
        }

        if (! empty($history)) {
            for ($i = count($history) - 1; $i >= 0; $i--) {
                $item = $history[$i];
                if (($item['role'] ?? '') === 'model') {
                    $botText = $item['text'] ?? '';
                    if (preg_match('/\/rooms\/(\d+)/', $botText, $matches)) {
                        $rt = RoomType::with('rooms')->find((int) $matches[1]);
                        if ($rt) {
                            return $this->formatRoomContextItem($rt);
                        }
                    }
                }
            }
        }

        return $this->resolveRoomFromReferer($request);
    }

    /**
     * Chuẩn hóa dữ liệu phòng từ Model RoomType sang mảng ngữ cảnh chatbot.
     *
     * @return array<string, mixed>
     */
    protected function formatRoomContextItem(RoomType $rt): array
    {
        $physicalRooms = $rt->relationLoaded('rooms') ? $rt->rooms : collect();

        return [
            'id' => (int) $rt->id,
            'name' => (string) $rt->name,
            'category' => (string) $rt->category,
            'description' => (string) ($rt->description ?? ''),
            'location' => (string) ($rt->location ?? 'Toàn quốc'),
            'price_per_day' => (int) $rt->price_per_day,
            'price_per_week' => (int) ($rt->price_per_week ?: ($rt->price_per_day * 6)),
            'price_per_month' => (int) ($rt->price_per_month ?: ($rt->price_per_day * 22)),
            'price_formatted' => number_format((float) $rt->price_per_day, 0, ',', '.').'đ/đêm',
            'capacity' => (int) ($rt->capacity ?: 2),
            'bed_type' => (string) $rt->display_bed_type,
            'size' => (string) $rt->display_size,
            'view' => (string) $rt->display_view,
            'amenities' => $rt->amenities_list,
            'amenities_text' => implode(', ', $rt->amenities_list),
            'rating' => $rt->reviews()->count() > 0 ? round((float) $rt->reviews()->avg('rating'), 1) : 0.0,
            'review_count' => $rt->reviews()->count(),
            'image' => (string) ($rt->image ?: ($rt->display_image ?? '')),
            'voucher' => $rt->voucher,
            'room_numbers' => $physicalRooms->pluck('room_number')->filter()->values()->toArray(),
            'available_rooms_count' => $physicalRooms->whereNotIn('status', ['OOO', 'Occupied'])->count(),
            'total_physical_rooms' => $physicalRooms->count(),
            'url' => '/rooms/'.$rt->id,
        ];
    }

    /**
     * Tự động tạo đơn đặt phòng thật vào cơ sở dữ liệu cho khách hàng đã đăng nhập.
     */
    protected function createAutoBooking(User $user, array $matchedRoom): string
    {
        $roomType = RoomType::with('rooms')->find($matchedRoom['id']);
        if (! $roomType) {
            return 'Dạ, hiện tại không tìm thấy thông tin hạng phòng trong hệ thống. Quý khách vui lòng thử lại sau nhé!';
        }

        $checkIn = Carbon::tomorrow()->setTime(14, 0);
        $checkOut = Carbon::tomorrow()->addDay()->setTime(12, 0);
        $roomPrice = (float) $roomType->price_per_day;

        // Tìm phòng cụ thể của loại phòng này
        $candidateRooms = $roomType->rooms->where('status', '!=', 'OOO');
        if ($candidateRooms->isEmpty()) {
            // Tự động khởi tạo phòng sạch khả dụng nếu hạng phòng chưa gắn phòng số cụ thể
            $availableRoom = Room::create([
                'room_type_id' => $roomType->id,
                'room_number' => (string) ($roomType->id * 100 + rand(1, 9)),
                'floor' => 1,
                'status' => 'Available',
            ]);
        } else {
            // Kiểm tra phòng trống trong khoảng thời gian [checkIn, checkOut]
            $busyRoomIds = ReservationRoom::whereIn('room_id', $candidateRooms->pluck('id'))
                ->whereHas('reservation', fn ($q) => $q->whereIn('status', ['Pending', 'Confirmed', 'Checked-in']))
                ->where(function ($q) use ($checkIn, $checkOut) {
                    $q->where('check_in_date', '<', $checkOut)
                        ->where('check_out_date', '>', $checkIn);
                })
                ->pluck('room_id')
                ->toArray();

            $freeRooms = $candidateRooms->whereNotIn('id', $busyRoomIds)->values();
            if ($freeRooms->isEmpty()) {
                return "Dạ, rất tiếc hạng phòng {$roomType->name} hiện đã kín tất cả các phòng trống cho ngày {$checkIn->format('d/m/Y')}.\n\n"
                    .'Quý khách vui lòng chọn ngày khác hoặc nhắn em tìm hạng phòng tương tự khác còn trống nhé!';
            }

            $availableRoom = $freeRooms->random();
        }

        return DB::transaction(function () use ($user, $roomType, $availableRoom, $checkIn, $checkOut, $roomPrice) {
            // Tạo hoặc tìm hồ sơ khách hàng
            $guest = Guest::firstOrCreate(
                ['email' => $user->email],
                [
                    'name' => $user->name,
                    'phone' => '09'.rand(10000000, 99999999),
                    'notes' => 'Trợ lý ảo AI tự động đặt phòng theo yêu cầu của khách hàng',
                ]
            );
            if (! $guest->wasRecentlyCreated && $guest->name !== $user->name) {
                $guest->update(['name' => $user->name]);
            }

            // Tạo đơn đặt phòng (Reservation)
            $reservationData = [
                'guest_id' => $guest->id,
                'source' => 'Chatbot AI',
                'status' => 'Pending',
                'check_in_expected' => $checkIn,
                'check_out_expected' => $checkOut,
                'deposit' => 0,
            ];

            if (Schema::hasColumn('reservations', 'user_id')) {
                $reservationData['user_id'] = $user->id;
            }

            $reservation = Reservation::create($reservationData);

            // Gán phòng cụ thể (ReservationRoom)
            ReservationRoom::create([
                'reservation_id' => $reservation->id,
                'room_id' => $availableRoom->id,
                'check_in_date' => $checkIn,
                'check_out_date' => $checkOut,
                'price' => $roomPrice,
            ]);

            // Tạo hóa đơn (Invoice)
            Invoice::create([
                'reservation_id' => $reservation->id,
                'room_charge' => $roomPrice,
                'service_charge' => 0,
                'gross_total' => $roomPrice,
                'net_total' => $roomPrice,
                'status' => 'Unpaid',
            ]);

            $checkInFmt = $checkIn->format('d/m/Y');
            $checkOutFmt = $checkOut->format('d/m/Y');
            $priceFmt = number_format($roomPrice, 0, ',', '.').'đ';

            // Áp dụng lưu thông báo đặt phòng vào trong database
            try {
                if (Schema::hasTable('notifications')) {
                    Notification::create([
                        'user_id' => $user->id,
                        'reservation_id' => $reservation->id,
                        'type' => 'success',
                        'title' => 'ĐẶT PHÒNG THÀNH CÔNG!',
                        'message' => "🎉 Đặt phòng thành công qua Chatbot AI! Mã đơn: #{$reservation->id}. Khách sạn: {$roomType->name} (Phòng {$availableRoom->room_number}) từ {$checkInFmt} đến {$checkOutFmt}.",
                        'action_url' => '/my-bookings',
                        'is_read' => false,
                    ]);
                }
            } catch (Throwable $e) {
                //
            }

            return "🎉 DẠ TUYỆT VỜI! EM ĐÃ ĐẶT PHÒNG HỘ QUÝ KHÁCH THÀNH CÔNG!\n\n"
                ."Thông tin chi tiết đơn đặt phòng mới của quý khách:\n"
                ."• Mã đơn đặt phòng: #{$reservation->id}\n"
                ."• Khách sạn & Hạng phòng: {$roomType->name}\n"
                ."• Số phòng tạm xếp: Phòng {$availableRoom->room_number} (Tầng {$availableRoom->floor})\n"
                ."• Thời gian lưu trú: 1 đêm (Nhận phòng từ 14:00 ngày {$checkInFmt} - Trả phòng trước 12:00 ngày {$checkOutFmt})\n"
                ."• Tổng tiền tạm tính: {$priceFmt}\n"
                ."• Tên khách hàng: {$user->name} ({$user->email})\n"
                ."• Trạng thái đơn: Chờ xác nhận (Pending)\n\n"
                ."👉 Quý khách có thể kiểm tra và theo dõi đơn ngay tại mục: Đặt chỗ của tôi (/my-bookings)\n"
                ."👉 Hoặc xem lại chi tiết thông tin phòng tại: /rooms/{$roomType->id}\n\n"
                ."Hình thức thanh toán: Quý khách có thể thanh toán trực tiếp tại quầy lễ tân khi làm thủ tục nhận phòng hoặc chuyển khoản ngân hàng TPBank với nội dung 'DPKS {$reservation->id}'. Em chúc quý khách có một kỳ nghỉ thật tuyệt vời tại Khách Sạn 3 Miền!";
        });
    }

    /**
     * Trích xuất giờ nhận phòng và giờ trả phòng tùy chọn từ tin nhắn (VD: "nhận phòng 10:00 trả phòng 15:00" hoặc "9h - 16h").
     *
     * @return array{in_hour: int|null, in_minute: int, out_hour: int|null, out_minute: int, has_custom_times: bool}
     */
    protected function extractCustomTimes(string $message): array
    {
        $inHour = null;
        $inMin = 0;
        $outHour = null;
        $outMin = 0;

        if (preg_match('/(?:nhận\s*(?:phòng)?|check[\s\-]*in|đến\s*lúc|từ)\s*(\d{1,2})(?:[:h](\d{2}))?/iu', $message, $mIn)) {
            $h = (int) $mIn[1];
            $min = ! empty($mIn[2]) ? (int) $mIn[2] : 0;
            if ($h >= 0 && $h <= 23 && $min >= 0 && $min <= 59) {
                $inHour = $h;
                $inMin = $min;
            }
        }

        if (preg_match('/(?:trả\s*(?:phòng)?|check[\s\-]*out|về\s*lúc|đến)\s*(\d{1,2})(?:[:h](\d{2}))?/iu', $message, $mOut)) {
            $h = (int) $mOut[1];
            $min = ! empty($mOut[2]) ? (int) $mOut[2] : 0;
            if ($h >= 0 && $h <= 23 && $min >= 0 && $min <= 59) {
                $outHour = $h;
                $outMin = $min;
            }
        }

        return [
            'in_hour' => $inHour,
            'in_minute' => $inMin,
            'out_hour' => $outHour,
            'out_minute' => $outMin,
            'has_custom_times' => ($inHour !== null || $outHour !== null),
        ];
    }

    /**
     * Tự động trích xuất khoảng thời gian lưu trú (Ngày đến - Ngày đi, Giờ nhận - Giờ trả và số đêm) từ câu hỏi của khách.
     */
    protected function parseStayDates(string $message): array
    {
        $customTimes = $this->extractCustomTimes($message);
        $inH = $customTimes['in_hour'] ?? 14;
        $inM = $customTimes['in_hour'] !== null ? $customTimes['in_minute'] : 0;
        $outH = $customTimes['out_hour'] ?? 12;
        $outM = $customTimes['out_hour'] !== null ? $customTimes['out_minute'] : 0;

        // Khớp ngày theo định dạng: dd/mm - dd/mm hoặc dd/mm đến dd/mm hoặc dd-mm đến dd-mm
        $pattern = '/(?:từ\s*(?:ngày\s*)?)?(\d{1,2})[\/\-](\d{1,2})(?:[\/\-](\d{2,4}))?\s*(?:đến|-|->|tới|đến ngày)\s*(\d{1,2})[\/\-](\d{1,2})(?:[\/\-](\d{2,4}))?/iu';
        $currentYear = (int) date('Y');

        if (preg_match($pattern, $message, $m)) {
            $d1 = (int) $m[1];
            $m1 = (int) $m[2];
            $y1 = ! empty($m[3]) ? (int) $m[3] : $currentYear;
            if ($y1 < 100) {
                $y1 += 2000;
            }

            $d2 = (int) $m[4];
            $m2 = (int) $m[5];
            $y2 = ! empty($m[6]) ? (int) $m[6] : $y1;
            if ($y2 < 100) {
                $y2 += 2000;
            }

            try {
                $checkIn = Carbon::create($y1, $m1, $d1, $inH, $inM, 0, 'Asia/Ho_Chi_Minh');
                $checkOut = Carbon::create($y2, $m2, $d2, $outH, $outM, 0, 'Asia/Ho_Chi_Minh');

                if ($checkOut->lte($checkIn)) {
                    $checkOut = $checkIn->copy()->addDay()->setTime($outH, $outM, 0);
                }

                $nights = max(1, (int) $checkIn->copy()->startOfDay()->diffInDays($checkOut->copy()->startOfDay()));

                return [
                    'check_in' => $checkIn,
                    'check_out' => $checkOut,
                    'nights' => $nights,
                    'has_custom_dates' => true,
                ];
            } catch (Throwable $e) {
            }
        }

        // Khớp số đêm (VD: 3 đêm, 2 đêm)
        if (preg_match('/(\d+)\s*(?:đêm|ngày)/iu', $message, $m)) {
            $nights = max(1, min(30, (int) $m[1]));
            $checkIn = Carbon::now('Asia/Ho_Chi_Minh')->addDay()->setTime($inH, $inM, 0);
            $checkOut = $checkIn->copy()->addDays($nights)->setTime($outH, $outM, 0);

            return [
                'check_in' => $checkIn,
                'check_out' => $checkOut,
                'nights' => $nights,
                'has_custom_dates' => true,
            ];
        }

        $checkIn = Carbon::now('Asia/Ho_Chi_Minh')->addDay()->setTime($inH, $inM, 0);
        $checkOut = $checkIn->copy()->addDay()->setTime($outH, $outM, 0);

        return [
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'nights' => 1,
            'has_custom_dates' => $customTimes['has_custom_times'],
        ];
    }

    /**
     * Thực hiện tạo đơn đặt phòng thật vào CSDL sau khi khách chọn Đặt cọc 50% hoặc Thanh toán 1 lần 100%.
     */
    protected function executeBookingWithPaymentChoice(User $user, array $pending, bool $isDeposit): string
    {
        $roomData = $pending['room'];
        $roomType = RoomType::with('rooms')->find($roomData['id']);
        if (! $roomType) {
            return 'Dạ, hiện tại không tìm thấy thông tin hạng phòng trong hệ thống. Quý khách vui lòng thử lại sau nhé!';
        }

        $checkIn = Carbon::parse($pending['check_in']);
        $checkOut = Carbon::parse($pending['check_out']);
        $nights = (int) ($pending['nights'] ?? 1);
        $totalPrice = (float) ($pending['total_price'] ?? ($roomType->price_per_day * $nights));
        $deposit = $isDeposit ? (float) ($pending['deposit_price'] ?? round($totalPrice * 0.5)) : 0;

        // Tìm phòng cụ thể khả dụng
        $candidateRooms = $roomType->rooms->where('status', '!=', 'OOO');
        if ($candidateRooms->isEmpty()) {
            $availableRoom = Room::create([
                'room_type_id' => $roomType->id,
                'room_number' => (string) ($roomType->id * 100 + rand(1, 9)),
                'floor' => 1,
                'status' => 'Available',
            ]);
        } else {
            $busyRoomIds = ReservationRoom::whereIn('room_id', $candidateRooms->pluck('id'))
                ->whereHas('reservation', fn ($q) => $q->whereIn('status', ['Pending', 'Confirmed', 'Checked-in']))
                ->where(function ($q) use ($checkIn, $checkOut) {
                    $q->where('check_in_date', '<', $checkOut)
                        ->where('check_out_date', '>', $checkIn);
                })
                ->pluck('room_id')
                ->toArray();

            $availableRoom = $candidateRooms->whereNotIn('id', $busyRoomIds)->first() ?: $candidateRooms->first();
        }

        return DB::transaction(function () use ($user, $roomType, $availableRoom, $checkIn, $checkOut, $nights, $totalPrice, $deposit, $isDeposit) {
            $guest = Guest::firstOrCreate(
                ['email' => $user->email],
                [
                    'name' => $user->name,
                    'phone' => '09'.rand(10000000, 99999999),
                    'notes' => 'Trợ lý ảo AI tự động đặt phòng ('.($isDeposit ? 'Đặt cọc 50%' : 'Thanh toán 100%').')',
                ]
            );

            $reservationData = [
                'guest_id' => $guest->id,
                'source' => 'Chatbot AI',
                'status' => 'Pending',
                'check_in_expected' => $checkIn,
                'check_out_expected' => $checkOut,
                'deposit' => $deposit,
            ];

            if (Schema::hasColumn('reservations', 'user_id')) {
                $reservationData['user_id'] = $user->id;
            }

            $reservation = Reservation::create($reservationData);

            ReservationRoom::create([
                'reservation_id' => $reservation->id,
                'room_id' => $availableRoom->id,
                'check_in_date' => $checkIn,
                'check_out_date' => $checkOut,
                'price' => $totalPrice,
            ]);

            Invoice::create([
                'reservation_id' => $reservation->id,
                'room_charge' => $totalPrice,
                'service_charge' => 0,
                'gross_total' => $totalPrice,
                'net_total' => $totalPrice,
                'status' => 'Unpaid',
            ]);

            $checkInFmt = $checkIn->timezone('Asia/Ho_Chi_Minh')->format('H:i - d/m/Y');
            $checkOutFmt = $checkOut->timezone('Asia/Ho_Chi_Minh')->format('H:i - d/m/Y');
            $totalPriceFmt = number_format($totalPrice, 0, ',', '.').'đ';
            $depositFmt = number_format($deposit, 0, ',', '.').'đ';
            $remainFmt = number_format($totalPrice - $deposit, 0, ',', '.').'đ';

            try {
                if (Schema::hasTable('notifications')) {
                    Notification::create([
                        'user_id' => $user->id,
                        'reservation_id' => $reservation->id,
                        'type' => 'success',
                        'title' => 'ĐẶT PHÒNG THÀNH CÔNG ('.($isDeposit ? 'CỌC 50%' : 'TRẢ 100%').')!',
                        'message' => "🎉 Đặt phòng thành công qua Chatbot AI! Mã đơn: #{$reservation->id}. Khách sạn: {$roomType->name} (Nhận {$checkInFmt} - Trả {$checkOutFmt}).",
                        'action_url' => '/my-bookings',
                        'is_read' => false,
                    ]);
                }
            } catch (Throwable $e) {
            }

            if ($isDeposit) {
                return "🎉 DẠ TUYỆT VỜI! EM ĐÃ TẠO ĐƠN GIỮ PHÒNG VỚI HÌNH THỨC ĐẶT CỌC 50% THÀNH CÔNG!\n\n"
                    ."Thông tin chi tiết đơn đặt phòng của quý khách:\n"
                    ."• Mã đơn đặt phòng: #{$reservation->id}\n"
                    ."• Khách sạn & Hạng phòng: {$roomType->name}\n"
                    ."• Số phòng tạm xếp: Phòng {$availableRoom->room_number} (Tầng {$availableRoom->floor})\n"
                    ."• Giờ nhận & trả phòng: {$checkInFmt} → {$checkOutFmt} ({$nights} đêm)\n"
                    ."• Tổng chi phí phòng: {$totalPriceFmt}\n"
                    ."• Số tiền đặt cọc cần chuyển trước (50%): {$depositFmt}\n"
                    ."• Số tiền còn lại thanh toán khi nhận phòng (50%): {$remainFmt}\n"
                    ."• Khách hàng: {$user->name} ({$user->email})\n"
                    ."• Trạng thái: Chờ xác nhận cọc (Pending)\n\n"
                    ."👉 Hướng dẫn thanh toán cọc:\n"
                    ."Quý khách vui lòng chuyển khoản số tiền cọc {$depositFmt} tới tài khoản TPBank với nội dung: DPKS {$reservation->id}\n"
                    ."👉 Theo dõi đơn và quét mã QR VietQR trực tiếp tại: /my-bookings\n"
                    ."👉 Xem lại thông tin chi tiết phòng tại: /rooms/{$roomType->id}\n\n"
                    .'Em chúc quý khách có một kỳ nghỉ thật tuyệt vời tại Khách Sạn 3 Miền!';
            } else {
                return "🎉 DẠ TUYỆT VỜI! EM ĐÃ TẠO ĐƠN ĐẶT PHÒNG VỚI HÌNH THỨC THANH TOÁN 1 LẦN 100% THÀNH CÔNG!\n\n"
                    ."Thông tin chi tiết đơn đặt phòng của quý khách:\n"
                    ."• Mã đơn đặt phòng: #{$reservation->id}\n"
                    ."• Khách sạn & Hạng phòng: {$roomType->name}\n"
                    ."• Số phòng tạm xếp: Phòng {$availableRoom->room_number} (Tầng {$availableRoom->floor})\n"
                    ."• Giờ nhận & trả phòng: {$checkInFmt} → {$checkOutFmt} ({$nights} đêm)\n"
                    ."• Tổng tiền thanh toán 1 lần (100%): {$totalPriceFmt} (Đã bao gồm thuế & phí)\n"
                    ."• Đặc quyền: Khi đến nhận phòng, quý khách chỉ cần đọc tên nhận chìa khóa, không phải trả thêm bất kỳ khoản phí nào!\n"
                    ."• Khách hàng: {$user->name} ({$user->email})\n"
                    ."• Trạng thái: Chờ thanh toán (Pending)\n\n"
                    ."👉 Hướng dẫn thanh toán:\n"
                    ."Quý khách vui lòng chuyển khoản toàn bộ số tiền {$totalPriceFmt} tới tài khoản TPBank với nội dung: DPKS {$reservation->id}\n"
                    ."👉 Quý khách có thể quét mã VietQR và kiểm tra đơn tại: /my-bookings\n"
                    ."👉 Xem lại thông tin chi tiết phòng tại: /rooms/{$roomType->id}\n\n"
                    .'Em chúc quý khách có một kỳ nghỉ thật tuyệt vời tại Khách Sạn 3 Miền!';
            }
        });
    }

    /**
     * Lưu lịch sử hội thoại và trả về phản hồi JSON kèm danh sách thẻ phòng trực quan (nếu có).
     *
     * @param  array<int, array<string, mixed>>  $cards
     */
    protected function respondWithHistory(string $message, string $reply, array $cards = []): JsonResponse
    {
        $history = session('chat_history', []);
        $history[] = ['role' => 'user', 'text' => $message];
        $history[] = ['role' => 'model', 'text' => $reply];
        session(['chat_history' => array_slice($history, -10)]);

        return response()->json([
            'reply' => $reply,
            'cards' => $cards,
        ]);
    }

    /**
     * Xóa lịch sử, bắt đầu cuộc hội thoại mới.
     */
    public function reset()
    {
        session()->forget(['chat_history', 'last_matched_room', 'last_suggested_room_ids', 'pending_booking']);

        return response()->json(['ok' => true]);
    }
}
