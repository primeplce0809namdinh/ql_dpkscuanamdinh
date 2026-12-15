@if(session('success') || session('error'))
<div id="flash-toast-container" style="position: fixed; top: 28px; left: 50%; transform: translateX(-50%); z-index: 999999; width: 92%; max-width: 560px; pointer-events: none;">
    @if(session('success'))
    @php
        $successMessage = (string) session('success');
        $lowerSuccess = mb_strtolower($successMessage);
        $successTitle = session('success_title');
        if (! $successTitle) {
            if (str_contains($lowerSuccess, 'hoàn tiền')) {
                $successTitle = 'GỬI YÊU CẦU HOÀN TIỀN THÀNH CÔNG!';
            } elseif (str_contains($lowerSuccess, 'hủy')) {
                $successTitle = 'HỦY ĐẶT PHÒNG THÀNH CÔNG!';
            } elseif (str_contains($lowerSuccess, 'đặt phòng thành công') || session()->has('booking_success_data')) {
                $successTitle = 'ĐẶT PHÒNG THÀNH CÔNG!';
            } else {
                $successTitle = 'THAO TÁC THÀNH CÔNG!';
            }
        }
        $successIcon = str_contains($lowerSuccess, 'hoàn tiền') ? '💸' : '🎉';
    @endphp
    <div id="flash-toast" style="pointer-events: auto; background: #ffffff; border-radius: 18px; box-shadow: 0 25px 70px rgba(15, 23, 42, 0.25), 0 0 0 1px rgba(16, 185, 129, 0.25); overflow: hidden; animation: toastSlideDown 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards; font-family: 'Montserrat', sans-serif;">
        <!-- Thanh dải màu nhấn trên cùng -->
        <div style="height: 6px; background: linear-gradient(90deg, #10b981 0%, #059669 40%, #eab308 100%);"></div>
        
        <div style="padding: 22px 24px;">
            <div style="display: flex; align-items: flex-start; gap: 16px;">
                <!-- Icon ăn mừng động -->
                <div style="width: 50px; height: 50px; border-radius: 50%; background: #ecfdf5; border: 2.5px solid #a7f3d0; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 26px; box-shadow: 0 6px 16px rgba(16, 185, 129, 0.25);">
                    {{ $successIcon }}
                </div>

                <div style="flex: 1; min-width: 0;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span style="background: #dcfce7; color: #166534; font-size: 11px; font-weight: 800; padding: 3px 8px; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.5px;">Thành công</span>
                            <h4 style="margin: 0; font-size: 17px; font-weight: 700; color: #065f46;">
                                {{ $successTitle }}
                            </h4>
                        </div>
                        <button type="button" onclick="closeFlashToast()" style="background: none; border: none; color: #94a3b8; cursor: pointer; font-size: 20px; line-height: 1; padding: 4px; border-radius: 6px; transition: 0.2s;" onmouseover="this.style.color='#1e293b'; this.style.backgroundColor='#f1f5f9';" onmouseout="this.style.color='#94a3b8'; this.style.backgroundColor='transparent';" title="Đóng thông báo">
                            ✕
                        </button>
                    </div>

                    <p style="margin: 0 0 16px 0; font-size: 14.5px; color: #1e293b; line-height: 1.6; font-weight: 500;">
                        {{ session('success') }}
                    </p>

                    <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                        <a href="{{ auth()->check() ? route('my.bookings') : route('login') }}" style="display: inline-flex; align-items: center; gap: 8px; background: linear-gradient(135deg, #1e3a8a 0%, #172554 100%); color: #ffffff; font-size: 13.5px; font-weight: 600; padding: 9px 18px; border-radius: 8px; text-decoration: none; transition: 0.25s; box-shadow: 0 4px 14px rgba(30, 58, 138, 0.25);" onmouseover="this.style.transform='translateY(-1px)';" onmouseout="this.style.transform='none';">
                            <span>📋</span>
                            <span>{{ auth()->check() ? 'Xem Đặt chỗ của tôi' : 'Đăng nhập tra cứu đơn' }}</span>
                        </a>

                        <button type="button" onclick="closeFlashToast()" style="background: #f8fafc; color: #475569; font-size: 13.5px; font-weight: 600; padding: 9px 16px; border-radius: 8px; border: 1.5px solid #e2e8f0; cursor: pointer; transition: 0.2s;" onmouseover="this.style.background='#e2e8f0';" onmouseout="this.style.background='#f8fafc';">
                            Đã hiểu
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Thanh tiến trình tự động ẩn -->
        <div style="background: #f1f5f9; height: 3px; width: 100%; overflow: hidden;">
            <div id="toast-progress-bar" style="background: #10b981; height: 100%; width: 100%; transition: width 9s linear;"></div>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div id="flash-toast-error" style="pointer-events: auto; background: #ffffff; border-radius: 18px; box-shadow: 0 25px 70px rgba(15, 23, 42, 0.25), 0 0 0 1px rgba(239, 68, 68, 0.25); overflow: hidden; animation: toastSlideDown 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards; font-family: 'Montserrat', sans-serif;">
        <div style="height: 6px; background: #ef4444;"></div>
        <div style="padding: 20px 24px; display: flex; align-items: flex-start; gap: 16px;">
            <div style="width: 46px; height: 46px; border-radius: 50%; background: #fee2e2; border: 2px solid #fca5a5; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 22px;">
                ⚠️
            </div>
            <div style="flex: 1;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
                    <h4 style="margin: 0; font-size: 16px; font-weight: 700; color: #991b1b;">
                        THÔNG BÁO
                    </h4>
                    <button type="button" onclick="closeFlashToast('flash-toast-error')" style="background: none; border: none; color: #94a3b8; cursor: pointer; font-size: 18px;">
                        ✕
                    </button>
                </div>
                <p style="margin: 0; font-size: 14px; color: #334155; line-height: 1.55;">
                    {{ session('error') }}
                </p>
            </div>
        </div>
    </div>
    @endif
</div>

<style>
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
</style>

<script>
    function closeFlashToast(id = 'flash-toast') {
        const toast = document.getElementById(id);
        if (toast) {
            toast.style.animation = 'toastFadeOut 0.35s forwards cubic-bezier(0.4, 0, 0.2, 1)';
            setTimeout(() => {
                toast.remove();
                const container = document.getElementById('flash-toast-container');
                if (container && container.children.length === 0) {
                    container.remove();
                }
            }, 350);
        }
    }

    document.addEventListener("DOMContentLoaded", function() {
        const bar = document.getElementById('toast-progress-bar');
        if (bar) {
            setTimeout(() => {
                bar.style.width = '0%';
            }, 100);

            setTimeout(() => {
                closeFlashToast('flash-toast');
            }, 9500);
        }
    });
</script>
@endif
