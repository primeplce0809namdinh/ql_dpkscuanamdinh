@php
    $bookingData = session('booking_success_data');
@endphp

<!-- VIETQR PAYMENT MODAL (HIỆN SAU KHI ĐẶT PHÒNG HOẶC KHI BẤM XEM QR) -->
<div id="vietqr-payment-modal" style="{{ $bookingData ? 'display: flex;' : 'display: none;' }} position: fixed; inset: 0; background: rgba(15, 23, 42, 0.82); backdrop-filter: blur(8px); z-index: 999999; align-items: center; justify-content: center; padding: 16px; overflow-y: auto;">
    <div style="background: #ffffff; border-radius: 20px; max-width: 680px; width: 100%; box-shadow: 0 25px 60px rgba(0,0,0,0.3); overflow: hidden; animation: popInModal 0.35s cubic-bezier(0.16, 1, 0.3, 1); margin: auto; border: 1px solid rgba(226, 232, 240, 0.8);">
        
        <!-- Header Modal -->
        <div style="background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%); color: #ffffff; padding: 20px 24px; position: relative;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <span style="font-size: 28px;">🎉</span>
                <div>
                    <h3 style="margin: 0; font-size: 19px; font-weight: 800; font-family: 'Playfair Display', serif; letter-spacing: -0.3px;">
                        Đặt Phòng Thành Công!
                    </h3>
                    <p style="margin: 2px 0 0 0; font-size: 12.5px; opacity: 0.9;">
                        Mã đơn: <strong id="modal-res-id" style="color: #fef08a;">#{{ $bookingData['reservation_id'] ?? '' }}</strong> &bull; Quét mã VietQR bên dưới để thanh toán/đặt cọc
                    </p>
                </div>
            </div>
            <button type="button" onclick="closePaymentModal()" style="position: absolute; top: 16px; right: 16px; background: rgba(255,255,255,0.2); border: none; color: #fff; width: 32px; height: 32px; border-radius: 50%; font-size: 18px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.35)';" onmouseout="this.style.background='rgba(255,255,255,0.2)';">
                ✕
            </button>
        </div>

        <!-- Body Modal -->
        <div style="padding: 24px; display: grid; grid-template-columns: 1fr 1.25fr; gap: 24px; align-items: center;">
            
            <!-- Cột trái: Ảnh Mã QR VietQR TPBank chuẩn của bạn -->
            <div style="text-align: center; background: #f8fafc; border: 1.5px dashed #cbd5e1; border-radius: 16px; padding: 14px; position: relative;">
                <img id="modal-qr-img" src="{{ asset('images/vietqr-payment.jpg') }}" alt="Mã thanh toán VietQR TPBank" style="width: 100%; max-width: 260px; height: auto; border-radius: 12px; box-shadow: 0 4px 14px rgba(0,0,0,0.08); display: block; margin: 0 auto;" onerror="this.onerror=null; this.src='https://api.vietqr.io/image/970423-10002046759-compact2.jpg';">
                
                <div style="margin-top: 10px; font-size: 11.5px; font-weight: 700; color: #1e40af; background: #eff6ff; padding: 4px 10px; border-radius: 20px; display: inline-flex; align-items: center; gap: 4px;">
                    <span>⚡</span>
                    <span>Quét bằng mọi App Ngân hàng & Ví điện tử</span>
                </div>
            </div>

            <!-- Cột phải: Thông tin chuyển khoản & Nút sao chép 1-Click -->
            <div>
                <div style="margin-bottom: 14px;">
                    <span style="font-size: 12px; color: #64748b; font-weight: 600; text-transform: uppercase;">Số tiền thanh toán:</span>
                    <div style="font-size: 24px; font-weight: 800; color: #dc2626; font-family: 'Montserrat', sans-serif;">
                        <span id="modal-pay-amount">{{ number_format($bookingData['pay_amount'] ?? 0, 0, ',', '.') }}</span>đ
                    </div>
                    <div style="font-size: 12px; color: #15803d; font-weight: 600; margin-top: 1px;">
                        Phòng số: <strong id="modal-room-number">{{ $bookingData['room_number'] ?? '' }}</strong> &bull; <span id="modal-room-name">{{ $bookingData['room_name'] ?? '' }}</span>
                    </div>
                    @if(!empty($bookingData['discount_amount']) && $bookingData['discount_amount'] > 0)
                        <div style="font-size: 11.5px; color: #047857; font-weight: 700; margin-top: 4px; background: #ecfdf5; border: 1px solid #a7f3d0; display: inline-block; padding: 2px 8px; border-radius: 6px;">
                            🎟️ Đã áp dụng mã {{ $bookingData['promo_code'] ?? '' }}: -{{ number_format($bookingData['discount_amount'], 0, ',', '.') }}đ
                        </div>
                    @endif
                </div>

                <div style="display: flex; flex-direction: column; gap: 8px; font-size: 12.5px;">
                    <!-- Ngân hàng -->
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 8px 12px; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <div style="font-size: 11px; color: #64748b;">Ngân hàng thụ hưởng</div>
                            <strong style="color: #1e293b;">TPBank (Tiên Phong Bank)</strong>
                        </div>
                        <button type="button" onclick="copyToClipboard('TPBank', this)" style="background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; font-size: 11px; font-weight: 600; padding: 3px 8px; border-radius: 6px; cursor: pointer;">
                            Sao chép
                        </button>
                    </div>

                    <!-- Số tài khoản -->
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 8px 12px; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <div style="font-size: 11px; color: #64748b;">Số tài khoản</div>
                            <strong id="modal-acc-number" style="color: #1e3a8a; font-size: 14px; font-family: monospace; letter-spacing: 0.5px;">1000 2046 759</strong>
                        </div>
                        <button type="button" onclick="copyToClipboard('10002046759', this)" style="background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; font-size: 11px; font-weight: 600; padding: 3px 8px; border-radius: 6px; cursor: pointer;">
                            Sao chép
                        </button>
                    </div>

                    <!-- Chủ tài khoản -->
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 8px 12px; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <div style="font-size: 11px; color: #64748b;">Chủ tài khoản</div>
                            <strong style="color: #1e293b; text-transform: uppercase;">LE MINH TUNG</strong>
                        </div>
                        <span style="color: #16a34a; font-size: 11px; font-weight: 700;">✓ Đã xác thực</span>
                    </div>

                    <!-- Nội dung chuyển khoản -->
                    <div style="background: #fffbeb; border: 1.5px solid #fde68a; border-radius: 8px; padding: 8px 12px; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <div style="font-size: 11px; color: #92400e;">Nội dung chuyển khoản (bắt buộc)</div>
                            <strong id="modal-transfer-content" style="color: #b45309; font-size: 13.5px; font-family: monospace;">{{ $bookingData['transfer_content'] ?? 'DPKS 102' }}</strong>
                        </div>
                        <button type="button" onclick="copyToClipboard(document.getElementById('modal-transfer-content').textContent.trim(), this)" style="background: #fef3c7; color: #b45309; border: 1px solid #fcd34d; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 6px; cursor: pointer;">
                            Sao chép
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Modal -->
        <div style="background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
            <div style="font-size: 12px; color: #64748b; display: flex; align-items: center; gap: 6px;">
                <span>🛡️</span>
                <span>Hệ thống tự động kích hoạt phòng sau khi nhận chuyển khoản.</span>
            </div>
            <div style="display: flex; gap: 8px;">
                <button type="button" onclick="closePaymentModal()" style="padding: 8px 16px; background: #ffffff; color: #475569; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer;">
                    Đóng
                </button>
                <button type="button" onclick="confirmPaid()" style="padding: 8px 20px; background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%); color: #ffffff; border: none; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; box-shadow: 0 4px 12px rgba(30, 58, 138, 0.25);">
                    ✅ Tôi đã chuyển khoản xong
                </button>
            </div>
        </div>
    </div>
</div>

<!-- TOAST THÔNG BÁO XÁC NHẬN THANH TOÁN (THIẾT KẾ CHUẨN ĐỒNG BỘ VỚI THÔNG BÁO ĐẶT PHÒNG THÀNH CÔNG) -->
<div id="payment-toast-container" style="display: none; position: fixed; top: 28px; left: 50%; transform: translateX(-50%); z-index: 9999999; width: 92%; max-width: 560px; pointer-events: none;">
    <div id="payment-toast" style="pointer-events: auto; background: #ffffff; border-radius: 18px; box-shadow: 0 25px 70px rgba(15, 23, 42, 0.25), 0 0 0 1px rgba(16, 185, 129, 0.25); overflow: hidden; font-family: 'Montserrat', sans-serif;">
        <!-- Thanh dải màu nhấn trên cùng -->
        <div style="height: 6px; background: linear-gradient(90deg, #10b981 0%, #059669 40%, #eab308 100%);"></div>
        
        <div style="padding: 22px 24px;">
            <div style="display: flex; align-items: flex-start; gap: 16px;">
                <!-- Icon ăn mừng động -->
                <div style="width: 50px; height: 50px; border-radius: 50%; background: #ecfdf5; border: 2.5px solid #a7f3d0; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 26px; box-shadow: 0 6px 16px rgba(16, 185, 129, 0.25);">
                    🎉
                </div>

                <div style="flex: 1; min-width: 0;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span style="background: #dcfce7; color: #166534; font-size: 11px; font-weight: 800; padding: 3px 8px; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.5px;">Thành công</span>
                            <h4 style="margin: 0; font-size: 17px; font-weight: 700; color: #065f46;">
                                THANH TOÁN THÀNH CÔNG!
                            </h4>
                        </div>
                        <button type="button" onclick="closePaymentToast()" style="background: none; border: none; color: #94a3b8; cursor: pointer; font-size: 20px; line-height: 1; padding: 4px; border-radius: 6px; transition: 0.2s;" onmouseover="this.style.color='#1e293b'; this.style.backgroundColor='#f1f5f9';" onmouseout="this.style.color='#94a3b8'; this.style.backgroundColor='transparent';" title="Đóng thông báo">
                            ✕
                        </button>
                    </div>

                    <p id="payment-toast-message" style="margin: 0 0 16px 0; font-size: 14.5px; color: #1e293b; line-height: 1.6; font-weight: 500;">
                        🎉 Cảm ơn quý khách! Lễ tân khách sạn đã ghi nhận giao dịch của bạn và đang tiến hành đối soát, phòng của bạn đã sẵn sàng.
                    </p>

                    <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                        <a href="{{ auth()->check() ? route('my.bookings') : route('login') }}" style="display: inline-flex; align-items: center; gap: 8px; background: linear-gradient(135deg, #1e3a8a 0%, #172554 100%); color: #ffffff; font-size: 13.5px; font-weight: 600; padding: 9px 18px; border-radius: 8px; text-decoration: none; transition: 0.25s; box-shadow: 0 4px 14px rgba(30, 58, 138, 0.25);" onmouseover="this.style.transform='translateY(-1px)';" onmouseout="this.style.transform='none';">
                            <span>📋</span>
                            <span>{{ auth()->check() ? 'Xem Đặt chỗ của tôi' : 'Đăng nhập tra cứu đơn' }}</span>
                        </a>

                        <button type="button" onclick="closePaymentToast()" style="background: #f8fafc; color: #475569; font-size: 13.5px; font-weight: 600; padding: 9px 16px; border-radius: 8px; border: 1.5px solid #e2e8f0; cursor: pointer; transition: 0.2s;" onmouseover="this.style.background='#e2e8f0';" onmouseout="this.style.background='#f8fafc';">
                            Đã hiểu
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Thanh tiến trình tự động ẩn -->
        <div style="background: #f1f5f9; height: 3px; width: 100%; overflow: hidden;">
            <div id="payment-toast-progress-bar" style="background: #10b981; height: 100%; width: 100%; transition: width 9s linear;"></div>
        </div>
    </div>
</div>

<style>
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
    #vietqr-payment-modal > div > div:nth-child(2) {
        grid-template-columns: 1fr !important;
    }
}
</style>

<script>
function closePaymentModal() {
    const modal = document.getElementById('vietqr-payment-modal');
    if (modal) modal.style.display = 'none';
}

function openPaymentModal(data) {
    const modal = document.getElementById('vietqr-payment-modal');
    if (!modal) return;

    if (data) {
        if (data.reservation_id) document.getElementById('modal-res-id').textContent = '#' + data.reservation_id;
        if (data.pay_amount) document.getElementById('modal-pay-amount').textContent = new Intl.NumberFormat('vi-VN').format(data.pay_amount);
        if (data.room_number) document.getElementById('modal-room-number').textContent = data.room_number;
        if (data.room_name) document.getElementById('modal-room-name').textContent = data.room_name;
        if (data.transfer_content) document.getElementById('modal-transfer-content').textContent = data.transfer_content;
    }

    modal.style.display = 'flex';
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

function confirmPaid() {
    const resIdEl = document.getElementById('modal-res-id');
    const resId = resIdEl ? resIdEl.textContent.replace('#', '').trim() : '';

    @auth
    try {
        fetch('{{ route("my.bookings.confirm-payment-notification") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ reservation_id: resId })
        }).catch(() => {});
    } catch (e) {}
    @endauth

    closePaymentModal();
    showPaymentToast(resId);
}

function showPaymentToast(resId) {
    const container = document.getElementById('payment-toast-container');
    const toast = document.getElementById('payment-toast');
    const msgEl = document.getElementById('payment-toast-message');
    const bar = document.getElementById('payment-toast-progress-bar');
    if (!container || !toast) return;

    if (msgEl) {
        let msg = '🎉 Cảm ơn quý khách! Lễ tân khách sạn đã ghi nhận giao dịch của bạn';
        if (resId) {
            msg += ' (Mã đơn: #' + resId + ')';
        }
        msg += ' và đang tiến hành đối soát, phòng của bạn đã sẵn sàng.';
        msgEl.textContent = msg;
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
</script>
