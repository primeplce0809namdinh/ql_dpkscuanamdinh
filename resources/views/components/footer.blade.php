<style>
.site-footer {
    background: linear-gradient(180deg, #162d4c 0%, #10233e 100%);
    padding: 52px 24px 28px;
    margin-top: 64px;
    font-family: 'Montserrat', sans-serif;
    color: #cbd5e1;
    font-size: 13.5px;
    border-top: 1px solid rgba(255, 255, 255, 0.12);
    position: relative;
    z-index: 10;
}

.footer-main-grid {
    max-width: 1240px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: minmax(290px, 370px) repeat(3, minmax(150px, 1fr));
    gap: 36px;
    padding-bottom: 36px;
}

@media (max-width: 1024px) {
    .footer-main-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    .footer-trust-col {
        grid-column: span 2;
    }
}

@media (max-width: 640px) {
    .footer-main-grid {
        grid-template-columns: 1fr;
    }
    .footer-trust-col {
        grid-column: span 1;
    }
}

.footer-brand-logo {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
    margin-bottom: 18px;
}

.footer-cert-row {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 12px;
    margin-bottom: 18px;
}

.footer-partner-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #0194f3;
    color: #ffffff;
    text-decoration: none;
    font-weight: 700;
    font-size: 13.5px;
    padding: 11px 20px;
    border-radius: 9999px;
    box-shadow: 0 6px 18px rgba(1, 148, 243, 0.35);
    transition: transform 0.18s ease, background-color 0.18s ease, box-shadow 0.18s ease;
    margin-bottom: 24px;
}

.footer-partner-btn:hover {
    background: #0284c7;
    transform: translateY(-1px);
    box-shadow: 0 8px 22px rgba(1, 148, 243, 0.45);
}

.footer-payments-heading {
    color: #ffffff;
    font-size: 14px;
    font-weight: 700;
    margin: 0 0 12px;
    letter-spacing: 0.2px;
}

.footer-payments-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 8px;
}

.footer-pay-tile {
    background: #ffffff;
    border-radius: 6px;
    height: 40px;
    padding: 4px 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 6px rgba(2, 6, 23, 0.25);
    transition: transform 0.16s ease, box-shadow 0.16s ease;
    overflow: hidden;
}

.footer-pay-tile:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(2, 6, 23, 0.38);
}

.footer-col h4 {
    font-size: 14px;
    margin: 0 0 14px;
    color: #ffffff;
    font-weight: 700;
    letter-spacing: 0.2px;
}

.footer-col ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.footer-col ul li {
    margin-bottom: 10px;
}

.footer-col ul li a {
    color: #cbd5e1;
    text-decoration: none;
    font-size: 13px;
    font-weight: 500;
    transition: color 0.16s ease, transform 0.16s ease;
    display: inline-block;
}

.footer-col ul li a:hover {
    color: #38bdf8;
    transform: translateX(2px);
}

.footer-bottom {
    max-width: 1240px;
    margin: 0 auto;
    text-align: center;
    color: #94a3b8;
    font-size: 12.5px;
    border-top: 1px solid rgba(255, 255, 255, 0.12);
    padding-top: 22px;
    line-height: 1.65;
}
</style>

<footer class="site-footer">
    <div class="footer-main-grid">
        <!-- Cột Trái: Thương hiệu, Chứng nhận uy tín, Nút Hợp tác & Lưới Đối tác thanh toán -->
        <div class="footer-trust-col">
            <a href="{{ route('home') }}" class="footer-brand-logo" title="Khách Sạn 3 Miền">
                <img src="{{ asset('images/logo-ks3m-cropped.png') }}" alt="Khách Sạn 3 Miền" style="height: 44px; width: auto; object-fit: contain; filter: drop-shadow(0 2px 6px rgba(0,0,0,0.35));">
                <span style="color: #ffffff; font-family: 'Playfair Display', serif; font-size: 20px; font-weight: 700; letter-spacing: 0.2px;">Khách Sạn 3 Miền</span>
            </a>

            <!-- Huy hiệu chứng nhận & Bộ Công Thương -->
            <div class="footer-cert-row">
                <!-- IATA Style Global Aviation / Hospitality Badge -->
                <svg width="64" height="36" viewBox="0 0 80 44" aria-label="IATA Hospitality Standard">
                    <path d="M10 14h18l-2 3H12l-2-3zm4 5h14l-2 3H16l-2-3zm4 5h10l-1 3h-8l-1-3z" fill="#ffffff"/>
                    <path d="M70 14H52l2 3h14l2-3zm-4 5H52l2 3h10l2-3zm-4 5H52l1 3h8l1-3z" fill="#ffffff"/>
                    <circle cx="40" cy="18" r="9" fill="none" stroke="#ffffff" stroke-width="1.5"/>
                    <ellipse cx="40" cy="18" rx="4.5" ry="9" fill="none" stroke="#ffffff" stroke-width="1.2"/>
                    <line x1="31" y1="18" x2="49" y2="18" stroke="#ffffff" stroke-width="1.2"/>
                    <text x="40" y="39" text-anchor="middle" fill="#ffffff" font-family="Montserrat, sans-serif" font-size="11" font-weight="800" font-style="italic" letter-spacing="1">IATA</text>
                </svg>

                <!-- BSI ISO/IEC 27001 -->
                <svg width="96" height="38" viewBox="0 0 130 48" aria-label="BSI ISO/IEC 27001 Certified">
                    <circle cx="23" cy="24" r="20" fill="none" stroke="#ffffff" stroke-width="1.6"/>
                    <text x="23" y="21" text-anchor="middle" fill="#ffffff" font-family="Montserrat, sans-serif" font-size="12" font-weight="800">bsi</text>
                    <path d="M15 26l8 12 8-12" fill="none" stroke="#ffffff" stroke-width="1.6"/>
                    <text x="48" y="15" fill="#ffffff" font-family="Montserrat, sans-serif" font-size="8.5" font-weight="700">ISO/IEC</text>
                    <text x="48" y="24" fill="#ffffff" font-family="Montserrat, sans-serif" font-size="8.5" font-weight="700">27001</text>
                    <text x="48" y="32" fill="#cbd5e1" font-family="Montserrat, sans-serif" font-size="5.5" font-weight="600">Information Security</text>
                    <text x="48" y="39" fill="#cbd5e1" font-family="Montserrat, sans-serif" font-size="5.5" font-weight="700">CERTIFIED</text>
                </svg>

                <!-- Đã đăng ký Bộ Công Thương -->
                <svg width="106" height="36" viewBox="0 0 140 44" aria-label="Đã đăng ký Bộ Công Thương">
                    <rect x="34" y="6" width="102" height="32" rx="4" fill="#dc2626"/>
                    <circle cx="24" cy="22" r="20" fill="#ffffff" stroke="#dc2626" stroke-width="2.5"/>
                    <path d="M15 22l6 6 12-12" fill="none" stroke="#dc2626" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                    <text x="88" y="20" text-anchor="middle" fill="#ffffff" font-family="Montserrat, sans-serif" font-size="10" font-weight="800">ĐÃ ĐĂNG KÝ</text>
                    <text x="88" y="31" text-anchor="middle" fill="#fee2e2" font-family="Montserrat, sans-serif" font-size="8" font-weight="700">BỘ CÔNG THƯƠNG</text>
                </svg>

                <!-- Đã thông báo Bộ Công Thương -->
                <svg width="106" height="36" viewBox="0 0 140 44" aria-label="Đã thông báo Bộ Công Thương">
                    <rect x="34" y="6" width="102" height="32" rx="4" fill="#2563eb"/>
                    <circle cx="24" cy="22" r="20" fill="#ffffff" stroke="#2563eb" stroke-width="2.5"/>
                    <path d="M15 22l6 6 12-12" fill="none" stroke="#2563eb" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                    <text x="88" y="20" text-anchor="middle" fill="#ffffff" font-family="Montserrat, sans-serif" font-size="9.5" font-weight="800">ĐÃ THÔNG BÁO</text>
                    <text x="88" y="31" text-anchor="middle" fill="#dbeafe" font-family="Montserrat, sans-serif" font-size="8" font-weight="700">BỘ CÔNG THƯƠNG</text>
                </svg>
            </div>

            <!-- Nút Hợp tác -->
            <a href="mailto:partner@khachsan3mien.com?subject=Lien%20he%20hop%20tac%20Khach%20San%203%20Mien" class="footer-partner-btn">
                <span>Hợp tác cùng Khách Sạn 3 Miền</span>
                <i class="fa-regular fa-handshake" style="font-size: 16px;"></i>
            </a>

            <!-- Đối tác thanh toán (4x5 Grid) -->
            <h4 class="footer-payments-heading">Đối tác thanh toán (Payment Partners)</h4>
            <div class="footer-payments-grid">
                <!-- 1. Mastercard -->
                <div class="footer-pay-tile" title="Mastercard">
                    <svg width="42" height="26" viewBox="0 0 42 26">
                        <circle cx="15" cy="13" r="9" fill="#eb001b"/>
                        <circle cx="27" cy="13" r="9" fill="#f79e1b" fill-opacity="0.9"/>
                    </svg>
                </div>
                <!-- 2. VISA -->
                <div class="footer-pay-tile" title="VISA">
                    <span style="font-weight: 900; font-style: italic; font-size: 15px; color: #1a1f71; letter-spacing: -0.5px;">VISA</span>
                </div>
                <!-- 3. JCB -->
                <div class="footer-pay-tile" title="JCB">
                    <svg width="34" height="24" viewBox="0 0 36 26">
                        <rect x="1" y="2" width="10" height="22" rx="3" fill="#0e4c96"/>
                        <rect x="13" y="2" width="10" height="22" rx="3" fill="#cb0d2d"/>
                        <rect x="25" y="2" width="10" height="22" rx="3" fill="#2d8c3c"/>
                        <text x="6" y="17" text-anchor="middle" fill="#fff" font-size="8.5" font-weight="800" font-family="Montserrat, sans-serif">J</text>
                        <text x="18" y="17" text-anchor="middle" fill="#fff" font-size="8.5" font-weight="800" font-family="Montserrat, sans-serif">C</text>
                        <text x="30" y="17" text-anchor="middle" fill="#fff" font-size="8.5" font-weight="800" font-family="Montserrat, sans-serif">B</text>
                    </svg>
                </div>
                <!-- 4. AMEX -->
                <div class="footer-pay-tile" title="American Express">
                    <div style="background: #006fcf; color: #fff; font-weight: 900; font-size: 8.5px; line-height: 1.05; padding: 3px 5px; border-radius: 3px; text-align: left; letter-spacing: 0.3px;">AM<br>EX</div>
                </div>

                <!-- 5. VIETQR -->
                <div class="footer-pay-tile" title="VietQR">
                    <span style="font-weight: 900; font-size: 11px; letter-spacing: -0.2px;"><span style="color: #dc2626;">V</span><span style="color: #1e3a8a;">IETQR</span><sup style="font-size: 6px; color: #1e3a8a;">™</sup></span>
                </div>
                <!-- 6. MoMo -->
                <div class="footer-pay-tile" title="Ví MoMo">
                    <div style="background: #a50064; color: #fff; font-weight: 800; font-size: 8.5px; line-height: 1; padding: 3px 5px; border-radius: 4px; text-align: center;">mo<br>mo</div>
                </div>
                <!-- 7. Techcombank -->
                <div class="footer-pay-tile" title="Techcombank">
                    <span style="display: inline-flex; flex-direction: column; align-items: center; line-height: 1;">
                        <svg width="20" height="10" viewBox="0 0 24 12"><polygon points="6,1 11,6 6,11 1,6" fill="#e11d48"/><polygon points="18,1 23,6 18,11 13,6" fill="#e11d48"/></svg>
                        <span style="font-size: 6.5px; font-weight: 800; color: #0f172a; margin-top: 1px;">TECHCOMBANK</span>
                    </span>
                </div>
                <!-- 8. VPBank -->
                <div class="footer-pay-tile" title="VPBank">
                    <span style="display: inline-flex; align-items: center; justify-content: center; background: #002f6c; color: #ffffff; width: 26px; height: 22px; border-radius: 6px; font-weight: 900; font-size: 11px;">VP</span>
                </div>

                <!-- 9. VIB -->
                <div class="footer-pay-tile" title="VIB">
                    <span style="font-weight: 900; font-size: 13px; color: #005baa;">VIB<span style="color: #f59e0b; font-size: 10px;">✦</span></span>
                </div>
                <!-- 10. Vietcombank -->
                <div class="footer-pay-tile" title="Vietcombank">
                    <span style="font-weight: 800; font-size: 8.5px; color: #006837; letter-spacing: -0.3px;">● Vietcombank</span>
                </div>
                <!-- 11. OnePay -->
                <div class="footer-pay-tile" title="OnePay">
                    <span style="font-weight: 700; font-size: 11px; color: #0066b3;">One<span style="font-weight: 800;">Pay</span></span>
                </div>
                <!-- 12. MB Bank -->
                <div class="footer-pay-tile" title="MB Bank">
                    <span style="font-weight: 900; font-size: 12.5px; color: #1d4ed8;"><span style="color: #e11d48;">✳</span>MB</span>
                </div>

                <!-- 13. HSBC -->
                <div class="footer-pay-tile" title="HSBC">
                    <span style="display: inline-flex; align-items: center; gap: 3px; font-weight: 800; font-size: 10.5px; color: #0f172a;">
                        <svg width="14" height="10" viewBox="0 0 18 12"><polygon points="0,6 4,1 4,11" fill="#db0011"/><polygon points="18,6 14,1 14,11" fill="#db0011"/><polygon points="4,1 14,1 9,6" fill="#db0011"/><polygon points="4,11 14,11 9,6" fill="#db0011"/></svg>
                        <span>HSBC</span>
                    </span>
                </div>
                <!-- 14. Sacombank -->
                <div class="footer-pay-tile" title="Sacombank">
                    <span style="font-weight: 800; font-size: 8.8px; color: #005aab; letter-spacing: -0.2px;">Sacombank</span>
                </div>
                <!-- 15. ACB -->
                <div class="footer-pay-tile" title="ACB">
                    <span style="font-weight: 900; font-size: 14px; color: #1e3a8a; letter-spacing: 0.4px;">ACB</span>
                </div>
                <!-- 16. TPBank -->
                <div class="footer-pay-tile" title="TPBank">
                    <span style="font-weight: 800; font-size: 10.5px; color: #6d28d9;"><span style="color: #f97316;">▶</span>TPBank</span>
                </div>

                <!-- 17. VietinBank -->
                <div class="footer-pay-tile" title="VietinBank">
                    <span style="font-weight: 800; font-size: 9px; color: #005993;">VietinBank<span style="color: #dc2626;">●</span></span>
                </div>
                <!-- 18. BIDV -->
                <div class="footer-pay-tile" title="BIDV">
                    <span style="font-weight: 900; font-size: 11.5px; color: #004b8d;">BIDV<span style="color: #dc2626;">❖</span></span>
                </div>
                <!-- 19. Citibank -->
                <div class="footer-pay-tile" title="Citibank">
                    <span style="font-weight: 700; font-size: 11px; color: #003b70;">citi<span style="font-weight: 500;">bank</span></span>
                </div>
                <!-- 20. AlePay -->
                <div class="footer-pay-tile" title="AlePay">
                    <span style="font-weight: 900; font-size: 11px; color: #0ea5e9;"><span style="color: #eab308;">A</span>lePay</span>
                </div>
            </div>
        </div>

        <!-- Cột 2: Về chúng tôi & Hỗ trợ -->
        <div class="footer-col">
            <h4>Về Khách Sạn 3 Miền</h4>
            <ul>
                <li><a href="{{ route('home') }}#explore-section">Khám phá điểm đến 3 miền</a></li>
                <li><a href="{{ route('home') }}#offers-section">Ưu đãi theo mùa &amp; Voucher</a></li>
                <li><a href="{{ route('home') }}#rooms-section">Danh sách phòng &amp; Suites</a></li>
                <li><a href="{{ route('chatbot') }}">Trợ lý đặt phòng AI 24/7</a></li>
                <li><a href="#">Trung tâm hỗ trợ (1900 6868)</a></li>
                <li><a href="#">Chính sách bảo mật &amp; An toàn</a></li>
            </ul>
        </div>

        <!-- Cột 3: Tiện ích thành viên -->
        <div class="footer-col">
            <h4>Tài khoản &amp; Đặt phòng</h4>
            <ul>
                <li><a href="{{ route('my.bookings') }}">Đặt chỗ của tôi</a></li>
                <li><a href="{{ route('my.transactions') }}">Lịch sử giao dịch &amp; Hóa đơn</a></li>
                <li><a href="{{ route('my.refunds') }}">Hoàn tiền &amp; Hủy phòng</a></li>
                <li><a href="{{ route('my.vouchers') }}">Ví ưu đãi &amp; Mã giảm giá</a></li>
                <li><a href="{{ route('profile.edit') }}">Hồ sơ &amp; Thẻ liên kết</a></li>
            </ul>
        </div>

        <!-- Cột 4: Đối tác & Quản trị -->
        <div class="footer-col">
            <h4>Kết nối &amp; Đối tác</h4>
            <ul>
                <li><a href="mailto:partner@khachsan3mien.com">Đăng ký hợp tác khách sạn</a></li>
                <li><a href="mailto:support@khachsan3mien.com">Email: support@khachsan3mien.com</a></li>
                <li><a href="#">Chính sách hoàn tiền linh hoạt</a></li>
                <li><a href="#">Điều khoản &amp; Điều kiện</a></li>
                @auth
                    @if(Auth::user()->isAdmin())
                        <li><a href="{{ route('admin.dashboard') }}" style="color: #fde047; font-weight: 700;">Vào trang Quản trị PMS &rarr;</a></li>
                    @endif
                @endauth
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        <p style="margin: 0 0 4px;">Khách Sạn 3 Miền — Hệ thống đặt phòng khách sạn &amp; nghỉ dưỡng cao cấp toàn quốc, hỗ trợ thanh toán VietQR, thẻ quốc tế và ví điện tử.</p>
        <p style="margin: 0;">Bản quyền © 2026 Khách Sạn 3 Miền™. Bảo lưu mọi quyền.</p>
    </div>
</footer>
