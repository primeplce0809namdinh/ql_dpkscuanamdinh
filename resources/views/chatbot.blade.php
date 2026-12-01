@php
    try {
        $chatbotOverview = app(\App\Services\ChatbotKnowledgeService::class)->getSystemOverview();
        $chatbotLocations = $chatbotOverview['locations'] ?? [];
    } catch (\Throwable $e) {
        $chatbotLocations = ['Hà Nội', 'Đà Nẵng', 'Nha Trang', 'Phú Quốc', 'TP. Hồ Chí Minh', 'Sa Pa', 'Đà Lạt', 'Vũng Tàu', 'Hội An', 'Hạ Long', 'Huế', 'Quy Nhơn'];
    }
@endphp
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Trợ Lý Ảo - Khách Sạn 3 Miền</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
<style>
body { font-family: 'Montserrat', sans-serif; background: #f8fafc; margin: 0; padding: 20px; color: #1e293b; }
.chat { max-width: 600px; height: 85vh; margin: 10px auto; background: #fff; border-radius: 20px; box-shadow: 0 10px 30px rgba(15, 23, 42, 0.1); display: flex; flex-direction: column; overflow: hidden; border: 1px solid #e2e8f0; }
.chat-header { padding: 14px 20px; background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%); color: #fff; display: flex; justify-content: space-between; align-items: center; }
.chat-header h1 { font-size: 16px; margin: 0; font-weight: 700; display: flex; align-items: center; gap: 8px; }
.chat-header button { background: rgba(255,255,255,0.15); border: none; color: #fff; border-radius: 8px; padding: 6px 12px; cursor: pointer; font-size: 12px; font-weight: 600; transition: background 0.2s; }
.chat-header button:hover { background: rgba(255,255,255,0.25); }
#messages { flex: 1; overflow-y: auto; padding: 18px; display: flex; flex-direction: column; gap: 12px; background: #f8fafc; }
.msg { max-width: 85%; padding: 12px 16px; border-radius: 14px; line-height: 1.55; word-wrap: break-word; font-size: 13.5px; }
.user { background: #2563eb; color: #fff; margin-left: auto; border-radius: 14px 14px 4px 14px; box-shadow: 0 2px 6px rgba(37,99,235,0.2); }
.bot { background: #ffffff; color: #1e293b; margin-right: auto; border-radius: 14px 14px 14px 4px; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
.bot-header { font-weight: 700; color: #1d4ed8; font-size: 11px; margin-bottom: 5px; }
.chat-input { display: flex; gap: 10px; padding: 14px 16px; border-top: 1px solid #e2e8f0; background: #fff; }
.chat-input input { flex: 1; padding: 10px 16px; border: 1.5px solid #cbd5e1; border-radius: 20px; outline: none; font-size: 13.5px; font-family: inherit; }
.chat-input input:focus { border-color: #2563eb; }
.chat-input button { padding: 10px 20px; background: #2563eb; color: #fff; border: none; border-radius: 20px; cursor: pointer; font-weight: 700; font-size: 13px; font-family: inherit; transition: background 0.2s; }
.chat-input button:hover { background: #1d4ed8; }
.chat-input button:disabled { background: #93c5fd; cursor: not-allowed; }
.ai-action-btn-link { display: inline-flex; align-items: center; gap: 4px; background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; padding: 3px 8px; border-radius: 6px; font-size: 12px; font-weight: 700; text-decoration: none; margin: 2px 0; }
.ai-action-btn-link:hover { background: #2563eb; color: #ffffff; }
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
.ai-cards-carousel {
    display: flex;
    gap: 12px;
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    padding: 4px 2px 8px;
    margin-top: 8px;
}
.ai-cards-carousel.single-card {
    display: block;
    overflow-x: visible;
    padding: 4px 0 2px;
}
.ai-cards-hint {
    font-size: 11.5px;
    color: #64748b;
    font-weight: 600;
    margin-top: 6px;
}
.ai-room-card {
    flex: 0 0 300px;
    scroll-snap-align: start;
    background: #172033;
    border-radius: 14px;
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.12);
    box-shadow: 0 8px 22px rgba(15, 23, 42, 0.28);
    color: #f8fafc;
}
.ai-cards-carousel.single-card .ai-room-card {
    width: 100%;
    max-width: 340px;
    flex: none;
}
.ai-room-card-img-wrap { position: relative; height: 150px; width: 100%; overflow: hidden; background: #0f172a; }
.ai-room-card-img-wrap img { width: 100%; height: 100%; object-fit: cover; display: block; }
.ai-room-card-ribbon { position: absolute; top: 8px; left: 8px; color: #ffffff; font-size: 10px; font-weight: 800; padding: 4px 9px; border-radius: 999px; box-shadow: 0 2px 8px rgba(0,0,0,0.35); }
.ai-room-card-status { position: absolute; top: 8px; right: 8px; background: rgba(236, 253, 245, 0.96); color: #065f46; font-size: 10px; font-weight: 700; padding: 4px 9px; border-radius: 999px; border: 1px solid #a7f3d0; }
.ai-room-card-status.soldout { background: rgba(254, 242, 242, 0.96); color: #991b1b; border-color: #fecaca; }
.ai-room-card-cat { position: absolute; bottom: 8px; left: 8px; background: rgba(15, 23, 42, 0.82); color: #f8fafc; font-size: 10.5px; font-weight: 700; padding: 3px 9px; border-radius: 7px; border: 1px solid rgba(255,255,255,0.16); }
.ai-room-card-body { padding: 12px 13px; }
.ai-room-card-voucher { display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 10.5px; font-weight: 700; background: rgba(30, 41, 59, 0.92); border: 1px dashed rgba(255,255,255,0.26); margin-bottom: 7px; }
.ai-room-card-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; margin-bottom: 5px; }
.ai-room-card-title { margin: 0; font-size: 14.5px; font-weight: 700; line-height: 1.3; color: #ffffff; font-family: Georgia, 'Times New Roman', serif; }
.ai-room-card-rating { display: flex; align-items: center; gap: 5px; flex-shrink: 0; }
.ai-room-card-rating-text { text-align: right; line-height: 1.15; }
.ai-room-card-rating-verdict { display: block; font-size: 10px; font-weight: 700; color: #f1f5f9; }
.ai-room-card-rating-count { display: block; font-size: 9px; color: #94a3b8; }
.ai-room-card-score { background: #2563eb; color: #ffffff; font-size: 11.5px; font-weight: 800; padding: 4px 6px; border-radius: 6px; min-width: 28px; text-align: center; }
.ai-room-card-loc { display: flex; align-items: center; gap: 5px; font-size: 11.5px; color: #cbd5e1; margin-bottom: 6px; }
.ai-room-card-perks { list-style: none; padding: 0; margin: 0 0 8px; display: flex; flex-direction: column; gap: 3px; }
.ai-room-card-perks li { display: flex; align-items: flex-start; gap: 5px; font-size: 11.5px; color: #cbd5e1; line-height: 1.35; }
.ai-room-card-urgency { background: rgba(234, 88, 12, 0.2); border-left: 3px solid #f97316; color: #fdba74; font-size: 10.5px; padding: 5px 8px; border-radius: 5px; margin-bottom: 9px; }
.ai-room-card-urgency.popular { background: rgba(30, 58, 138, 0.35); border-left-color: #3b82f6; color: #93c5fd; }
.ai-room-card-footer { border-top: 1px solid rgba(255,255,255,0.12); padding-top: 9px; display: flex; justify-content: space-between; align-items: flex-end; gap: 8px; }
.ai-room-card-old-price { display: block; font-size: 10.5px; color: #64748b; text-decoration: line-through; line-height: 1.2; }
.ai-room-card-price { font-size: 16.5px; font-weight: 800; color: #f87171; line-height: 1.2; }
.ai-room-card-price span { font-size: 11px; font-weight: 500; color: #94a3b8; }
.ai-room-card-tax { display: block; font-size: 9.5px; color: #64748b; margin-top: 2px; }
.ai-room-card-cta { display: inline-flex; align-items: center; gap: 4px; background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%); color: #ffffff !important; font-size: 12px; font-weight: 700; padding: 8px 13px; border-radius: 8px; text-decoration: none; white-space: nowrap; }
.ai-filter-select { width: 100%; box-sizing: border-box; padding: 6px 8px; font-size: 12px; border: 1px solid #cbd5e1; border-radius: 8px; background: #ffffff; color: #0f172a; outline: none; font-family: inherit; cursor: pointer; }
.ai-filter-select:focus { border-color: #2563eb; }
</style>
</head>
<body>
<div class="chat">
    <div class="chat-header">
        <h1>
            <img src="{{ asset('images/logo-ks3m-cropped.png') }}" alt="Logo" style="width: 44px; height: 44px; object-fit: contain; background: #ffffff; border-radius: 50%; padding: 3px; box-shadow: 0 2px 6px rgba(0,0,0,0.15);">
            Trợ Lý Ảo Khách Sạn 3 Miền
        </h1>
        <div style="display:flex; align-items:center; gap:8px;">
            <button type="button" id="ai-filter-toggle-btn" onclick="toggleAiFilterPanel()">🎛️ Bộ lọc</button>
            <button type="button" id="reset">🔄 Đoạn chat mới</button>
        </div>
    </div>
    <div id="ai-filter-panel" style="display: none; background: #f1f5f9; border-bottom: 1px solid #cbd5e1; padding: 12px 16px;">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
            <span style="font-size: 12px; font-weight: 700; color: #1e3a8a;">🎛️ BỘ LỌC TÌM PHÒNG CHÍNH XÁC</span>
            <button type="button" onclick="toggleAiFilterPanel(false)" style="background: none; border: none; color: #64748b; font-size: 12px; font-weight: 700; cursor: pointer;">Thu gọn ▲</button>
        </div>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
            <input type="text" id="ai-f-keyword" placeholder="🔍 Tên KS / từ khóa (tùy chọn)" style="grid-column: 1 / -1; width: 100%; box-sizing: border-box; padding: 7px 10px; font-size: 12px; border: 1px solid #cbd5e1; border-radius: 8px; background: #ffffff; color: #0f172a; outline: none; font-family: inherit;">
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
            <label style="display: flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 600; color: #334155; cursor: pointer;">
                <input type="checkbox" id="ai-f-available" checked style="accent-color: #2563eb;">
                <span>Chỉ phòng còn trống</span>
            </label>
        </div>
        <div style="display: flex; gap: 8px; margin-top: 9px;">
            <button type="button" onclick="applyAiFilters()" style="flex: 1; background: #2563eb; color: #ffffff; border: none; border-radius: 8px; padding: 8px 12px; font-size: 12.5px; font-weight: 700; cursor: pointer; font-family: inherit;">🔍 Áp dụng bộ lọc</button>
            <button type="button" onclick="resetAiFilters()" style="background: #ffffff; color: #475569; border: 1px solid #cbd5e1; border-radius: 8px; padding: 8px 12px; font-size: 12px; font-weight: 600; cursor: pointer; font-family: inherit;">↺ Đặt lại</button>
        </div>
    </div>
    <div id="messages">
        <div class="msg bot">
            <div class="bot-header" style="display: flex; align-items: center; gap: 8px;">
                <div style="width: 26px; height: 26px; background: #ffffff; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 1px 3px rgba(0,0,0,0.12); padding: 2px;">
                    <img src="{{ asset('images/logo-ks3m-cropped.png') }}" alt="Logo" style="width: 100%; height: 100%; object-fit: contain;">
                </div>
                <span>Trợ lý AI Khách Sạn</span>
            </div>
            Dạ, em xin chào quý khách! Rất vui được hỗ trợ quý khách. Quý khách có thể nhờ em tìm phòng (Cao cấp, Trung bình, Bình dân), đặt phòng hộ, tra cứu giờ nhận/trả phòng, kiểm tra ưu đãi hoặc hướng dẫn tạo tài khoản và đăng nhập ạ!
        </div>
    </div>
    <form id="chat-form" class="chat-input">
        <input id="input" type="text" placeholder="Nhập câu hỏi của quý khách..." maxlength="1000" autocomplete="off">
        <button id="send" type="submit" style="display: inline-flex; align-items: center; gap: 6px;">
            <svg style="width: 16px; height: 16px; fill: currentColor;" viewBox="0 0 24 24">
                <path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
            </svg>
            <span>Gửi</span>
        </button>
    </form>
</div>

<script>
const box = document.getElementById('messages');
const input = document.getElementById('input');
const btn = document.getElementById('send');
const token = document.querySelector('meta[name="csrf-token"]').content;

function formatAiReply(raw) {
    if (!raw) return '';
    let clean = raw.replace(/\*\*(.*?)\*\*/g, '$1');
    clean = clean.replace(/(?<!\*)\*(?!\*)(.*?)(?<!\*)\*(?!\*)/g, '$1');
    clean = clean.replace(/\*\*/g, '');
    clean = clean.replace(/#{1,6}\s?/g, '');
    clean = clean.replace(/(\/rooms\/(\d+))/g, '<a href="$1" target="_blank" class="ai-action-btn-link">🏨 Xem phòng $1 &rarr;</a>');
    clean = clean.replace(/(\/register)/g, '<a href="$1" class="ai-action-btn-link">📝 Đăng ký tài khoản</a>');
    clean = clean.replace(/(\/login)/g, '<a href="$1" class="ai-action-btn-link">🔑 Đăng nhập</a>');
    clean = clean.replace(/(\/my-bookings)/g, '<a href="$1" class="ai-action-btn-link">📋 Đặt chỗ của tôi</a>');
    
    // Chuyển đổi [BUTTON: Label | Action] thành nút bấm
    clean = clean.replace(/\[BUTTON:\s*([^\|\]]+)\s*\|\s*([^\]]+)\]/g, function(match, label, prompt) {
        return `<button type="button" class="ai-choice-btn" onclick="sendAiQuickPrompt('${prompt.trim().replace(/'/g, "\\'")}')">${label.trim()}</button>`;
    });

    // Chuyển đổi [TIME_PICKER: inTime | outTime] thành bộ chọn giờ nhận & trả phòng trực tiếp
    clean = clean.replace(/\[TIME_PICKER:\s*([^\|\]]+)\s*\|\s*([^\]]+)\]/g, function(match, curIn, curOut) {
        const uid = 'tp_' + Math.random().toString(36).slice(2, 8);
        const slots = [];
        for (let h = 6; h <= 23; h++) {
            const hh = String(h).padStart(2, '0');
            slots.push(hh + ':00', hh + ':30');
        }
        const buildOpts = (sel) => slots.map(s => `<option value="${s}" ${s === sel.trim() ? 'selected' : ''}>${s}</option>`).join('');
        return `
            <div style="background:#f8fafc;border:1px solid #cbd5e1;border-radius:10px;padding:8px 10px;margin:6px 0;">
                <div style="font-size:11.5px;font-weight:700;color:#1e3a8a;margin-bottom:6px;">⏰ Tùy chỉnh giờ nhận & trả phòng:</div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:6px;">
                    <div>
                        <label style="display:block;font-size:10.5px;color:#475569;font-weight:600;margin-bottom:2px;">Giờ nhận</label>
                        <select id="${uid}_in" style="width:100%;padding:5px 6px;border-radius:6px;border:1px solid #cbd5e1;font-size:12px;font-weight:600;">${buildOpts(curIn)}</select>
                    </div>
                    <div>
                        <label style="display:block;font-size:10.5px;color:#475569;font-weight:600;margin-bottom:2px;">Giờ trả</label>
                        <select id="${uid}_out" style="width:100%;padding:5px 6px;border-radius:6px;border:1px solid #cbd5e1;font-size:12px;font-weight:600;">${buildOpts(curOut)}</select>
                    </div>
                </div>
                <button type="button" onclick="applyChatTimePicker('${uid}')" style="width:100%;background:#1e3a8a;color:#fff;border:none;border-radius:6px;padding:6px 10px;font-size:12px;font-weight:700;cursor:pointer;">✓ Cập nhật giờ nhận / trả phòng</button>
            </div>
        `;
    });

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
            ? `<li><i class="fa-solid fa-door-open" style="color:#38bdf8;width:12px;text-align:center;"></i><span>Số phòng: <strong style="color:#f8fafc;">${escapeHtml(c.room_numbers_text)}</strong></span></li>`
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
                        <span><i class="fa-solid fa-ticket" style="margin-right:4px;"></i>${vTag}</span><span>•</span><span>${vBadge}</span>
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
                    <div class="ai-room-card-loc"><i class="fa-solid fa-location-dot" style="color:#60a5fa;width:12px;text-align:center;"></i><span>${escapeHtml(c.location || 'Việt Nam')} • Gần trung tâm</span></div>
                    <ul class="ai-room-card-perks">
                        <li><i class="fa-solid fa-bed" style="color:#60a5fa;width:12px;text-align:center;"></i><span>${escapeHtml(c.bed_type || '1 Giường Đôi Lớn')} • ${escapeHtml(c.size || '35 m²')}</span></li>
                        <li><span style="color:#34d399;">✓</span><span>${escapeHtml(c.view || 'Hướng nhìn đẹp')} • Miễn phí bữa sáng</span></li>
                        <li><span>👤</span><span>Tối đa ${escapeHtml(c.capacity ?? 2)} khách • Hủy miễn phí 24h</span></li>
                        ${roomNumbersHtml}
                    </ul>
                    ${urgencyHtml}
                    <div class="ai-room-card-footer">
                        <div>
                            <span class="ai-room-card-old-price">${escapeHtml(c.orig_price_formatted || '')}</span>
                            <div class="ai-room-card-price">${escapeHtml(c.price_formatted || '')} <span>/ đêm</span></div>
                            <span class="ai-room-card-tax">Đã bao gồm thuế & phí</span>
                        </div>
                        <a href="${roomUrl}" target="_blank" class="ai-room-card-cta">${isSoldOut ? 'Xem phòng' : 'Chọn phòng &rarr;'}</a>
                    </div>
                </div>
            </div>
        `;
    }).join('');

    const hintHtml = !isSingle ? `<div class="ai-cards-hint">👉 Lướt ngang để xem ${cards.length} thẻ phòng phù hợp</div>` : '';
    return `${hintHtml}<div class="ai-cards-carousel ${isSingle ? 'single-card' : ''}">${cardsHtml}</div>`;
}

window.sendAiQuickPrompt = function(promptText) {
    if (!promptText) return;
    input.value = promptText;
    document.getElementById('chat-form').dispatchEvent(new Event('submit', { cancelable: true }));
};

window.applyChatTimePicker = function(uid) {
    const inEl = document.getElementById(uid + '_in');
    const outEl = document.getElementById(uid + '_out');
    if (!inEl || !outEl) return;
    window.sendAiQuickPrompt(`Cập nhật giờ nhận phòng ${inEl.value}, giờ trả phòng ${outEl.value}`);
};

function addMsg(text, who, isRawHtml = false) {
    const div = document.createElement('div');
    div.className = 'msg ' + who;
    if (who === 'bot') {
        const header = document.createElement('div');
        header.className = 'bot-header';
        header.style.display = 'flex';
        header.style.alignItems = 'center';
        header.style.gap = '8px';
        header.innerHTML = '<div style="width: 26px; height: 26px; background: #ffffff; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 1px 3px rgba(0,0,0,0.12); padding: 2px;"><img src="{{ asset('images/logo-ks3m-cropped.png') }}" alt="Logo" style="width: 100%; height: 100%; object-fit: contain;"></div> <span>Trợ lý AI Khách Sạn</span>';
        div.appendChild(header);

        const body = document.createElement('div');
        if (isRawHtml) {
            body.innerHTML = formatAiReply(text);
        } else {
            body.textContent = text;
        }
        div.appendChild(body);
    } else {
        div.textContent = text;
    }
    box.appendChild(div);
    box.scrollTop = box.scrollHeight;
    return div;
}

async function postJson(url, body) {
    const res = await fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': token
        },
        body: JSON.stringify(body)
    });
    const data = await res.json().catch(() => ({}));
    return { status: res.status, data };
}

async function sendPayload(text, filters = null) {
    addMsg(text, 'user');
    btn.disabled = true;
    const waiting = addMsg('Em đang tìm và tổng hợp kết quả chuẩn xác nhất, quý khách đợi một chút nhé...', 'bot');
    const payload = { message: text };
    if (filters) {
        payload.filters = filters;
    }
    try {
        const { status, data } = await postJson('{{ route('chatbot.send') }}', payload);
        const bodyEl = waiting.querySelector('div:last-child') || waiting;
        if (status === 429) {
            bodyEl.innerHTML = 'Quý khách gửi tin nhắn hơi nhanh, vui lòng đợi vài giây rồi thử lại ạ.';
        } else if (status === 419) {
            bodyEl.innerHTML = 'Phiên làm việc đã hết hạn. Quý khách vui lòng tải lại trang (F5) nhé.';
        } else if (data.reply) {
            if (Array.isArray(data.cards) && data.cards.length > 0) {
                waiting.style.boxSizing = 'border-box';
                waiting.style.maxWidth = '95%';
                waiting.style.width = '100%';
            }
            bodyEl.innerHTML = formatAiReply(data.reply) + renderRoomCardsHtml(data.cards);
        } else {
            bodyEl.innerHTML = formatAiReply(data.message || 'Hệ thống trợ lý AI đang bận một chút, quý khách thử lại nhé.');
        }
    } catch (err) {
        const bodyEl = waiting.querySelector('div:last-child') || waiting;
        bodyEl.innerHTML = 'Không thể kết nối đến máy chủ. Quý khách vui lòng kiểm tra kết nối mạng nhé.';
    } finally {
        btn.disabled = false;
        input.focus();
        box.scrollTop = box.scrollHeight;
    }
}

window.toggleAiFilterPanel = function(forceOpen = null) {
    const panel = document.getElementById('ai-filter-panel');
    if (!panel) return;
    const shouldOpen = forceOpen !== null ? Boolean(forceOpen) : panel.style.display === 'none';
    panel.style.display = shouldOpen ? 'block' : 'none';
};

window.resetAiFilters = function() {
    ['ai-f-keyword', 'ai-f-location', 'ai-f-category', 'ai-f-price', 'ai-f-capacity', 'ai-f-voucher', 'ai-f-feature'].forEach(id => {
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
    sendPayload(summary, filters);
};

document.getElementById('chat-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const text = input.value.trim();
    if (!text) return;
    input.value = '';
    await sendPayload(text, null);
});

document.getElementById('reset').addEventListener('click', async () => {
    if (!confirm('Quý khách có muốn bắt đầu cuộc trò chuyện mới không?')) return;
    await postJson('{{ route('chatbot.reset') }}', {});
    box.innerHTML = '';
    addMsg('Dạ, cuộc trò chuyện đã được làm mới. Em có thể giúp gì cho quý khách về tìm phòng, đặt phòng hay giờ nhận/trả phòng ạ?', 'bot', true);
});
</script>
</body>
</html>
