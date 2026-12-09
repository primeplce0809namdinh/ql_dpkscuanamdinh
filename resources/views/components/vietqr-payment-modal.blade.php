@php
    $bookingData = session('booking_success_data');
    $defaultBankName = (string) config('services.sepay.bank_name', 'TPBank (Ngân hàng Tiên Phong)');
    $defaultAccNumber = (string) config('services.sepay.account_number', '1000 2046 759');
    $defaultAccName = (string) config('services.sepay.account_name', 'LE MINH TUNG');
    $qrBankCode = preg_replace('/[^0-9A-Za-z]/', '', (string) config('services.sepay.bank_code', '970423'));
    $qrAccNo = preg_replace('/\s+/', '', $defaultAccNumber);
    $qrAccName = trim($defaultAccName);
    $vietQrStatusBaseUrl = url('/payments/vietqr');
    $vietQrService = app(\App\Services\VietQrPaymentService::class);
    $initialQrImage = $bookingData['qr_image'] ?? (
        ! empty($bookingData['reservation_id'])
            ? $vietQrService->buildQrImageUrl((int) $bookingData['reservation_id'], (float) ($bookingData['pay_amount'] ?? 0))
            : asset('images/vietqr-payment.jpg')
    );
@endphp

<!-- VIETQR PAYMENT MODAL (ĐỒNG BỘ SÁNG/TỐI + TỰ ĐỘNG KIỂM TRA CHUYỂN KHOẢN THẬT) -->
<div id="vietqr-payment-modal" data-reservation-id="{{ $bookingData['reservation_id'] ?? '' }}" style="{{ $bookingData ? 'display: flex;' : 'display: none;' }} position: fixed; inset: 0; background: rgba(15, 23, 42, 0.82); backdrop-filter: blur(8px); z-index: 999999; align-items: center; justify-content: center; padding: 16px; overflow-y: auto;">
    <div class="ks3m-qr-card">
        <!-- Header Modal -->
        <div class="ks3m-qr-header">
            <div style="display: flex; align-items: center; gap: 10px;">
                <span style="font-size: 28px;">🎉</span>
                <div>
                    <h3 style="margin: 0; font-size: 19px; font-weight: 800; font-family: 'Playfair Display', serif; letter-spacing: -0.3px;">
                        Đặt Phòng Thành Công!
                    </h3>
                    <p style="margin: 2px 0 0 0; font-size: 12.5px; opacity: 0.92;">
                        Mã đơn: <strong id="modal-res-id" style="color: #fef08a;">#{{ $bookingData['reservation_id'] ?? '' }}</strong> &bull; Quét mã VietQR bên dưới để thanh toán/đặt cọc
                    </p>
                </div>
            </div>
            <button type="button" onclick="closePaymentModal()" class="ks3m-qr-header-close" title="Đóng">
                ✕
            </button>
        </div>

        <!-- Body Modal -->
        <div class="ks3m-qr-body">
            <!-- Cột trái: Mã QR VietQR Động theo đơn -->
            <div class="ks3m-qr-box">
                <img id="modal-qr-img"
                    src="{{ $initialQrImage }}"
                    data-fallback="{{ asset('images/vietqr-payment.jpg') }}"
                    alt="Mã thanh toán VietQR TPBank"
                    style="width: 100%; max-width: 260px; height: auto; border-radius: 12px; box-shadow: 0 4px 14px rgba(0,0,0,0.08); display: block; margin: 0 auto;"
                    onerror="if (this.dataset.fallback && this.src !== this.dataset.fallback) { this.src = this.dataset.fallback; }">

                <div class="ks3m-qr-badge">
                    <span>⚡</span>
                    <span>Quét bằng mọi App Ngân hàng &amp; Ví điện tử</span>
                </div>
            </div>

            <!-- Cột phải: Thông tin chuyển khoản & Trạng thái đối soát thực tế -->
            <div>
                <div style="margin-bottom: 14px;">
                    <span class="ks3m-qr-label-muted">Số tiền thanh toán:</span>
                    <div class="ks3m-qr-amount">
                        <span id="modal-pay-amount">{{ number_format($bookingData['pay_amount'] ?? 0, 0, ',', '.') }}</span>đ
                    </div>
                    <div class="ks3m-qr-room-meta">
                        Phòng số: <strong id="modal-room-number">{{ $bookingData['room_number'] ?? '' }}</strong> &bull; <span id="modal-room-name">{{ $bookingData['room_name'] ?? '' }}</span>
                    </div>
                    @if(!empty($bookingData['discount_amount']) && $bookingData['discount_amount'] > 0)
                        <div class="ks3m-qr-discount-pill">
                            🎟️ Đã áp dụng mã {{ $bookingData['promo_code'] ?? '' }}: -{{ number_format($bookingData['discount_amount'], 0, ',', '.') }}đ
                        </div>
                    @endif
                </div>

                <div style="display: flex; flex-direction: column; gap: 8px; font-size: 12.5px;">
                    <!-- Ngân hàng -->
                    <div class="ks3m-qr-info-row">
                        <div>
                            <div class="ks3m-qr-field-label">Ngân hàng thụ hưởng</div>
                            <strong id="modal-bank-name" class="ks3m-qr-field-val">{{ $bookingData['bank_name'] ?? $defaultBankName }}</strong>
                        </div>
                        <button type="button" onclick="copyToClipboard('TPBank', this)" class="ks3m-qr-copy-btn">
                            Sao chép
                        </button>
                    </div>

                    <!-- Số tài khoản -->
                    <div class="ks3m-qr-info-row">
                        <div>
                            <div class="ks3m-qr-field-label">Số tài khoản</div>
                            <strong id="modal-acc-number" class="ks3m-qr-acc-val">{{ $bookingData['account_number'] ?? $defaultAccNumber }}</strong>
                        </div>
                        <button type="button" onclick="copyToClipboard(document.getElementById('modal-acc-number').textContent.replace(/\s+/g, ''), this)" class="ks3m-qr-copy-btn">
                            Sao chép
                        </button>
                    </div>

                    <!-- Chủ tài khoản -->
                    <div class="ks3m-qr-info-row">
                        <div>
                            <div class="ks3m-qr-field-label">Chủ tài khoản</div>
                            <strong id="modal-acc-name" class="ks3m-qr-field-val" style="text-transform: uppercase;">{{ $bookingData['account_name'] ?? $defaultAccName }}</strong>
                        </div>
                        <span class="ks3m-qr-verified">✓ Đã xác thực</span>
                    </div>

                    <!-- Nội dung chuyển khoản -->
                    <div class="ks3m-qr-memo-row">
                        <div>
                            <div class="ks3m-qr-memo-label">Nội dung chuyển khoản (bắt buộc)</div>
                            <strong id="modal-transfer-content" class="ks3m-qr-memo-val">{{ $bookingData['transfer_content'] ?? 'DPKS1' }}</strong>
                        </div>
                        <button type="button" onclick="copyToClipboard(document.getElementById('modal-transfer-content').textContent.trim(), this)" class="ks3m-qr-memo-copy-btn">
                            Sao chép
                        </button>
                    </div>
                </div>

                <!-- Thanh trạng thái kiểm tra giao dịch thực tế -->
                <div id="vietqr-live-status-box" class="ks3m-qr-live-box">
                    <span id="vietqr-live-status-text">⏳ Đang chờ nhận chuyển khoản thật từ ngân hàng...</span>
                    <button type="button" id="vietqr-check-now-btn" onclick="checkVietQrPaymentStatus(true)" class="ks3m-qr-refresh-btn">
                        🔄 Kiểm tra
                    </button>
                </div>
            </div>
        </div>

        <!-- Footer Modal -->
        <div class="ks3m-qr-footer">
            <div class="ks3m-qr-footer-note">
                <span>🛡️</span>
                <span>Tự động xác nhận ngay khi tiền thật vào tài khoản (hoặc lễ tân đối soát).</span>
            </div>
            <div style="display: flex; gap: 8px;">
                <button type="button" onclick="closePaymentModal()" class="ks3m-qr-btn-secondary">
                    Đóng
                </button>
                <button type="button" id="vietqr-confirm-paid-btn" onclick="confirmPaid()" class="ks3m-qr-btn-primary">
                    ✅ Tôi đã chuyển khoản xong
                </button>
            </div>
        </div>
    </div>
</div>

<!-- TOAST THÔNG BÁO XÁC NHẬN THANH TOÁN -->
<div id="payment-toast-container" style="display: none; position: fixed; top: 28px; left: 50%; transform: translateX(-50%); z-index: 9999999; width: 92%; max-width: 560px; pointer-events: none;">
    <div id="payment-toast" class="ks3m-toast-card">
        <div id="payment-toast-top-stripe" style="height: 6px; background: linear-gradient(90deg, #10b981 0%, #059669 40%, #eab308 100%);"></div>

        <div style="padding: 22px 24px;">
            <div style="display: flex; align-items: flex-start; gap: 16px;">
                <div id="payment-toast-icon" class="ks3m-toast-icon">
                    🎉
                </div>

                <div style="flex: 1; min-width: 0;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                            <span id="payment-toast-badge" class="ks3m-toast-badge">Thành công</span>
                            <h4 id="payment-toast-title" class="ks3m-toast-title">
                                THANH TOÁN THÀNH CÔNG!
                            </h4>
                        </div>
                        <button type="button" onclick="closePaymentToast()" class="ks3m-toast-close" title="Đóng thông báo">
                            ✕
                        </button>
                    </div>

                    <p id="payment-toast-message" class="ks3m-toast-msg">
                        🎉 Cảm ơn quý khách! Giao dịch chuyển khoản của bạn đã được xác nhận thành công.
                    </p>

                    <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                        <a href="{{ auth()->check() ? route('my.bookings') : route('login') }}" class="ks3m-toast-cta">
                            <span>📋</span>
                            <span>{{ auth()->check() ? 'Xem Đặt chỗ của tôi' : 'Đăng nhập tra cứu đơn' }}</span>
                        </a>

                        <button type="button" onclick="closePaymentToast()" class="ks3m-toast-dismiss">
                            Đã hiểu
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="ks3m-toast-progress-wrap">
            <div id="payment-toast-progress-bar" style="background: #10b981; height: 100%; width: 100%; transition: width 9s linear;"></div>
        </div>
    </div>
</div>

<style>
.ks3m-qr-card {
    background: #ffffff;
    color: #0f172a;
    border-radius: 20px;
    max-width: 700px;
    width: 100%;
    box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3);
    overflow: hidden;
    animation: popInModal 0.35s cubic-bezier(0.16, 1, 0.3, 1);
    margin: auto;
    border: 1px solid rgba(226, 232, 240, 0.85);
    transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease, box-shadow 0.3s ease;
}
.ks3m-qr-header {
    background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
    color: #ffffff;
    padding: 20px 24px;
    position: relative;
}
.ks3m-qr-header-close {
    position: absolute;
    top: 16px;
    right: 16px;
    background: rgba(255, 255, 255, 0.2);
    border: none;
    color: #fff;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    font-size: 18px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: 0.2s;
}
.ks3m-qr-header-close:hover {
    background: rgba(255, 255, 255, 0.35);
}
.ks3m-qr-body {
    padding: 24px;
    display: grid;
    grid-template-columns: 1fr 1.25fr;
    gap: 24px;
    align-items: center;
}
.ks3m-qr-box {
    text-align: center;
    background: #f8fafc;
    border: 1.5px dashed #cbd5e1;
    border-radius: 16px;
    padding: 14px;
    position: relative;
    transition: background-color 0.3s ease, border-color 0.3s ease;
}
.ks3m-qr-badge {
    margin-top: 10px;
    font-size: 11.5px;
    font-weight: 700;
    color: #1e40af;
    background: #eff6ff;
    padding: 4px 10px;
    border-radius: 20px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
.ks3m-qr-label-muted {
    font-size: 12px;
    color: #64748b;
    font-weight: 600;
    text-transform: uppercase;
}
.ks3m-qr-amount {
    font-size: 24px;
    font-weight: 800;
    color: #dc2626;
    font-family: 'Montserrat', sans-serif;
}
.ks3m-qr-room-meta {
    font-size: 12px;
    color: #15803d;
    font-weight: 600;
    margin-top: 1px;
}
.ks3m-qr-discount-pill {
    font-size: 11.5px;
    color: #047857;
    font-weight: 700;
    margin-top: 4px;
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    display: inline-block;
    padding: 2px 8px;
    border-radius: 6px;
}
.ks3m-qr-info-row {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 8px 12px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: background-color 0.3s ease, border-color 0.3s ease;
}
.ks3m-qr-field-label {
    font-size: 11px;
    color: #64748b;
}
.ks3m-qr-field-val {
    color: #1e293b;
}
.ks3m-qr-acc-val {
    color: #1e3a8a;
    font-size: 14px;
    font-family: monospace;
    letter-spacing: 0.5px;
}
.ks3m-qr-verified {
    color: #16a34a;
    font-size: 11px;
    font-weight: 700;
}
.ks3m-qr-copy-btn {
    background: #eff6ff;
    color: #1e40af;
    border: 1px solid #bfdbfe;
    font-size: 11px;
    font-weight: 600;
    padding: 3px 8px;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.2s;
}
.ks3m-qr-memo-row {
    background: #fffbeb;
    border: 1.5px solid #fde68a;
    border-radius: 8px;
    padding: 8px 12px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: background-color 0.3s ease, border-color 0.3s ease;
}
.ks3m-qr-memo-label {
    font-size: 11px;
    color: #92400e;
}
.ks3m-qr-memo-val {
    color: #b45309;
    font-size: 13.5px;
    font-family: monospace;
}
.ks3m-qr-memo-copy-btn {
    background: #fef3c7;
    color: #b45309;
    border: 1px solid #fcd34d;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 8px;
    border-radius: 6px;
    cursor: pointer;
}
.ks3m-qr-live-box {
    margin-top: 10px;
    padding: 8px 12px;
    border-radius: 10px;
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    color: #1e40af;
    font-size: 12px;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    transition: 0.25s;
}
.ks3m-qr-live-box.is-paid {
    background: #ecfdf5 !important;
    border-color: #6ee7b7 !important;
    color: #047857 !important;
}
.ks3m-qr-refresh-btn {
    background: #ffffff;
    color: #1e3a8a;
    border: 1px solid #bfdbfe;
    font-size: 11px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 8px;
    cursor: pointer;
    white-space: nowrap;
}
.ks3m-qr-footer {
    background: #f8fafc;
    border-top: 1px solid #e2e8f0;
    padding: 14px 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    transition: background-color 0.3s ease, border-color 0.3s ease;
}
.ks3m-qr-footer-note {
    font-size: 12px;
    color: #64748b;
    display: flex;
    align-items: center;
    gap: 6px;
}
.ks3m-qr-btn-secondary {
    padding: 8px 16px;
    background: #ffffff;
    color: #475569;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s;
}
.ks3m-qr-btn-primary {
    padding: 8px 20px;
    background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
    color: #ffffff;
    border: none;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(30, 58, 138, 0.25);
    transition: 0.2s;
}
.ks3m-qr-btn-primary:disabled {
    opacity: 0.7;
    cursor: wait;
}

/* TOAST CLASSES */
.ks3m-toast-card {
    pointer-events: auto;
    background: #ffffff;
    border-radius: 18px;
    box-shadow: 0 25px 70px rgba(15, 23, 42, 0.25), 0 0 0 1px rgba(16, 185, 129, 0.25);
    overflow: hidden;
    font-family: 'Montserrat', sans-serif;
}
.ks3m-toast-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: #ecfdf5;
    border: 2.5px solid #a7f3d0;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 26px;
    box-shadow: 0 6px 16px rgba(16, 185, 129, 0.25);
}
.ks3m-toast-badge {
    background: #dcfce7;
    color: #166534;
    font-size: 11px;
    font-weight: 800;
    padding: 3px 8px;
    border-radius: 20px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.ks3m-toast-title {
    margin: 0;
    font-size: 17px;
    font-weight: 700;
    color: #065f46;
}
.ks3m-toast-close {
    background: none;
    border: none;
    color: #94a3b8;
    cursor: pointer;
    font-size: 20px;
    line-height: 1;
    padding: 4px;
    border-radius: 6px;
    transition: 0.2s;
}
.ks3m-toast-msg {
    margin: 0 0 16px 0;
    font-size: 14.5px;
    color: #1e293b;
    line-height: 1.6;
    font-weight: 500;
}
.ks3m-toast-cta {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(135deg, #1e3a8a 0%, #172554 100%);
    color: #ffffff;
    font-size: 13.5px;
    font-weight: 600;
    padding: 9px 18px;
    border-radius: 8px;
    text-decoration: none;
    transition: 0.25s;
    box-shadow: 0 4px 14px rgba(30, 58, 138, 0.25);
}
.ks3m-toast-dismiss {
    background: #f8fafc;
    color: #475569;
    font-size: 13.5px;
    font-weight: 600;
    padding: 9px 16px;
    border-radius: 8px;
    border: 1.5px solid #e2e8f0;
    cursor: pointer;
    transition: 0.2s;
}
.ks3m-toast-progress-wrap {
    background: #f1f5f9;
    height: 3px;
    width: 100%;
    overflow: hidden;
}

/* ĐỒNG BỘ CHẾ ĐỘ NỀN TỐI (DARK MODE SYNC TRÊN MỌI TRANG) */
html.ks3m-site-dark .ks3m-qr-card,
html.ks3m-portal-dark .ks3m-qr-card,
body.room-dark-active .ks3m-qr-card,
html.dark .ks3m-qr-card {
    background: #0f172a !important;
    color: #f1f5f9 !important;
    border-color: rgba(148, 163, 184, 0.24) !important;
    box-shadow: 0 28px 70px rgba(0, 0, 0, 0.72) !important;
}
html.ks3m-site-dark .ks3m-qr-header,
html.ks3m-portal-dark .ks3m-qr-header,
body.room-dark-active .ks3m-qr-header,
html.dark .ks3m-qr-header {
    background: linear-gradient(135deg, #0b1936 0%, #1d4ed8 100%) !important;
    border-bottom: 1px solid rgba(147, 197, 253, 0.2);
}
html.ks3m-site-dark .ks3m-qr-box,
html.ks3m-portal-dark .ks3m-qr-box,
body.room-dark-active .ks3m-qr-box,
html.dark .ks3m-qr-box {
    background: #17233b !important;
    border-color: rgba(148, 163, 184, 0.3) !important;
}
html.ks3m-site-dark .ks3m-qr-badge,
html.ks3m-portal-dark .ks3m-qr-badge,
body.room-dark-active .ks3m-qr-badge,
html.dark .ks3m-qr-badge {
    background: rgba(37, 99, 235, 0.25) !important;
    color: #bfdbfe !important;
}
html.ks3m-site-dark .ks3m-qr-label-muted,
html.ks3m-portal-dark .ks3m-qr-label-muted,
body.room-dark-active .ks3m-qr-label-muted,
html.dark .ks3m-qr-label-muted,
html.ks3m-site-dark .ks3m-qr-field-label,
html.ks3m-portal-dark .ks3m-qr-field-label,
body.room-dark-active .ks3m-qr-field-label,
html.dark .ks3m-qr-field-label,
html.ks3m-site-dark .ks3m-qr-footer-note,
html.ks3m-portal-dark .ks3m-qr-footer-note,
body.room-dark-active .ks3m-qr-footer-note,
html.dark .ks3m-qr-footer-note {
    color: #94a3b8 !important;
}
html.ks3m-site-dark .ks3m-qr-amount,
html.ks3m-portal-dark .ks3m-qr-amount,
body.room-dark-active .ks3m-qr-amount,
html.dark .ks3m-qr-amount {
    color: #f87171 !important;
}
html.ks3m-site-dark .ks3m-qr-room-meta,
html.ks3m-portal-dark .ks3m-qr-room-meta,
body.room-dark-active .ks3m-qr-room-meta,
html.dark .ks3m-qr-room-meta,
html.ks3m-site-dark .ks3m-qr-verified,
html.ks3m-portal-dark .ks3m-qr-verified,
body.room-dark-active .ks3m-qr-verified,
html.dark .ks3m-qr-verified {
    color: #34d399 !important;
}
html.ks3m-site-dark .ks3m-qr-discount-pill,
html.ks3m-portal-dark .ks3m-qr-discount-pill,
body.room-dark-active .ks3m-qr-discount-pill,
html.dark .ks3m-qr-discount-pill {
    background: rgba(16, 185, 129, 0.16) !important;
    border-color: rgba(52, 211, 153, 0.4) !important;
    color: #6ee7b7 !important;
}
html.ks3m-site-dark .ks3m-qr-info-row,
html.ks3m-portal-dark .ks3m-qr-info-row,
body.room-dark-active .ks3m-qr-info-row,
html.dark .ks3m-qr-info-row {
    background: rgba(30, 41, 59, 0.86) !important;
    border-color: rgba(148, 163, 184, 0.22) !important;
}
html.ks3m-site-dark .ks3m-qr-field-val,
html.ks3m-portal-dark .ks3m-qr-field-val,
body.room-dark-active .ks3m-qr-field-val,
html.dark .ks3m-qr-field-val {
    color: #f8fafc !important;
}
html.ks3m-site-dark .ks3m-qr-acc-val,
html.ks3m-portal-dark .ks3m-qr-acc-val,
body.room-dark-active .ks3m-qr-acc-val,
html.dark .ks3m-qr-acc-val {
    color: #93c5fd !important;
}
html.ks3m-site-dark .ks3m-qr-copy-btn,
html.ks3m-portal-dark .ks3m-qr-copy-btn,
body.room-dark-active .ks3m-qr-copy-btn,
html.dark .ks3m-qr-copy-btn {
    background: rgba(37, 99, 235, 0.22) !important;
    color: #93c5fd !important;
    border-color: rgba(96, 165, 250, 0.4) !important;
}
html.ks3m-site-dark .ks3m-qr-memo-row,
html.ks3m-portal-dark .ks3m-qr-memo-row,
body.room-dark-active .ks3m-qr-memo-row,
html.dark .ks3m-qr-memo-row {
    background: rgba(120, 53, 15, 0.28) !important;
    border-color: rgba(251, 191, 36, 0.42) !important;
}
html.ks3m-site-dark .ks3m-qr-memo-label,
html.ks3m-portal-dark .ks3m-qr-memo-label,
body.room-dark-active .ks3m-qr-memo-label,
html.dark .ks3m-qr-memo-label {
    color: #fde68a !important;
}
html.ks3m-site-dark .ks3m-qr-memo-val,
html.ks3m-portal-dark .ks3m-qr-memo-val,
body.room-dark-active .ks3m-qr-memo-val,
html.dark .ks3m-qr-memo-val {
    color: #fbbf24 !important;
}
html.ks3m-site-dark .ks3m-qr-memo-copy-btn,
html.ks3m-portal-dark .ks3m-qr-memo-copy-btn,
body.room-dark-active .ks3m-qr-memo-copy-btn,
html.dark .ks3m-qr-memo-copy-btn {
    background: rgba(245, 158, 11, 0.22) !important;
    color: #fcd34d !important;
    border-color: rgba(251, 191, 36, 0.45) !important;
}
html.ks3m-site-dark .ks3m-qr-live-box,
html.ks3m-portal-dark .ks3m-qr-live-box,
body.room-dark-active .ks3m-qr-live-box,
html.dark .ks3m-qr-live-box {
    background: rgba(30, 58, 138, 0.3) !important;
    border-color: rgba(96, 165, 250, 0.4) !important;
    color: #bfdbfe !important;
}
html.ks3m-site-dark .ks3m-qr-live-box.is-paid,
html.ks3m-portal-dark .ks3m-qr-live-box.is-paid,
body.room-dark-active .ks3m-qr-live-box.is-paid,
html.dark .ks3m-qr-live-box.is-paid {
    background: rgba(6, 78, 59, 0.4) !important;
    border-color: rgba(52, 211, 153, 0.5) !important;
    color: #6ee7b7 !important;
}
html.ks3m-site-dark .ks3m-qr-refresh-btn,
html.ks3m-portal-dark .ks3m-qr-refresh-btn,
body.room-dark-active .ks3m-qr-refresh-btn,
html.dark .ks3m-qr-refresh-btn {
    background: rgba(15, 23, 42, 0.85) !important;
    color: #93c5fd !important;
    border-color: rgba(96, 165, 250, 0.4) !important;
}
html.ks3m-site-dark .ks3m-qr-footer,
html.ks3m-portal-dark .ks3m-qr-footer,
body.room-dark-active .ks3m-qr-footer,
html.dark .ks3m-qr-footer {
    background: #131f38 !important;
    border-top-color: rgba(148, 163, 184, 0.2) !important;
}
html.ks3m-site-dark .ks3m-qr-btn-secondary,
html.ks3m-portal-dark .ks3m-qr-btn-secondary,
body.room-dark-active .ks3m-qr-btn-secondary,
html.dark .ks3m-qr-btn-secondary {
    background: #1e293b !important;
    color: #e2e8f0 !important;
    border-color: rgba(148, 163, 184, 0.35) !important;
}
html.ks3m-site-dark .ks3m-toast-card,
html.ks3m-portal-dark .ks3m-toast-card,
body.room-dark-active .ks3m-toast-card,
html.dark .ks3m-toast-card {
    background: #0f172a !important;
    box-shadow: 0 25px 70px rgba(0, 0, 0, 0.65), 0 0 0 1px rgba(52, 211, 153, 0.35) !important;
}
html.ks3m-site-dark .ks3m-toast-icon,
html.ks3m-portal-dark .ks3m-toast-icon,
body.room-dark-active .ks3m-toast-icon,
html.dark .ks3m-toast-icon {
    background: rgba(16, 185, 129, 0.16) !important;
    border-color: rgba(52, 211, 153, 0.45) !important;
}
html.ks3m-site-dark .ks3m-toast-badge,
html.ks3m-portal-dark .ks3m-toast-badge,
body.room-dark-active .ks3m-toast-badge,
html.dark .ks3m-toast-badge {
    background: rgba(16, 185, 129, 0.2) !important;
    color: #6ee7b7 !important;
}
html.ks3m-site-dark .ks3m-toast-title,
html.ks3m-portal-dark .ks3m-toast-title,
body.room-dark-active .ks3m-toast-title,
html.dark .ks3m-toast-title {
    color: #6ee7b7 !important;
}
html.ks3m-site-dark .ks3m-toast-msg,
html.ks3m-portal-dark .ks3m-toast-msg,
body.room-dark-active .ks3m-toast-msg,
html.dark .ks3m-toast-msg {
    color: #e2e8f0 !important;
}
html.ks3m-site-dark .ks3m-toast-dismiss,
html.ks3m-portal-dark .ks3m-toast-dismiss,
body.room-dark-active .ks3m-toast-dismiss,
html.dark .ks3m-toast-dismiss {
    background: #1e293b !important;
    color: #cbd5e1 !important;
    border-color: rgba(148, 163, 184, 0.3) !important;
}
html.ks3m-site-dark .ks3m-toast-progress-wrap,
html.ks3m-portal-dark .ks3m-toast-progress-wrap,
body.room-dark-active .ks3m-toast-progress-wrap,
html.dark .ks3m-toast-progress-wrap {
    background: #1e293b !important;
}

@keyframes popInModal {
    from { opacity: 0; transform: scale(0.92); }
    to { opacity: 1; transform: scale(1); }
}
@keyframes toastSlideDown {
    from {
        opacity: 0;
        transform: translateY(-50px) scale(0.94);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}
@keyframes toastFadeOut {
    from {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
    to {
        opacity: 0;
        transform: translateY(-40px) scale(0.94);
    }
}
@media (max-width: 640px) {
    .ks3m-qr-body {
        grid-template-columns: 1fr !important;
    }
}
</style>

<script>
window.vietQrPollInterval = null;
window.vietQrActiveReservationId = "{{ $bookingData['reservation_id'] ?? '' }}";
window.vietQrPollCompleted = false;

function buildDynamicVietQrUrl(reservationId, amount) {
    const bankCode = @json($qrBankCode);
    const accNo = @json($qrAccNo);
    const accName = @json($qrAccName);
    const memo = 'DPKS' + String(reservationId || '').trim();
    const numericAmount = Math.max(0, Math.round(Number(amount || 0)));

    return `https://img.vietqr.io/image/${encodeURIComponent(bankCode)}-${encodeURIComponent(accNo)}-compact2.jpg?amount=${numericAmount}&addInfo=${encodeURIComponent(memo)}&accountName=${encodeURIComponent(accName)}`;
}

function stopVietQrPolling() {
    if (window.vietQrPollInterval) {
        clearInterval(window.vietQrPollInterval);
        window.vietQrPollInterval = null;
    }
}

function startVietQrPolling(reservationId) {
    stopVietQrPolling();
    if (!reservationId) return;
    window.vietQrPollCompleted = false;

    checkVietQrPaymentStatus(false);
    window.vietQrPollInterval = setInterval(() => {
        const modal = document.getElementById('vietqr-payment-modal');
        if (!modal || modal.style.display === 'none' || window.vietQrPollCompleted) {
            stopVietQrPolling();
            return;
        }
        checkVietQrPaymentStatus(false);
    }, 4500);
}

async function checkVietQrPaymentStatus(isManualClick) {
    const resId = window.vietQrActiveReservationId || (document.getElementById('modal-res-id')?.textContent.replace('#', '').trim() || '');
    if (!resId) return false;

    const statusBox = document.getElementById('vietqr-live-status-box');
    const statusText = document.getElementById('vietqr-live-status-text');
    const checkBtn = document.getElementById('vietqr-check-now-btn');

    if (isManualClick && checkBtn) {
        checkBtn.disabled = true;
        checkBtn.textContent = '⏳ Đang kiểm tra...';
    }

    try {
        const statusUrl = @json($vietQrStatusBaseUrl) + '/' + encodeURIComponent(resId) + '/status?sync=1';
        const resp = await fetch(statusUrl, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        if (!resp.ok) {
            return false;
        }

        const data = await resp.json();
        if (data.paid) {
            window.vietQrPollCompleted = true;
            stopVietQrPolling();

            if (statusBox) statusBox.classList.add('is-paid');
            if (statusText) {
                const refTxt = data.latest_reference ? ` (${data.latest_reference})` : '';
                statusText.textContent = '✅ Đã nhận được chuyển khoản thật!' + refTxt;
            }

            closePaymentModal();
            showPaymentToast(
                resId,
                true,
                '🎉 Hệ thống đã nhận được ' + new Intl.NumberFormat('vi-VN').format(data.paid_amount || 0) + 'đ cho đơn #' + resId + (data.latest_reference ? ' (Mã GD: ' + data.latest_reference + ')' : '') + '. Phòng của bạn đã được xác nhận!'
            );

            if (window.location.pathname.indexOf('/my-bookings') !== -1) {
                setTimeout(() => window.location.reload(), 1600);
            }
            return true;
        }

        if (isManualClick && statusText) {
            statusText.textContent = data.sepay_api_enabled
                ? '⏳ Chưa thấy giao dịch mới cho mã DPKS' + resId + '. Vui lòng thử lại sau vài giây.'
                : '⏳ Đang chờ Webhook / SePay xác nhận tiền vào tài khoản...';
        }
    } catch (e) {
        // Bỏ qua lỗi mạng tạm thời khi polling
    } finally {
        if (isManualClick && checkBtn) {
            checkBtn.disabled = false;
            checkBtn.textContent = '🔄 Kiểm tra';
        }
    }

    return false;
}

function closePaymentModal() {
    const modal = document.getElementById('vietqr-payment-modal');
    if (modal) modal.style.display = 'none';
    stopVietQrPolling();
}

function openPaymentModal(data) {
    const modal = document.getElementById('vietqr-payment-modal');
    if (!modal) return;

    const statusBox = document.getElementById('vietqr-live-status-box');
    const statusText = document.getElementById('vietqr-live-status-text');
    if (statusBox) statusBox.classList.remove('is-paid');
    if (statusText) statusText.textContent = '⏳ Đang chờ nhận chuyển khoản thật từ ngân hàng...';

    if (data) {
        if (data.reservation_id) {
            window.vietQrActiveReservationId = String(data.reservation_id);
            document.getElementById('modal-res-id').textContent = '#' + data.reservation_id;
        }
        if (data.pay_amount !== undefined) {
            document.getElementById('modal-pay-amount').textContent = new Intl.NumberFormat('vi-VN').format(data.pay_amount);
        }
        if (data.room_number) document.getElementById('modal-room-number').textContent = data.room_number;
        if (data.room_name) document.getElementById('modal-room-name').textContent = data.room_name;
        if (data.transfer_content) {
            document.getElementById('modal-transfer-content').textContent = data.transfer_content;
        } else if (data.reservation_id) {
            document.getElementById('modal-transfer-content').textContent = 'DPKS' + data.reservation_id;
        }

        const qrImg = document.getElementById('modal-qr-img');
        if (qrImg) {
            qrImg.src = data.qr_image || buildDynamicVietQrUrl(data.reservation_id, data.pay_amount);
        }
    }

    modal.style.display = 'flex';
    startVietQrPolling(window.vietQrActiveReservationId);
}

function copyToClipboard(text, btn) {
    if (!navigator.clipboard) {
        const textarea = document.createElement('textarea');
        textarea.value = text;
        document.body.appendChild(textarea);
        textarea.select();
        document.execCommand('copy');
        document.body.removeChild(textarea);
    } else {
        navigator.clipboard.writeText(text);
    }

    const origText = btn.textContent;
    btn.textContent = '✓ Đã chép!';
    btn.style.background = '#dcfce7';
    btn.style.color = '#15803d';
    btn.style.borderColor = '#86efac';

    setTimeout(() => {
        btn.textContent = origText;
        btn.style.background = '';
        btn.style.color = '';
        btn.style.borderColor = '';
    }, 1500);
}

async function confirmPaid() {
    const resIdEl = document.getElementById('modal-res-id');
    const resId = window.vietQrActiveReservationId || (resIdEl ? resIdEl.textContent.replace('#', '').trim() : '');
    const btn = document.getElementById('vietqr-confirm-paid-btn');

    if (btn) {
        btn.disabled = true;
        btn.textContent = '⏳ Đang đối soát...';
    }

    let isConfirmedPaid = false;
    let customMessage = null;

    @auth
    try {
        const response = await fetch('{{ route("my.bookings.confirm-payment-notification") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ reservation_id: resId })
        });
        if (response.ok) {
            const payload = await response.json();
            isConfirmedPaid = Boolean(payload.paid);
            customMessage = payload.message || null;
        }
    } catch (e) {}
    @endauth

    if (btn) {
        btn.disabled = false;
        btn.textContent = '✅ Tôi đã chuyển khoản xong';
    }

    closePaymentModal();
    showPaymentToast(resId, isConfirmedPaid, customMessage);

    if (isConfirmedPaid && window.location.pathname.indexOf('/my-bookings') !== -1) {
        setTimeout(() => window.location.reload(), 1600);
    }
}

function showPaymentToast(resId, isVerifiedPaid = false, customMsg = null) {
    const container = document.getElementById('payment-toast-container');
    const toast = document.getElementById('payment-toast');
    const msgEl = document.getElementById('payment-toast-message');
    const titleEl = document.getElementById('payment-toast-title');
    const badgeEl = document.getElementById('payment-toast-badge');
    const iconEl = document.getElementById('payment-toast-icon');
    const bar = document.getElementById('payment-toast-progress-bar');
    if (!container || !toast) return;

    if (titleEl) {
        titleEl.textContent = isVerifiedPaid ? 'THANH TOÁN THÀNH CÔNG!' : 'ĐANG CHỜ ĐỐI SOÁT CHUYỂN KHOẢN';
    }
    if (badgeEl) {
        badgeEl.textContent = isVerifiedPaid ? 'Đã nhận tiền' : 'Chờ đối soát';
    }
    if (iconEl) {
        iconEl.textContent = isVerifiedPaid ? '🎉' : '⏳';
    }

    if (msgEl) {
        if (customMsg) {
            msgEl.textContent = customMsg;
        } else if (isVerifiedPaid) {
            msgEl.textContent = '🎉 Hệ thống đã xác nhận tiền thật cho đơn' + (resId ? ' #' + resId : '') + '. Phòng của bạn đã sẵn sàng!';
        } else {
            msgEl.textContent = '⏳ Đã ghi nhận thông báo chuyển khoản cho đơn' + (resId ? ' #' + resId : '') + '. Hệ thống sẽ tự xác nhận ngay khi tiền vào tài khoản TPBank hoặc lễ tân đối soát.';
        }
    }

    container.style.display = 'block';
    toast.style.animation = 'toastSlideDown 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards';

    if (bar) {
        bar.style.width = '100%';
        setTimeout(() => {
            bar.style.width = '0%';
        }, 100);
    }

    if (window.paymentToastTimeout) clearTimeout(window.paymentToastTimeout);
    window.paymentToastTimeout = setTimeout(() => {
        closePaymentToast();
    }, 9500);
}

function closePaymentToast() {
    const toast = document.getElementById('payment-toast');
    const container = document.getElementById('payment-toast-container');
    if (toast) {
        toast.style.animation = 'toastFadeOut 0.35s forwards cubic-bezier(0.4, 0, 0.2, 1)';
        setTimeout(() => {
            if (container) container.style.display = 'none';
        }, 350);
    }
}

@if($bookingData)
document.addEventListener('DOMContentLoaded', function() {
    startVietQrPolling(window.vietQrActiveReservationId);
});
@endif
</script>
