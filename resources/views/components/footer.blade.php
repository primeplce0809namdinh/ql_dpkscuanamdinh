<style>
.site-footer {
    background-color: #0b1a30;
    background-image: 
        radial-gradient(at 15% 15%, rgba(30, 58, 138, 0.45) 0px, transparent 55%),
        radial-gradient(at 85% 85%, rgba(255, 255, 255, 0.65) 0px, transparent 60%),
        linear-gradient(180deg, 
            rgba(11, 26, 48, 0.5) 0%, 
            rgba(15, 30, 66, 0.25) 25%, 
            rgba(235, 243, 255, 0.55) 60%, 
            rgba(248, 250, 252, 0.85) 100%
        ),
        url('/images/home-navy-white-bg.jpg');
    background-attachment: fixed;
    background-size: cover;
    background-position: center top;
    background-repeat: no-repeat;
    padding: 50px 24px 30px;
    margin-top: 60px;
    font-family: 'Montserrat', sans-serif;
    color: #1e293b;
    font-size: 14px;
    border-top: 1px solid rgba(226, 232, 240, 0.85);
    position: relative;
    z-index: 10;
}
.footer-top {
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
    border-bottom: 1px solid rgba(203, 213, 225, 0.7);
    padding-bottom: 20px;
    margin-bottom: 32px;
}
.footer-top a {
    color: #1d4ed8;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.2s ease;
}
.footer-top a:hover { 
    color: #2563eb; 
    text-decoration: underline; 
}

.footer-grid {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 28px;
    margin-bottom: 40px;
}
.footer-col h4 {
    font-size: 15px;
    margin-bottom: 16px;
    color: #0f172a;
    font-weight: 700;
    letter-spacing: 0.3px;
    text-transform: uppercase;
}
.footer-col ul {
    list-style: none;
    padding: 0;
    margin: 0;
}
.footer-col ul li { margin-bottom: 11px; }
.footer-col ul li a {
    color: #334155;
    text-decoration: none;
    font-size: 13.5px;
    font-weight: 500;
    transition: all 0.2s ease;
}
.footer-col ul li a:hover { 
    color: #1d4ed8; 
    text-decoration: underline; 
    transform: translateX(2px);
    display: inline-block;
}

.footer-bottom {
    max-width: 1200px;
    margin: 0 auto;
    text-align: center;
    color: #475569;
    font-size: 12.5px;
    border-top: 1px solid rgba(203, 213, 225, 0.7);
    padding-top: 24px;
    line-height: 1.6;
}
.footer-brands {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
    margin-top: 20px;
}
.footer-brand-pill {
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(8px);
    padding: 6px 16px;
    border-radius: 8px;
    border: 1px solid rgba(226, 232, 240, 0.85);
    box-shadow: 0 2px 8px rgba(11, 26, 48, 0.04);
    display: inline-flex;
    align-items: center;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.footer-brand-pill:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(11, 26, 48, 0.08);
}
</style>

<footer class="site-footer">
    <div class="footer-top">
        <a href="#">Quốc gia</a> &middot; <a href="#">Khu vực</a> &middot; <a href="#">Thành phố</a> &middot; <a href="#">Quận</a> &middot; <a href="#">Sân bay</a> &middot; <a href="#">Khách sạn</a> &middot; <a href="#">Địa điểm quan tâm</a>
    </div>
    
    <div class="footer-grid">
        <div class="footer-col">
            <h4>Hỗ trợ</h4>
            <ul>
                <li><a href="#">Quản lý chuyến đi</a></li>
                <li><a href="#">Liên hệ Dịch vụ Khách hàng</a></li>
                <li><a href="#">Trung tâm tài nguyên an toàn</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Khám phá</h4>
            <ul>
                <li><a href="#">Chương trình khách hàng thân thiết</a></li>
                <li><a href="#">Ưu đãi theo mùa và dịp lễ</a></li>
                <li><a href="#">Bài viết du lịch</a></li>
                <li><a href="#">Dành cho doanh nghiệp</a></li>
                <li><a href="#">Thuê xe hơi</a></li>
                <li><a href="#">Tìm chuyến bay</a></li>
                <li><a href="#">Đặt chỗ nhà hàng</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Điều khoản và cài đặt</h4>
            <ul>
                <li><a href="#">Thông báo Bảo mật</a></li>
                <li><a href="#">Điều khoản và Điều kiện</a></li>
                <li><a href="#">Tuyên bố về Khả năng Tiếp cận</a></li>
                <li><a href="#">Tranh chấp đối tác</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Đối tác</h4>
            <ul>
                <li><a href="#">Đăng nhập Extranet</a></li>
                <li><a href="#">Trợ giúp đối tác</a></li>
                <li><a href="#">Đăng chỗ nghỉ của bạn</a></li>
                <li><a href="#">Trở thành đối tác liên kết</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Về chúng tôi</h4>
            <ul>
                <li><a href="#">Về Khách sạn 3 miền</a></li>
                <li><a href="#">Cách chúng tôi hoạt động</a></li>
                <li><a href="#">Phát triển bền vững</a></li>
                <li><a href="#">Trung tâm báo chí</a></li>
                <li><a href="#">Cơ hội việc làm</a></li>
                <li><a href="#">Quan hệ cổ đông</a></li>
            </ul>
        </div>
    </div>
    
    <div class="footer-bottom">
        <p>Khách sạn 3 miền là thành viên của Khách sạn 3 miền Holdings Inc., tập đoàn đi đầu thế giới về du lịch trực tuyến và các dịch vụ liên quan.</p>
        <p>Bản quyền © 1996–2026 Khách sạn 3 miền™. Bảo lưu mọi quyền.</p>
        <div class="footer-brands">
            <span class="footer-brand-pill" style="font-weight: 800; color: #003580; font-size: 17px;">Booking.com</span>
            <span class="footer-brand-pill" style="font-weight: 800; color: #0073e6; font-size: 17px;">priceline</span>
            <span class="footer-brand-pill" style="font-weight: 800; color: #ff690f; font-size: 17px;">KAYAK</span>
            <span class="footer-brand-pill" style="font-weight: 800; color: #e61e43; font-size: 17px;">agoda</span>
            <span class="footer-brand-pill" style="font-weight: 800; color: #da3743; font-size: 17px;">OpenTable</span>
        </div>
    </div>
</footer>
