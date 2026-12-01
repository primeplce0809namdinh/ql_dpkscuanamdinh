@php
    try {
        $chatbotOverview = app(\App\Services\ChatbotKnowledgeService::class)->getSystemOverview();
        $chatbotLocations = $chatbotOverview['locations'] ?? [];
    } catch (\Throwable $e) {
        $chatbotLocations = ['Hà Nội', 'Đà Nẵng', 'Nha Trang', 'Phú Quốc', 'TP. Hồ Chí Minh', 'Sa Pa', 'Đà Lạt', 'Vũng Tàu', 'Hội An', 'Hạ Long', 'Huế', 'Quy Nhơn'];
    }
@endphp
<!-- BONG BÓNG CHAT BOT TRỢ LÝ ẢO AI (FLOATING CHATBOT BUBBLE) -->
<div id="ai-chatbot-widget" style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; position: fixed; bottom: 24px; right: 24px; z-index: 999999;">
    <!-- Cửa sổ Chat Popup -->
    <div id="ai-chat-window" style="display: none; width: 410px; max-width: calc(100vw - 24px); height: 575px; max-height: calc(100vh - 105px); border-radius: 20px; flex-direction: column; overflow: hidden; position: absolute; bottom: 74px; right: 0; animation: aiChatSlideUp 0.25s cubic-bezier(0.16, 1, 0.3, 1);">
        <span id="ai-theme-ripple" aria-hidden="true"></span>
        <!-- Chat Header -->
        <div id="ai-chat-header" style="color: #ffffff; padding: 14px 16px; display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="position: relative; width: 52px; height: 52px; background: #ffffff; border-radius: 50%; display: flex; align-items: center; justify-content: center; padding: 2px; box-shadow: 0 3px 10px rgba(0,0,0,0.22); flex-shrink: 0; border: 2.5px solid rgba(255,255,255,0.9);">
                    <img src="{{ asset('images/logo-ks3m-cropped.png') }}" alt="Trợ lý AI" style="width: 100%; height: 100%; object-fit: contain; transform: scale(1.08);">
                    <span style="position: absolute; bottom: 0; right: 0; width: 12px; height: 12px; background: #22c55e; border: 2px solid #ffffff; border-radius: 50%; box-shadow: 0 0 6px rgba(34,197,94,0.6);"></span>
                </div>
                <div>
                    <div style="font-weight: 700; font-size: 15px; line-height: 1.2;">Trợ Lý Ảo Khách Sạn</div>
                    <div style="font-size: 12px; color: #bfdbfe; margin-top: 3px; display: flex; align-items: center; gap: 5px;">
                        <span style="display: inline-block; width: 7px; height: 7px; background: #4ade80; border-radius: 50%;"></span>
                        Hỗ trợ trực tuyến 24/7
                    </div>
                </div>
            </div>

            <div style="display: flex; align-items: center; gap: 6px;">
                <!-- Nút Mở Bộ Lọc Phòng -->
                <button type="button" id="ai-filter-toggle-btn" class="ai-hdr-btn" onclick="toggleAiFilterPanel()" title="Mở bộ lọc phòng chi tiết" style="background: rgba(255,255,255,0.18); border: 1px solid rgba(255,255,255,0.28); color: #ffffff; height: 29px; padding: 0 10px; border-radius: 9px; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; font-size: 11.5px; font-weight: 700;">
                    <svg class="ai-hdr-icon-filter" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="4" y1="6" x2="20" y2="6"></line>
                        <circle cx="9" cy="6" r="2" fill="currentColor"></circle>
                        <line x1="4" y1="12" x2="20" y2="12"></line>
                        <circle cx="15" cy="12" r="2" fill="currentColor"></circle>
                        <line x1="4" y1="18" x2="20" y2="18"></line>
                        <circle cx="10" cy="18" r="2" fill="currentColor"></circle>
                    </svg>
                    <span>Bộ lọc</span>
                </button>
                <!-- Nút Làm mới đoạn chat -->
                <button type="button" id="ai-chat-reset-btn" class="ai-hdr-btn" title="Bắt đầu cuộc trò chuyện mới" style="background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.18); color: #ffffff; width: 29px; height: 29px; border-radius: 9px; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                    <svg class="ai-hdr-icon-reset" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 12a9 9 0 1 0 3-6.7L3 8"></path>
                        <path d="M3 3v5h5"></path>
                    </svg>
                </button>
                <!-- Nút Đóng / Thu nhỏ -->
                <button type="button" id="ai-chat-close-btn" class="ai-hdr-btn" onclick="toggleAiChat()" title="Thu nhỏ" style="background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.18); color: #ffffff; width: 29px; height: 29px; border-radius: 9px; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                    <svg class="ai-hdr-icon-close" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Bảng Bộ Lọc Phòng Trực Quan -->
        <div id="ai-filter-panel" style="display: none; padding: 10px 12px; flex-shrink: 0;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 7px;">
                <span class="ai-filter-title" style="font-size: 11.5px; font-weight: 800;">🎛️ BỘ LỌC TÌM PHÒNG CHÍNH XÁC</span>
                <button type="button" class="ai-filter-collapse-btn" onclick="toggleAiFilterPanel(false)" style="background: none; border: none; font-size: 12px; font-weight: 700; cursor: pointer;">Thu gọn ▲</button>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 6px;">
                <input type="text" id="ai-f-keyword" class="ai-filter-input" placeholder="🔍 Tên KS / từ khóa (tùy chọn)" style="grid-column: 1 / -1; width: 100%; box-sizing: border-box; padding: 6px 9px; font-size: 11.5px; border-radius: 8px; outline: none;">
                <select id="ai-f-location" class="ai-filter-select">
                    <option value="">📍 Tất cả địa điểm</option>
                    @foreach($chatbotLocations as $loc)
                        <option value="{{ $loc }}">{{ $loc }}</option>
                    @endforeach
                </select>
                <select id="ai-f-category" class="ai-filter-select">
                    <option value="">🏷️ Tất cả phân khúc</option>
                    <option value="Tiêu chuẩn">Tiêu chuẩn</option>
                    <option value="Cao cấp">Cao cấp</option>
                    <option value="Thương gia">Thương gia</option>
                    <option value="Hạng sang">Hạng sang</option>
                </select>
                <select id="ai-f-price" class="ai-filter-select">
                    <option value="">💰 Tất cả mức giá</option>
                    <option value="under_1m">Dưới 1 triệu/đêm</option>
                    <option value="1m_2m">1 - 2 triệu/đêm</option>
                    <option value="2m_4m">2 - 4 triệu/đêm</option>
                    <option value="4m_8m">4 - 8 triệu/đêm</option>
                    <option value="over_8m">Trên 8 triệu/đêm</option>
                </select>
                <select id="ai-f-capacity" class="ai-filter-select">
                    <option value="">👥 Mọi số khách</option>
                    <option value="2">Từ 2 khách</option>
                    <option value="3">Từ 3 khách</option>
                    <option value="4">Từ 4 khách</option>
                    <option value="6">Từ 6 khách+</option>
                </select>
                <select id="ai-f-voucher" class="ai-filter-select">
                    <option value="">🎟️ Tất cả mã ưu đãi</option>
                    <option value="SUMMER20">SUMMER20 (-20%)</option>
                    <option value="SWEETLOVE">SWEETLOVE (Cặp đôi)</option>
                    <option value="EARLYBIRD">EARLYBIRD (-15%)</option>
                </select>
                <select id="ai-f-feature" class="ai-filter-select">
                    <option value="">✨ Tiện ích / View</option>
                    <option value="bien">View biển / Gần biển</option>
                    <option value="nui">View núi</option>
                    <option value="thanh_pho">View thành phố</option>
                    <option value="spa">Có Spa / Massage</option>
                    <option value="ho_boi">Có Hồ bơi</option>
                    <option value="bua_sang">Bữa sáng miễn phí</option>
                    <option value="ban_cong">Có ban công</option>
                </select>
                <select id="ai-f-sort" class="ai-filter-select">
                    <option value="rating">⭐ Đánh giá cao nhất</option>
                    <option value="price_asc">💵 Giá thấp → cao</option>
                    <option value="price_desc">💎 Giá cao → thấp</option>
                </select>
                <label class="ai-filter-check-label" style="display: flex; align-items: center; gap: 5px; font-size: 11px; font-weight: 600; cursor: pointer; padding: 0 4px;">
                    <input type="checkbox" id="ai-f-available" checked style="accent-color: #2563eb;">
                    <span>Chỉ phòng trống</span>
                </label>
            </div>
            <div style="display: flex; gap: 6px; margin-top: 8px;">
                <button type="button" onclick="applyAiFilters()" style="flex: 1; background: #2563eb; color: #ffffff; border: none; border-radius: 8px; padding: 7px 10px; font-size: 12px; font-weight: 700; cursor: pointer;">
                    🔍 Áp dụng bộ lọc
                </button>
                <button type="button" class="ai-filter-reset-btn" onclick="resetAiFilters()" style="border-radius: 8px; padding: 7px 10px; font-size: 11.5px; font-weight: 600; cursor: pointer;">
                    ↺ Đặt lại
                </button>
            </div>
        </div>

        <!-- Khung chứa tin nhắn -->
        <div id="ai-chat-messages" style="flex: 1; overflow-y: auto; padding: 14px 14px 10px; display: flex; flex-direction: column; gap: 10px;">
            <!-- Tin nhắn chào mở đầu chuẩn chỉnh -->
            <div class="ai-bubble-msg ai-bot-msg">
                <div class="ai-bot-header">
                    <div class="ai-bot-avatar">
                        <img src="{{ asset('images/logo-ks3m-cropped.png') }}" alt="AI" style="width: 100%; height: 100%; object-fit: contain;">
                    </div>
                    <span>Trợ lý AI Khách Sạn</span>
                </div>
                Dạ, em xin chào quý khách! Rất vui được đón tiếp quý khách đến với hệ thống Khách Sạn 3 Miền.<br><br>
                Em có thể hỗ trợ quý khách:<br>
                • Tìm phòng theo yêu cầu (Cao cấp, Trung bình, theo thành phố hoặc giá tiền)<br>
                • Hướng dẫn và đặt phòng trực tuyến nhanh chóng<br>
                • Kiểm tra giờ nhận phòng (từ 14:00) và trả phòng (trước 12:00)<br>
                • Tra cứu các ưu đãi đặc quyền (SUMMER20, SWEETLOVE, EARLYBIRD)<br>
                • Hướng dẫn đăng ký tài khoản bắt buộc để đăng nhập và tra cứu đơn.<br><br>
                Quý khách đang quan tâm đến nội dung nào cần em hỗ trợ ngay ạ?
            </div>

            <!-- Gợi ý câu hỏi nhanh -->
            <div id="ai-quick-suggestions" style="display: flex; flex-wrap: wrap; gap: 6px; margin: 4px 0;">
                <button type="button" onclick="toggleAiFilterPanel(true)" class="ai-quick-chip ai-quick-chip-primary">
                    🎛️ Mở bộ lọc phòng chi tiết
                </button>
                <button type="button" onclick="sendAiQuickPrompt('tôi muốn tìm Khách sạn Silk')" class="ai-quick-chip">
                    🏔️ Khách sạn Silk Path Sa Pa
                </button>
                <button type="button" onclick="sendAiQuickPrompt('tôi muốn đặt 1 phòng ở khách sạn Silk')" class="ai-quick-chip">
                    🛎️ Đặt phòng Silk hộ tôi
                </button>
                <button type="button" onclick="sendAiQuickPrompt('Gợi ý cho tôi các hạng phòng cao cấp và giá tiền')" class="ai-quick-chip">
                    ✨ Tìm phòng cao cấp
                </button>
                <button type="button" onclick="sendAiQuickPrompt('Giờ nhận phòng và giờ trả phòng là mấy giờ?')" class="ai-quick-chip">
                    🕒 Giờ nhận & trả phòng?
                </button>
                <button type="button" onclick="sendAiQuickPrompt('Khách hàng có những đặc quyền và mã giảm giá nào?')" class="ai-quick-chip">
                    🎁 Đặc quyền & Voucher?
                </button>
                <button type="button" onclick="sendAiQuickPrompt('Tại sao phải tạo tài khoản trước mới được đăng nhập?')" class="ai-quick-chip">
                    🔐 Đăng ký trước khi đăng nhập?
                </button>
            </div>
        </div>

        <!-- Footer / Ô nhập nội dung -->
        <form id="ai-chat-form" style="display: flex; align-items: center; gap: 8px; padding: 10px 12px;">
            <input type="text" id="ai-chat-input" placeholder="Hỏi trợ lý AI về tìm phòng, giờ giấc, đặt phòng..." maxlength="1000" autocomplete="off" style="flex: 1; padding: 10px 14px; font-size: 13px; border-radius: 20px; outline: none; transition: border-color 0.2s, background 0.25s, color 0.25s;">

            <button type="submit" id="ai-chat-send-btn" title="Gửi tin nhắn" style="width: 38px; height: 38px; background: #2563eb; color: #ffffff; border: none; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; flex-shrink: 0; transition: transform 0.15s, background 0.15s, box-shadow 0.15s; box-shadow: 0 2px 6px rgba(37,99,235,0.35);">
                <!-- Icon Lá Thư Gửi Tin Nhắn -->
                <svg style="width: 18px; height: 18px; fill: currentColor;" viewBox="0 0 24 24">
                    <path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                </svg>
            </button>
        </form>
    </div>

    <!-- Nút Bong Bóng Tròn Nổi (Floating Bubble Button) -->
    <div style="position: relative;">
        <span id="ai-bubble-ripple" aria-hidden="true"></span>
        <!-- Tooltip Gợi ý nhỏ khi chưa mở -->
        <div id="ai-chat-tooltip" style="position: absolute; right: 68px; top: 50%; transform: translateY(-50%); background: #1e293b; color: #ffffff; font-size: 12px; font-weight: 600; padding: 6px 12px; border-radius: 10px; white-space: nowrap; box-shadow: 0 4px 12px rgba(0,0,0,0.15); pointer-events: none; opacity: 1; transition: opacity 0.3s; display: flex; align-items: center; gap: 6px;">
            <span>💬 Chat với trợ lý ảo AI</span>
            <span style="position: absolute; right: -5px; top: 50%; transform: translateY(-50%); width: 0; height: 0; border-top: 5px solid transparent; border-bottom: 5px solid transparent; border-left: 5px solid #1e293b;"></span>
        </div>

        <button type="button" id="ai-chat-toggle-btn" onclick="toggleAiChat()" title="Hỏi trợ lý ảo AI" style="width: 66px; height: 66px; border-radius: 50%; background: #ffffff; border: 2.5px solid #2563eb; color: #1e3a8a; box-shadow: 0 10px 28px rgba(37, 99, 235, 0.4), 0 2px 8px rgba(0,0,0,0.12); cursor: pointer; display: flex; align-items: center; justify-content: center; transition: transform 0.25s cubic-bezier(0.175, 0.885, 0.32, 1.275), box-shadow 0.25s; padding: 0; position: relative;">
            <!-- Icon Bot & Tin nhắn -->
            <span id="ai-bubble-icon" style="display: flex; align-items: center; justify-content: center; width: 100%; height: 100%;">
                <img src="{{ asset('images/logo-ks3m-cropped.png') }}" alt="AI Avatar" class="ai-bubble-logo-img" style="width: 54px; height: 54px; object-fit: contain; transform: scale(1.1); filter: drop-shadow(0 2px 4px rgba(0,0,0,0.15));">
            </span>
            <!-- Chấm xanh báo hiệu AI Online -->
            <span class="ai-online-dot" style="position: absolute; top: -1px; right: -1px; width: 15px; height: 15px; background: #22c55e; border: 2.5px solid #ffffff; border-radius: 50%; box-shadow: 0 0 8px rgba(34,197,94,0.6);"></span>
        </button>
    </div>
</div>

<style>
    @keyframes aiChatSlideUp {
        from { opacity: 0; transform: translateY(16px) scale(0.96); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }
    @keyframes aiDotBlink {
        0%, 80%, 100% { opacity: 0.3; transform: scale(0.8); }
        40% { opacity: 1; transform: scale(1.1); }
    }
    #ai-theme-ripple {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 44px;
        height: 44px;
        margin-left: -22px;
        margin-top: -22px;
        border-radius: 50%;
        pointer-events: none;
        z-index: 40;
        opacity: 0;
        transform: scale(0);
    }
    #ai-theme-ripple.to-dark {
        background: radial-gradient(circle, rgba(15, 23, 42, 0.94) 45%, rgba(37, 99, 235, 0.58) 82%, rgba(251, 191, 36, 0.78) 100%);
        box-shadow: 0 0 28px rgba(56, 189, 248, 0.45);
        animation: aiThemeCircleWave 0.62s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }
    #ai-theme-ripple.to-light {
        background: radial-gradient(circle, rgba(248, 250, 252, 0.95) 45%, rgba(191, 219, 254, 0.78) 82%, rgba(251, 191, 36, 0.68) 100%);
        box-shadow: 0 0 28px rgba(251, 191, 36, 0.45);
        animation: aiThemeCircleWave 0.62s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }
    @keyframes aiThemeCircleWave {
        0% {
            transform: scale(0);
            opacity: 0.92;
        }
        48% {
            transform: scale(18);
            opacity: 0.96;
        }
        100% {
            transform: scale(0);
            opacity: 0;
        }
    }
    #ai-bubble-ripple {
        position: absolute;
        inset: 0;
        border-radius: 50%;
        pointer-events: none;
        opacity: 0;
        transform: scale(0.95);
    }
    #ai-bubble-ripple.to-dark {
        background: radial-gradient(circle, rgba(37, 99, 235, 0.25) 35%, rgba(56, 189, 248, 0.55) 100%);
        border: 2px solid rgba(56, 189, 248, 0.75);
        animation: aiBubbleCircleWave 0.62s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }
    #ai-bubble-ripple.to-light {
        background: radial-gradient(circle, rgba(251, 191, 36, 0.25) 35%, rgba(251, 191, 36, 0.6) 100%);
        border: 2px solid rgba(251, 191, 36, 0.8);
        animation: aiBubbleCircleWave 0.62s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }
    @keyframes aiBubbleCircleWave {
        0% {
            transform: scale(0.95);
            opacity: 0.88;
        }
        50% {
            transform: scale(1.68);
            opacity: 0.5;
        }
        100% {
            transform: scale(0.95);
            opacity: 0;
        }
    }
    .ai-hdr-btn {
        transition: transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1),
                    background-color 0.2s ease,
                    border-color 0.2s ease,
                    box-shadow 0.22s ease;
        will-change: transform;
    }
    .ai-hdr-btn:hover {
        transform: translateY(-1.5px) scale(1.06);
        box-shadow: 0 4px 12px rgba(2, 6, 23, 0.28);
    }
    .ai-hdr-btn:not(.is-active):hover {
        background: rgba(255, 255, 255, 0.28) !important;
    }
    .ai-hdr-btn:active {
        transform: scale(0.93);
        transition-duration: 0.1s;
    }
    .ai-hdr-btn svg {
        transition: transform 0.36s cubic-bezier(0.34, 1.56, 0.64, 1);
        transform-origin: center;
    }
    #ai-filter-toggle-btn:hover .ai-hdr-icon-filter {
        animation: aiFilterPulse 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    @keyframes aiFilterPulse {
        0% { transform: scale(1) rotate(0deg); }
        40% { transform: scale(1.22) rotate(-8deg); }
        75% { transform: scale(0.96) rotate(4deg); }
        100% { transform: scale(1.08) rotate(0deg); }
    }
    #ai-chat-reset-btn:hover .ai-hdr-icon-reset {
        transform: rotate(-180deg) scale(1.12);
    }
    #ai-chat-reset-btn:active .ai-hdr-icon-reset {
        transform: rotate(-360deg) scale(0.95);
    }
    #ai-chat-close-btn:hover {
        background: rgba(239, 68, 68, 0.78) !important;
        border-color: rgba(254, 202, 202, 0.65) !important;
    }
    #ai-chat-close-btn:hover .ai-hdr-icon-close {
        transform: rotate(90deg) scale(1.12);
    }
    #ai-chat-window {
        background: #ffffff;
        box-shadow: 0 12px 40px rgba(15, 23, 42, 0.22), 0 0 0 1px rgba(0,0,0,0.06);
        transition: background-color 0.28s ease, box-shadow 0.28s ease, border-color 0.28s ease;
    }
    #ai-chatbot-widget.ai-dark #ai-chat-window {
        background: #0f172a;
        box-shadow: 0 18px 46px rgba(2, 6, 23, 0.72), 0 0 0 1px rgba(71, 85, 105, 0.55);
    }
    #ai-chat-header {
        background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
        border-bottom: 1px solid rgba(255,255,255,0.1);
        transition: background 0.28s ease, border-color 0.28s ease;
    }
    #ai-chatbot-widget.ai-dark #ai-chat-header {
        background: linear-gradient(135deg, #09172e 0%, #163362 100%);
        border-bottom: 1px solid rgba(251, 191, 36, 0.25);
    }
    #ai-filter-panel {
        background: #f1f5f9;
        border-bottom: 1px solid #cbd5e1;
        transition: background-color 0.28s ease, border-color 0.28s ease;
    }
    #ai-chatbot-widget.ai-dark #ai-filter-panel {
        background: #172542;
        border-bottom: 1px solid #334155;
    }
    .ai-filter-title { color: #1e3a8a; }
    #ai-chatbot-widget.ai-dark .ai-filter-title { color: #fcd34d; }
    .ai-filter-collapse-btn { color: #64748b; }
    #ai-chatbot-widget.ai-dark .ai-filter-collapse-btn { color: #94a3b8; }
    .ai-filter-check-label { color: #334155; }
    #ai-chatbot-widget.ai-dark .ai-filter-check-label { color: #cbd5e1; }
    .ai-filter-input,
    .ai-filter-select {
        background: #ffffff;
        color: #0f172a;
        border: 1px solid #cbd5e1;
        transition: background-color 0.25s ease, color 0.25s ease, border-color 0.25s ease;
    }
    #ai-chatbot-widget.ai-dark .ai-filter-input,
    #ai-chatbot-widget.ai-dark .ai-filter-select {
        background: #0f172a;
        color: #f8fafc;
        border-color: #334155;
    }
    #ai-chatbot-widget.ai-dark .ai-filter-input::placeholder {
        color: #94a3b8;
    }
    .ai-filter-reset-btn {
        background: #ffffff;
        color: #475569;
        border: 1px solid #cbd5e1;
    }
    #ai-chatbot-widget.ai-dark .ai-filter-reset-btn {
        background: #1e293b;
        color: #cbd5e1;
        border-color: #475569;
    }
    #ai-chat-messages {
        background: #f8fafc;
        transition: background-color 0.28s ease;
    }
    #ai-chatbot-widget.ai-dark #ai-chat-messages {
        background: #0b1324;
    }
    .ai-bot-msg {
        align-self: flex-start;
        max-width: 88%;
        background: #ffffff;
        color: #1e293b;
        padding: 12px 14px;
        border-radius: 14px 14px 14px 4px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.06);
        border: 1px solid #e2e8f0;
        font-size: 13px;
        line-height: 1.55;
        word-wrap: break-word;
        transition: background-color 0.28s ease, color 0.25s ease, border-color 0.25s ease;
    }
    #ai-chatbot-widget.ai-dark .ai-bot-msg {
        background: #172542;
        color: #e2e8f0;
        border-color: rgba(71, 85, 105, 0.65);
        box-shadow: 0 4px 12px rgba(2, 6, 23, 0.35);
    }
    .ai-bot-header {
        font-weight: 700;
        color: #1d4ed8;
        font-size: 12px;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    #ai-chatbot-widget.ai-dark .ai-bot-header {
        color: #93c5fd;
    }
    .ai-bot-avatar {
        width: 28px;
        height: 28px;
        background: #ffffff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 1px 4px rgba(0,0,0,0.12);
        border: 1px solid #e2e8f0;
        padding: 2px;
        flex-shrink: 0;
    }
    #ai-chat-form {
        background: #ffffff;
        border-top: 1px solid #e2e8f0;
        transition: background-color 0.28s ease, border-color 0.25s ease;
    }
    #ai-chatbot-widget.ai-dark #ai-chat-form {
        background: #0f172a;
        border-top: 1px solid #1e293b;
    }
    #ai-chat-input {
        background: #ffffff;
        color: #0f172a;
        border: 1px solid #cbd5e1;
    }
    #ai-chat-input:focus {
        border-color: #2563eb;
    }
    #ai-chatbot-widget.ai-dark #ai-chat-input {
        background: #172542;
        color: #f8fafc;
        border-color: #334155;
    }
    #ai-chatbot-widget.ai-dark #ai-chat-input::placeholder {
        color: #94a3b8;
    }
    #ai-chatbot-widget.ai-dark #ai-chat-input:focus {
        border-color: #60a5fa;
    }
    .ai-quick-chip {
        background: #ffffff;
        color: #1e3a8a;
        border: 1px solid #bfdbfe;
        border-radius: 12px;
        padding: 5px 10px;
        font-size: 11.5px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease;
        text-align: left;
    }
    .ai-quick-chip-primary {
        background: #eff6ff;
        border-color: #3b82f6;
    }
    .ai-quick-chip:hover {
        background: #eff6ff;
        border-color: #2563eb;
        transform: translateY(-1px);
    }
    #ai-chatbot-widget.ai-dark .ai-quick-chip {
        background: #172542;
        color: #e2e8f0;
        border-color: #334155;
    }
    #ai-chatbot-widget.ai-dark .ai-quick-chip-primary {
        background: rgba(37, 99, 235, 0.25);
        color: #93c5fd;
        border-color: #3b82f6;
    }
    #ai-chatbot-widget.ai-dark .ai-quick-chip:hover {
        background: #1e3a8a;
        color: #ffffff;
        border-color: #60a5fa;
    }
    #ai-chatbot-widget.ai-dark .ai-action-btn-link,
    #ai-chatbot-widget.ai-dark .ai-choice-btn {
        background: #1e293b;
        color: #93c5fd;
        border-color: #3b82f6;
    }
    #ai-chatbot-widget.ai-dark .ai-action-btn-link:hover,
    #ai-chatbot-widget.ai-dark .ai-choice-btn:hover {
        background: #2563eb;
        color: #ffffff;
    }
    #ai-chatbot-widget.ai-dark .ai-cards-hint {
        color: #94a3b8;
    }
    .ai-time-picker-box {
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 8px 10px;
        margin: 6px 0;
    }
    .ai-time-picker-title {
        font-size: 11px;
        font-weight: 700;
        color: #1e3a8a;
        margin-bottom: 6px;
    }
    .ai-time-picker-label {
        display: block;
        font-size: 10px;
        color: #475569;
        font-weight: 600;
        margin-bottom: 2px;
    }
    .ai-time-picker-select {
        width: 100%;
        padding: 4px 6px;
        border-radius: 6px;
        border: 1px solid #cbd5e1;
        font-size: 11.5px;
        font-weight: 600;
        background: #ffffff;
        color: #0f172a;
    }
    #ai-chatbot-widget.ai-dark .ai-time-picker-box {
        background: #0f172a;
        border-color: #334155;
    }
    #ai-chatbot-widget.ai-dark .ai-time-picker-title {
        color: #fcd34d;
    }
    #ai-chatbot-widget.ai-dark .ai-time-picker-label {
        color: #cbd5e1;
    }
    #ai-chatbot-widget.ai-dark .ai-time-picker-select {
        background: #1e293b;
        border-color: #475569;
        color: #f8fafc;
    }
    #ai-chatbot-widget.ai-dark #ai-chat-tooltip {
        background: #0f172a !important;
        border: 1px solid rgba(251, 191, 36, 0.35);
    }
    #ai-chat-toggle-btn {
        transition: transform 0.34s cubic-bezier(0.34, 1.56, 0.64, 1),
                    background-color 0.24s ease,
                    border-color 0.24s ease,
                    box-shadow 0.24s ease !important;
        will-change: transform;
    }
    #ai-chat-toggle-btn:hover {
        transform: translateY(-3px) scale(1.09);
        box-shadow: 0 14px 30px rgba(37, 99, 235, 0.52) !important;
    }
    #ai-chat-toggle-btn:active {
        transform: scale(0.92) !important;
        transition-duration: 0.1s !important;
    }
    #ai-chat-toggle-btn.is-pop {
        animation: aiToggleBtnPop 0.44s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    @keyframes aiToggleBtnPop {
        0% { transform: scale(0.86); }
        50% { transform: scale(1.13); }
        100% { transform: scale(1); }
    }
    .ai-bubble-logo-img {
        transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    #ai-chat-toggle-btn:not(.is-open):hover .ai-bubble-logo-img {
        transform: scale(1.18) rotate(-6deg) !important;
    }
    .ai-bubble-close-svg {
        transition: transform 0.36s cubic-bezier(0.34, 1.56, 0.64, 1);
        animation: aiCloseIconIn 0.34s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    @keyframes aiCloseIconIn {
        0% { transform: rotate(-90deg) scale(0.5); opacity: 0; }
        100% { transform: rotate(0deg) scale(1); opacity: 1; }
    }
    #ai-chat-toggle-btn.is-open:hover .ai-bubble-close-svg {
        transform: rotate(90deg) scale(1.14);
    }
    .ai-online-dot {
        animation: aiOnlinePulse 2.2s ease-in-out infinite;
    }
    @keyframes aiOnlinePulse {
        0%, 100% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.65); }
        60% { box-shadow: 0 0 0 6px rgba(34, 197, 94, 0); }
    }
    .ai-action-btn-link {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: #eff6ff;
        color: #1e40af;
        border: 1px solid #bfdbfe;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        margin: 2px 0;
        transition: all 0.15s ease;
    }
    .ai-action-btn-link:hover {
        background: #2563eb;
        color: #ffffff;
        border-color: #2563eb;
    }
    .ai-choice-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #eff6ff;
        color: #1d4ed8;
        border: 1.5px solid #3b82f6;
        padding: 7px 13px;
        border-radius: 8px;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        margin: 6px 6px 4px 0;
        transition: all 0.2s ease;
        box-shadow: 0 2px 6px rgba(37, 99, 235, 0.12);
        font-family: inherit;
        text-align: left;
    }
    .ai-choice-btn:hover {
        background: #2563eb;
        color: #ffffff;
        border-color: #1d4ed8;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
    }

    /* THẺ PHÒNG TRỰC QUAN TRONG CHATBOT (CHUẨN THẺ TỐI AGODA) */
    .ai-cards-carousel {
        display: flex;
        gap: 10px;
        overflow-x: auto;
        scroll-snap-type: x mandatory;
        padding: 4px 2px 8px;
        margin-top: 8px;
        scrollbar-width: thin;
        scrollbar-color: #94a3b8 transparent;
    }
    .ai-cards-carousel.single-card {
        display: block;
        overflow-x: visible;
        padding: 4px 0 2px;
    }
    .ai-cards-hint {
        font-size: 11px;
        color: #64748b;
        font-weight: 600;
        margin-top: 6px;
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .ai-room-card {
        flex: 0 0 280px;
        scroll-snap-align: start;
        background: #172033;
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.12);
        box-shadow: 0 8px 22px rgba(15, 23, 42, 0.28);
        color: #f8fafc;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .ai-cards-carousel.single-card .ai-room-card {
        width: 100%;
        flex: none;
    }
    .ai-room-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 26px rgba(15, 23, 42, 0.35);
    }
    .ai-room-card-img-wrap {
        position: relative;
        height: 142px;
        width: 100%;
        overflow: hidden;
        background: #0f172a;
    }
    .ai-room-card-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .ai-room-card-ribbon {
        position: absolute;
        top: 8px;
        left: 8px;
        color: #ffffff;
        font-size: 10px;
        font-weight: 800;
        padding: 4px 9px;
        border-radius: 999px;
        letter-spacing: 0.3px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.35);
    }
    .ai-room-card-status {
        position: absolute;
        top: 8px;
        right: 8px;
        background: rgba(236, 253, 245, 0.96);
        color: #065f46;
        font-size: 10px;
        font-weight: 700;
        padding: 4px 9px;
        border-radius: 999px;
        border: 1px solid #a7f3d0;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }
    .ai-room-card-status.soldout {
        background: rgba(254, 242, 242, 0.96);
        color: #991b1b;
        border-color: #fecaca;
    }
    .ai-room-card-cat {
        position: absolute;
        bottom: 8px;
        left: 8px;
        background: rgba(15, 23, 42, 0.82);
        backdrop-filter: blur(4px);
        color: #f8fafc;
        font-size: 10.5px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 7px;
        border: 1px solid rgba(255, 255, 255, 0.16);
    }
    .ai-room-card-body {
        padding: 11px 12px 12px;
    }
    .ai-room-card-voucher {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 10.5px;
        font-weight: 700;
        background: rgba(30, 41, 59, 0.92);
        border: 1px dashed rgba(255, 255, 255, 0.26);
        margin-bottom: 7px;
        max-width: 100%;
    }
    .ai-room-card-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 8px;
        margin-bottom: 5px;
    }
    .ai-room-card-title {
        margin: 0;
        font-size: 14px;
        font-weight: 700;
        line-height: 1.3;
        color: #ffffff;
        font-family: Georgia, 'Times New Roman', serif;
    }
    .ai-room-card-rating {
        display: flex;
        align-items: center;
        gap: 5px;
        flex-shrink: 0;
    }
    .ai-room-card-rating-text {
        text-align: right;
        line-height: 1.15;
    }
    .ai-room-card-rating-verdict {
        display: block;
        font-size: 10px;
        font-weight: 700;
        color: #f1f5f9;
    }
    .ai-room-card-rating-count {
        display: block;
        font-size: 9px;
        color: #94a3b8;
    }
    .ai-room-card-score {
        background: #2563eb;
        color: #ffffff;
        font-size: 11.5px;
        font-weight: 800;
        padding: 4px 6px;
        border-radius: 6px;
        min-width: 28px;
        text-align: center;
    }
    .ai-room-card-loc {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 11px;
        color: #cbd5e1;
        margin-bottom: 6px;
    }
    .ai-room-card-perks {
        list-style: none;
        padding: 0;
        margin: 0 0 8px;
        display: flex;
        flex-direction: column;
        gap: 3px;
    }
    .ai-room-card-perks li {
        display: flex;
        align-items: flex-start;
        gap: 5px;
        font-size: 11px;
        color: #cbd5e1;
        line-height: 1.35;
    }
    .ai-room-card-urgency {
        background: rgba(234, 88, 12, 0.2);
        border-left: 3px solid #f97316;
        color: #fdba74;
        font-size: 10.5px;
        padding: 5px 8px;
        border-radius: 5px;
        margin-bottom: 9px;
    }
    .ai-room-card-urgency.popular {
        background: rgba(30, 58, 138, 0.35);
        border-left-color: #3b82f6;
        color: #93c5fd;
    }
    .ai-room-card-footer {
        border-top: 1px solid rgba(255, 255, 255, 0.12);
        padding-top: 9px;
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 8px;
    }
    .ai-room-card-old-price {
        display: block;
        font-size: 10.5px;
        color: #64748b;
        text-decoration: line-through;
        line-height: 1.2;
    }
    .ai-room-card-price {
        font-size: 16px;
        font-weight: 800;
        color: #f87171;
        line-height: 1.2;
    }
    .ai-room-card-price span {
        font-size: 11px;
        font-weight: 500;
        color: #94a3b8;
    }
    .ai-room-card-tax {
        display: block;
        font-size: 9.5px;
        color: #64748b;
        margin-top: 2px;
    }
    .ai-room-card-cta {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: #ffffff !important;
        font-size: 11.5px;
        font-weight: 700;
        padding: 8px 12px;
        border-radius: 8px;
        text-decoration: none;
        white-space: nowrap;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.4);
        transition: all 0.15s ease;
    }
    .ai-room-card-cta:hover {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        transform: translateY(-1px);
    }
    .ai-filter-select {
        width: 100%;
        box-sizing: border-box;
        padding: 5px 7px;
        font-size: 11.5px;
        border-radius: 8px;
        outline: none;
        cursor: pointer;
    }
    .ai-filter-select:focus {
        border-color: #2563eb;
    }
</style>

<script>
(function() {
    let isOpen = false;
    const widget = document.getElementById('ai-chatbot-widget');
    const chatWindow = document.getElementById('ai-chat-window');
    const toggleBtn = document.getElementById('ai-chat-toggle-btn');
    const bubbleIcon = document.getElementById('ai-bubble-icon');
    const tooltip = document.getElementById('ai-chat-tooltip');
    const msgBox = document.getElementById('ai-chat-messages');
    const chatForm = document.getElementById('ai-chat-form');
    const chatInput = document.getElementById('ai-chat-input');
    const sendBtn = document.getElementById('ai-chat-send-btn');
    const resetBtn = document.getElementById('ai-chat-reset-btn');

    // Ẩn tooltip sau 6 giây
    setTimeout(() => {
        if (tooltip && !isOpen) {
            tooltip.style.opacity = '0';
        }
    }, 6000);

    let aiThemeRippleTimer = null;
    let aiThemeEndTimer = null;

    function triggerAiThemeRipple(toDark) {
        const winRipple = document.getElementById('ai-theme-ripple');
        const btnRipple = document.getElementById('ai-bubble-ripple');
        const cls = toDark ? 'to-dark' : 'to-light';

        [winRipple, btnRipple].forEach((el) => {
            if (!el) return;
            el.classList.remove('to-dark', 'to-light');
            void el.offsetWidth;
            el.classList.add(cls);
        });

        if (aiThemeEndTimer) clearTimeout(aiThemeEndTimer);
        aiThemeEndTimer = setTimeout(() => {
            if (winRipple) winRipple.classList.remove('to-dark', 'to-light');
            if (btnRipple) btnRipple.classList.remove('to-dark', 'to-light');
        }, 640);
    }

    window.syncAiChatbotTheme = function(forceDark = null, withRipple = false) {
        if (!widget) return;
        let isDark;
        if (forceDark !== null) {
            isDark = Boolean(forceDark);
        } else {
            const roomsSec = document.getElementById('rooms-section');
            if (roomsSec) {
                isDark = roomsSec.classList.contains('dark-cards-active') || localStorage.getItem('ql_dpks_cards_theme') === 'dark';
            } else {
                isDark = document.documentElement.classList.contains('dark') || localStorage.getItem('ql_dpks_cards_theme') === 'dark';
            }
        }

        const prevDark = widget.classList.contains('ai-dark');
        if (withRipple && prevDark !== isDark) {
            if (aiThemeRippleTimer) clearTimeout(aiThemeRippleTimer);
            triggerAiThemeRipple(isDark);
            aiThemeRippleTimer = setTimeout(() => {
                widget.classList.toggle('ai-dark', isDark);
            }, 260);
        } else {
            widget.classList.toggle('ai-dark', isDark);
        }
    };

    window.syncAiChatbotTheme();
    document.addEventListener('DOMContentLoaded', () => window.syncAiChatbotTheme());
    window.addEventListener('ks3m-theme-changed', (e) => window.syncAiChatbotTheme(Boolean(e?.detail?.dark), true));
    window.addEventListener('pms-theme-changed', (e) => window.syncAiChatbotTheme(Boolean(e?.detail?.dark), true));

    window.toggleAiChat = function() {
        isOpen = !isOpen;
        if (toggleBtn) {
            toggleBtn.classList.remove('is-pop');
            void toggleBtn.offsetWidth;
            toggleBtn.classList.add('is-pop');
        }
        if (isOpen) {
            chatWindow.style.display = 'flex';
            toggleBtn.classList.add('is-open');
            toggleBtn.style.background = '#2563eb';
            toggleBtn.style.borderColor = '#ffffff';
            bubbleIcon.innerHTML = '<svg class="ai-bubble-close-svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>';
            if (tooltip) tooltip.style.display = 'none';
            setTimeout(() => {
                chatInput.focus();
                msgBox.scrollTop = msgBox.scrollHeight;
            }, 100);
        } else {
            chatWindow.style.display = 'none';
            toggleBtn.classList.remove('is-open');
            toggleBtn.style.background = '#ffffff';
            toggleBtn.style.borderColor = '#2563eb';
            bubbleIcon.innerHTML = '<img src="{{ asset('images/logo-ks3m-cropped.png') }}" alt="AI Avatar" class="ai-bubble-logo-img" style="width: 54px; height: 54px; object-fit: contain; transform: scale(1.1); filter: drop-shadow(0 2px 4px rgba(0,0,0,0.15));">';
        }
    };

    window.sendAiQuickPrompt = function(promptText) {
        if (!promptText) return;
        chatInput.value = promptText;
        chatForm.dispatchEvent(new Event('submit', { cancelable: true }));
        const suggestions = document.getElementById('ai-quick-suggestions');
        if (suggestions) {
            suggestions.style.display = 'none';
        }
    };

    window.applyChatTimePicker = function(uid) {
        const inEl = document.getElementById(uid + '_in');
        const outEl = document.getElementById(uid + '_out');
        if (!inEl || !outEl) return;
        window.sendAiQuickPrompt(`Cập nhật giờ nhận phòng ${inEl.value}, giờ trả phòng ${outEl.value}`);
    };

    // Hàm làm sạch triệt để dấu ** và chuyển liên kết thành nút bấm tiện dụng
    function formatAiReply(raw) {
        if (!raw) return '';

        // 1. Loại bỏ hoàn toàn mọi dấu ** hoặc * định dạng
        let clean = raw.replace(/\*\*(.*?)\*\*/g, '$1');
        clean = clean.replace(/(?<!\*)\*(?!\*)(.*?)(?<!\*)\*(?!\*)/g, '$1');
        clean = clean.replace(/\*\*/g, '');
        clean = clean.replace(/#{1,6}\s?/g, '');

        // 2. Chuyển đổi các đường link web nội bộ thành liên kết nổi bật có thể click ngay
        clean = clean.replace(/(\/rooms\/(\d+))/g, '<a href="$1" target="_blank" class="ai-action-btn-link">🏨 Xem chi tiết phòng &rarr;</a>');
        clean = clean.replace(/(\/register)/g, '<a href="$1" class="ai-action-btn-link">📝 Đăng ký tài khoản</a>');
        clean = clean.replace(/(\/login)/g, '<a href="$1" class="ai-action-btn-link">🔑 Đăng nhập</a>');
        clean = clean.replace(/(\/my-bookings)/g, '<a href="$1" class="ai-action-btn-link">📋 Đặt chỗ của tôi</a>');

        // 2.5 Chuyển đổi cú pháp [BUTTON: Label | Action] thành nút bấm tương tác
        clean = clean.replace(/\[BUTTON:\s*([^\|\]]+)\s*\|\s*([^\]]+)\]/g, function(match, label, prompt) {
            return `<button type="button" class="ai-choice-btn" onclick="sendAiQuickPrompt('${prompt.trim().replace(/'/g, "\\'")}')">${label.trim()}</button>`;
        });

        // 2.6 Chuyển đổi [TIME_PICKER: inTime | outTime] thành bộ chọn giờ nhận & trả phòng trực tiếp
        clean = clean.replace(/\[TIME_PICKER:\s*([^\|\]]+)\s*\|\s*([^\]]+)\]/g, function(match, curIn, curOut) {
            const uid = 'tp_' + Math.random().toString(36).slice(2, 8);
            const slots = [];
            for (let h = 6; h <= 23; h++) {
                const hh = String(h).padStart(2, '0');
                slots.push(hh + ':00', hh + ':30');
            }
            const buildOpts = (sel) => slots.map(s => `<option value="${s}" ${s === sel.trim() ? 'selected' : ''}>${s}</option>`).join('');
            return `
                <div class="ai-time-picker-box">
                    <div class="ai-time-picker-title">⏰ Tùy chỉnh giờ nhận & trả phòng:</div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:6px;margin-bottom:6px;">
                        <div>
                            <label class="ai-time-picker-label">Giờ nhận</label>
                            <select id="${uid}_in" class="ai-time-picker-select">${buildOpts(curIn)}</select>
                        </div>
                        <div>
                            <label class="ai-time-picker-label">Giờ trả</label>
                            <select id="${uid}_out" class="ai-time-picker-select">${buildOpts(curOut)}</select>
                        </div>
                    </div>
                    <button type="button" onclick="applyChatTimePicker('${uid}')" style="width:100%;background:#1e3a8a;color:#fff;border:none;border-radius:6px;padding:5px 8px;font-size:11.5px;font-weight:700;cursor:pointer;">✓ Cập nhật giờ nhận / trả phòng</button>
                </div>
            `;
        });

        // 3. Giữ định dạng xuống dòng sạch sẽ, tự nhiên
        clean = clean.replace(/\n/g, '<br>');

        return clean;
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function renderRoomCardsHtml(cards) {
        if (!Array.isArray(cards) || cards.length === 0) return '';

        const isSingle = cards.length === 1;
        const cardsHtml = cards.map(c => {
            const v = c.voucher || {};
            const isSoldOut = Boolean(c.is_sold_out);
            const availCount = Number(c.available_rooms_count ?? 2);
            const fallbackImg = escapeHtml(c.fallback_image || 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&q=80');
            const imgSrc = escapeHtml(c.image || fallbackImg);
            const roomUrl = escapeHtml(c.url || ('/rooms/' + c.id));
            const ribbonBg = escapeHtml(v.ribbon_bg || 'linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%)');
            const vLabel = escapeHtml(v.label || 'TIẾT KIỆM 20%');
            const vColor = escapeHtml(v.color || '#f472b6');
            const vTag = escapeHtml(v.tag || 'MÃ: SWEETLOVE');
            const vBadge = escapeHtml(v.badge || 'Ưu đãi đặc quyền');

            const statusBadge = isSoldOut
                ? '<span class="ai-room-card-status soldout">● Hết phòng</span>'
                : `<span class="ai-room-card-status">● Còn ${availCount} phòng trống</span>`;

            const ribbonHtml = isSoldOut
                ? ''
                : `<span class="ai-room-card-ribbon" style="background: ${ribbonBg};"><i class="fa-solid fa-fire" style="margin-right:3px;"></i>${vLabel}</span>`;

            const urgencyHtml = isSoldOut
                ? '<div class="ai-room-card-urgency"><i class="fa-solid fa-triangle-exclamation" style="margin-right:4px;"></i>Hạng phòng tạm thời hết chỗ trống</div>'
                : (availCount <= 4
                    ? `<div class="ai-room-card-urgency"><i class="fa-solid fa-fire" style="color:#f97316;margin-right:4px;"></i>Chỉ còn <strong>${availCount} phòng</strong> với mức giá ưu đãi này!</div>`
                    : '<div class="ai-room-card-urgency popular"><i class="fa-solid fa-bolt" style="margin-right:4px;"></i>Hạng phòng được đặt phổ biến trong tuần này</div>');

            const roomNumbersHtml = c.room_numbers_text
                ? `<li><i class="fa-solid fa-door-open" style="color:#38bdf8;width:12px;text-align:center;flex-shrink:0;margin-top:2px;"></i><span>Số phòng: <strong style="color:#f8fafc;">${escapeHtml(c.room_numbers_text)}</strong></span></li>`
                : '';

            return `
                <div class="ai-room-card">
                    <div class="ai-room-card-img-wrap">
                        <a href="${roomUrl}" target="_blank" style="display:block;width:100%;height:100%;">
                            <img src="${imgSrc}" onerror="this.onerror=null;this.src='${fallbackImg}';" alt="${escapeHtml(c.name)}" loading="lazy">
                        </a>
                        ${ribbonHtml}
                        ${statusBadge}
                        <span class="ai-room-card-cat">${escapeHtml(c.category || 'Cao cấp')}</span>
                    </div>
                    <div class="ai-room-card-body">
                        <div class="ai-room-card-voucher" style="color: ${vColor};">
                            <span><i class="fa-solid fa-ticket" style="margin-right:4px;"></i>${vTag}</span>
                            <span>•</span>
                            <span>${vBadge}</span>
                        </div>
                        <div class="ai-room-card-head">
                            <h4 class="ai-room-card-title">${escapeHtml(c.name)}</h4>
                            <div class="ai-room-card-rating">
                                <div class="ai-room-card-rating-text">
                                    <span class="ai-room-card-rating-verdict">${escapeHtml(c.rating_verdict || 'Chưa có đánh giá')}</span>
                                    <span class="ai-room-card-rating-count">${escapeHtml(String(c.review_count ?? 0))} đánh giá</span>
                                </div>
                                <div class="ai-room-card-score">${escapeHtml(c.rating_score || '0.0')}</div>
                            </div>
                        </div>
                        <div class="ai-room-card-loc">
                            <i class="fa-solid fa-location-dot" style="color:#60a5fa;width:12px;text-align:center;flex-shrink:0;"></i>
                            <span>${escapeHtml(c.location || 'Việt Nam')} • Gần trung tâm</span>
                        </div>
                        <ul class="ai-room-card-perks">
                            <li>
                                <i class="fa-solid fa-bed" style="color:#60a5fa;width:12px;text-align:center;flex-shrink:0;margin-top:2px;"></i>
                                <span>${escapeHtml(c.bed_type || '1 Giường Đôi Lớn')} • ${escapeHtml(c.size || '35 m²')}</span>
                            </li>
                            <li>
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#34d399" stroke-width="3" style="flex-shrink:0;margin-top:2px;"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span>${escapeHtml(c.view || 'Hướng nhìn đẹp')} • Miễn phí bữa sáng</span>
                            </li>
                            <li>
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2" style="flex-shrink:0;margin-top:2px;"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle></svg>
                                <span>Tối đa ${escapeHtml(c.capacity ?? 2)} khách • Hủy miễn phí 24h</span>
                            </li>
                            ${roomNumbersHtml}
                        </ul>
                        ${urgencyHtml}
                        <div class="ai-room-card-footer">
                            <div>
                                <span class="ai-room-card-old-price">${escapeHtml(c.orig_price_formatted || '')}</span>
                                <div class="ai-room-card-price">${escapeHtml(c.price_formatted || '')} <span>/ đêm</span></div>
                                <span class="ai-room-card-tax">Đã bao gồm thuế & phí</span>
                            </div>
                            <a href="${roomUrl}" target="_blank" class="ai-room-card-cta">
                                ${isSoldOut ? 'Xem phòng' : 'Chọn phòng &rarr;'}
                            </a>
                        </div>
                    </div>
                </div>
            `;
        }).join('');

        const hintHtml = !isSingle
            ? `<div class="ai-cards-hint">👉 Lướt ngang để xem ${cards.length} thẻ phòng phù hợp</div>`
            : '';

        return `${hintHtml}<div class="ai-cards-carousel ${isSingle ? 'single-card' : ''}">${cardsHtml}</div>`;
    }

    function appendUserMessage(text) {
        const div = document.createElement('div');
        div.style.cssText = 'align-self: flex-end; max-width: 82%; background: #2563eb; color: #ffffff; padding: 10px 14px; border-radius: 14px 14px 4px 14px; font-size: 13px; line-height: 1.45; word-wrap: break-word; box-shadow: 0 2px 6px rgba(37,99,235,0.25);';
        div.textContent = text;
        msgBox.appendChild(div);
        msgBox.scrollTop = msgBox.scrollHeight;
    }

    function appendBotMessage(text, isTyping = false) {
        const div = document.createElement('div');
        div.className = 'ai-bubble-msg ai-bot-msg';

        const header = document.createElement('div');
        header.className = 'ai-bot-header';
        header.innerHTML = '<div class="ai-bot-avatar"><img src="{{ asset('images/logo-ks3m-cropped.png') }}" alt="AI" style="width: 100%; height: 100%; object-fit: contain;"></div> <span>Trợ lý AI Khách Sạn</span>';
        div.appendChild(header);

        const body = document.createElement('div');
        body.className = 'ai-msg-content';
        if (isTyping) {
            body.innerHTML = '<span style="display: inline-flex; align-items: center; gap: 4px; color: #64748b; font-style: italic;"><span style="display:inline-block; width:6px; height:6px; background:#3b82f6; border-radius:50%; animation: aiDotBlink 1.4s infinite ease-in-out;"></span><span style="display:inline-block; width:6px; height:6px; background:#3b82f6; border-radius:50%; animation: aiDotBlink 1.4s infinite ease-in-out 0.2s;"></span><span style="display:inline-block; width:6px; height:6px; background:#3b82f6; border-radius:50%; animation: aiDotBlink 1.4s infinite ease-in-out 0.4s;"></span> Em đang soạn câu trả lời, quý khách đợi một chút nhé...</span>';
        } else {
            body.innerHTML = formatAiReply(text);
        }
        div.appendChild(body);

        msgBox.appendChild(div);
        msgBox.scrollTop = msgBox.scrollHeight;
        return div;
    }

    function getCsrfToken() {
        const meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.content : '{{ csrf_token() }}';
    }

    async function sendChatPayload(displayText, filters = null) {
        appendUserMessage(displayText);
        chatInput.disabled = true;
        sendBtn.disabled = true;
        sendBtn.style.opacity = '0.5';

        const typingBubble = appendBotMessage('', true);
        const bodyPayload = { message: displayText };
        if (filters) {
            bodyPayload.filters = filters;
        }

        try {
            const res = await fetch('{{ route('chatbot.send') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken()
                },
                body: JSON.stringify(bodyPayload)
            });

            const data = await res.json().catch(() => ({}));
            const contentEl = typingBubble.querySelector('.ai-msg-content');

            if (res.status === 429) {
                contentEl.innerHTML = 'Quý khách gửi tin nhắn hơi nhanh, vui lòng đợi vài giây rồi hỏi tiếp nhé.';
            } else if (res.status === 419) {
                contentEl.innerHTML = 'Phiên làm việc đã hết hạn. Quý khách vui lòng tải lại trang (F5) để tiếp tục ạ.';
            } else if (res.ok && data.reply) {
                if (Array.isArray(data.cards) && data.cards.length > 0) {
                    typingBubble.style.boxSizing = 'border-box';
                    typingBubble.style.maxWidth = '96%';
                    typingBubble.style.width = '100%';
                }
                contentEl.innerHTML = formatAiReply(data.reply) + renderRoomCardsHtml(data.cards);
            } else {
                contentEl.innerHTML = formatAiReply(data.reply || data.message || 'Hệ thống trợ lý AI đang bận một chút, quý khách vui lòng thử lại sau giây lát nhé.');
            }
        } catch (err) {
            const contentEl = typingBubble.querySelector('.ai-msg-content');
            contentEl.innerHTML = 'Không thể kết nối đến máy chủ. Quý khách vui lòng kiểm tra lại kết nối mạng nhé.';
        } finally {
            chatInput.disabled = false;
            sendBtn.disabled = false;
            sendBtn.style.opacity = '1';
            chatInput.focus();
            msgBox.scrollTop = msgBox.scrollHeight;
        }
    }

    window.toggleAiFilterPanel = function(forceOpen = null) {
        const panel = document.getElementById('ai-filter-panel');
        const filterBtn = document.getElementById('ai-filter-toggle-btn');
        if (!panel) return;
        const shouldOpen = forceOpen !== null ? Boolean(forceOpen) : panel.style.display === 'none';
        panel.style.display = shouldOpen ? 'block' : 'none';
        if (filterBtn) {
            filterBtn.classList.toggle('is-active', shouldOpen);
            filterBtn.style.background = shouldOpen ? '#ffffff' : 'rgba(255,255,255,0.18)';
            filterBtn.style.color = shouldOpen ? '#1e3a8a' : '#ffffff';
        }
    };

    window.resetAiFilters = function() {
        const ids = ['ai-f-keyword', 'ai-f-location', 'ai-f-category', 'ai-f-price', 'ai-f-capacity', 'ai-f-voucher', 'ai-f-feature'];
        ids.forEach(id => {
            const el = document.getElementById(id);
            if (el) el.value = '';
        });
        const sortEl = document.getElementById('ai-f-sort');
        if (sortEl) sortEl.value = 'rating';
        const availEl = document.getElementById('ai-f-available');
        if (availEl) availEl.checked = true;
    };

    window.applyAiFilters = function() {
        const keyword = (document.getElementById('ai-f-keyword')?.value || '').trim();
        const location = document.getElementById('ai-f-location')?.value || '';
        const category = document.getElementById('ai-f-category')?.value || '';
        const priceRange = document.getElementById('ai-f-price')?.value || '';
        const minCap = document.getElementById('ai-f-capacity')?.value || '';
        const voucher = document.getElementById('ai-f-voucher')?.value || '';
        const feature = document.getElementById('ai-f-feature')?.value || '';
        const sort = document.getElementById('ai-f-sort')?.value || 'rating';
        const onlyAvailable = Boolean(document.getElementById('ai-f-available')?.checked);

        const filters = {
            keyword: keyword || null,
            location: location || null,
            category: category || null,
            price_range: priceRange || null,
            min_capacity: minCap ? Number(minCap) : null,
            voucher: voucher || null,
            feature: feature || null,
            sort: sort || 'rating',
            only_available: onlyAvailable,
        };

        const labels = [];
        if (keyword) labels.push('Từ khóa: ' + keyword);
        if (location) labels.push(location);
        if (category) labels.push(category);
        const priceSelect = document.getElementById('ai-f-price');
        if (priceRange && priceSelect) labels.push(priceSelect.options[priceSelect.selectedIndex].text);
        if (minCap) labels.push('Từ ' + minCap + ' khách');
        if (voucher) labels.push('Mã ' + voucher);
        const featSelect = document.getElementById('ai-f-feature');
        if (feature && featSelect) labels.push(featSelect.options[featSelect.selectedIndex].text);
        if (onlyAvailable) labels.push('Còn phòng trống');

        const summary = '🎛️ Lọc phòng: ' + (labels.length > 0 ? labels.join(' • ') : 'Tất cả phòng nổi bật');
        window.toggleAiFilterPanel(false);
        const suggestions = document.getElementById('ai-quick-suggestions');
        if (suggestions) suggestions.style.display = 'none';
        sendChatPayload(summary, filters);
    };

    if (chatForm) {
        chatForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const text = chatInput.value.trim();
            if (!text) return;

            chatInput.value = '';
            const suggestions = document.getElementById('ai-quick-suggestions');
            if (suggestions) suggestions.style.display = 'none';
            await sendChatPayload(text, null);
        });
    }

    if (resetBtn) {
        resetBtn.addEventListener('click', async function() {
            if (!confirm('Quý khách có muốn bắt đầu cuộc trò chuyện mới không?')) return;
            try {
                await fetch('{{ route('chatbot.reset') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken()
                    }
                });
            } catch (e) {}

            msgBox.innerHTML = `
                <div class="ai-bubble-msg ai-bot-msg">
                    <div class="ai-bot-header">
                        <div class="ai-bot-avatar">
                            <img src="{{ asset('images/logo-ks3m-cropped.png') }}" alt="AI" style="width: 100%; height: 100%; object-fit: contain;">
                        </div>
                        <span>Trợ lý AI Khách Sạn</span>
                    </div>
                    Cuộc trò chuyện đã được làm mới. Em có thể giúp gì cho quý khách về tìm phòng, đặt phòng hoặc kiểm tra giờ nhận/trả phòng ạ?
                </div>
                <div id="ai-quick-suggestions" style="display: flex; flex-wrap: wrap; gap: 6px; margin: 4px 0;">
                    <button type="button" onclick="toggleAiFilterPanel(true)" class="ai-quick-chip ai-quick-chip-primary">
                        🎛️ Mở bộ lọc phòng chi tiết
                    </button>
                    <button type="button" onclick="sendAiQuickPrompt('tôi muốn tìm Khách sạn Silk')" class="ai-quick-chip">
                        🏔️ Khách sạn Silk Path Sa Pa
                    </button>
                    <button type="button" onclick="sendAiQuickPrompt('tôi muốn đặt 1 phòng ở khách sạn Silk')" class="ai-quick-chip">
                        🛎️ Đặt phòng Silk hộ tôi
                    </button>
                    <button type="button" onclick="sendAiQuickPrompt('Gợi ý cho tôi các hạng phòng cao cấp và giá tiền')" class="ai-quick-chip">
                        ✨ Tìm phòng cao cấp
                    </button>
                    <button type="button" onclick="sendAiQuickPrompt('Giờ nhận phòng và giờ trả phòng là mấy giờ?')" class="ai-quick-chip">
                        🕒 Giờ nhận & trả phòng?
                    </button>
                    <button type="button" onclick="sendAiQuickPrompt('Khách hàng có những đặc quyền và mã giảm giá nào?')" class="ai-quick-chip">
                        🎁 Đặc quyền & Voucher?
                    </button>
                    <button type="button" onclick="sendAiQuickPrompt('Tại sao phải tạo tài khoản trước mới được đăng nhập?')" class="ai-quick-chip">
                        🔐 Đăng ký trước khi đăng nhập?
                    </button>
                </div>
            `;
            chatInput.focus();
        });
    }
})();
</script>
