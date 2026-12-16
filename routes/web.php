<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MediaController as AdminMediaController;
use App\Http\Controllers\Admin\RefundController as AdminRefundController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\RoomController as AdminRoomController;
use App\Http\Controllers\Admin\RoomTypeController as AdminRoomTypeController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\CustomerBookingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentWebhookController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

// Đảm bảo mã QR thanh toán TPBank VietQR luôn sẵn sàng trong public/images
$qrTarget = public_path('images/vietqr-payment.jpg');
$qrSource = 'C:\\Users\\admin\\.gemini\\antigravity-ide\\brain\\0bb787de-2ce2-44cd-8bf5-40a5a836034f\\.user_uploaded\\media_1792159617648.jpg';
if (! file_exists($qrTarget) && file_exists($qrSource)) {
    if (! is_dir(public_path('images'))) {
        @mkdir(public_path('images'), 0755, true);
    }
    @copy($qrSource, $qrTarget);
}

// Đảm bảo ảnh nền khách sạn hội họa nghệ thuật luôn sẵn sàng trong public/images
$bgTarget = public_path('images/hotel_painting_bg.jpg');
$bgSource = 'C:\\Users\\admin\\.gemini\\antigravity-ide\\brain\\0bb787de-2ce2-44cd-8bf5-40a5a836034f\\hotel_painting_bg_1792163772122.jpg';
if (! file_exists($bgTarget) && file_exists($bgSource)) {
    if (! is_dir(public_path('images'))) {
        @mkdir(public_path('images'), 0755, true);
    }
    @copy($bgSource, $bgTarget);
}

// Trang chủ & Xem chi tiết phòng
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/rooms/{id}', [HomeController::class, 'show'])->name('rooms.show');
Route::post('/rooms/{id}/book', [BookingController::class, 'store'])->middleware('auth')->name('rooms.book');
Route::post('/promo-codes/validate', [BookingController::class, 'validatePromoCode'])->name('promo-codes.validate');
Route::post('/rooms/{id}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
Route::post('/reviews/{id}/helpful', [ReviewController::class, 'toggleHelpful'])->name('reviews.helpful')->whereNumber('id');

Route::get('/chatbot', [ChatbotController::class, 'index'])->name('chatbot');
Route::post('/chatbot/send', [ChatbotController::class, 'send'])
    ->middleware('throttle:20,1') // tối đa 20 tin/phút, chống spam
    ->name('chatbot.send');
Route::post('/chatbot/reset', [ChatbotController::class, 'reset'])
    ->name('chatbot.reset');

Route::post('/webhooks/sepay', [PaymentWebhookController::class, 'sepay'])->name('webhooks.sepay');

// Đặt chỗ của tôi, Giao dịch & Hoàn tiền (Khách hàng)
Route::middleware('auth')->group(function () {
    Route::get('/my-bookings', [CustomerBookingController::class, 'index'])->name('my.bookings');
    Route::get('/payments/vietqr/{id}/status', [PaymentWebhookController::class, 'status'])->name('payments.vietqr.status')->whereNumber('id');
    Route::post('/my-bookings/{id}/cancel', [CustomerBookingController::class, 'cancel'])->name('my.bookings.cancel');
    Route::post('/my-bookings/confirm-payment-notification', [CustomerBookingController::class, 'confirmPaymentNotification'])->name('my.bookings.confirm-payment-notification');
    Route::get('/my-transactions', [CustomerBookingController::class, 'transactions'])->name('my.transactions');
    Route::get('/my-refunds', [CustomerBookingController::class, 'refunds'])->name('my.refunds');
    Route::post('/my-refunds', [CustomerBookingController::class, 'storeRefund'])->name('my.refunds.store');
    Route::get('/my-vouchers', [CustomerBookingController::class, 'vouchers'])->name('my.vouchers');
});

// Trang dashboard cá nhân (Admin tự chuyển sang Hotel PMS Dashboard)
Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user && $user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Nhóm các route dành riêng cho Admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // 1. Dashboard tổng quan, công suất phòng & xuất báo cáo
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/export', [AdminDashboardController::class, 'exportCsv'])->name('dashboard.export');
    Route::get('/check-in-out', [AdminDashboardController::class, 'checkInOut'])->name('checkin-out.index');
    Route::get('/staying-guests', [AdminDashboardController::class, 'stayingGuests'])->name('staying-guests.index');
    Route::get('/booking-calendar', [AdminDashboardController::class, 'bookingCalendar'])->name('booking-calendar.index');
    Route::get('/room-status', [AdminDashboardController::class, 'roomStatus'])->name('room-status.index');
    Route::get('/services-invoices', [AdminDashboardController::class, 'servicesInvoices'])->name('services-invoices.index');
    Route::post('/services-invoices/services', [AdminDashboardController::class, 'storeService'])->name('services-invoices.services.store');
    Route::get('/refunds', [AdminRefundController::class, 'index'])->name('refunds.index');
    Route::post('/refunds/{id}/approve', [AdminRefundController::class, 'approve'])->name('refunds.approve')->whereNumber('id');
    Route::post('/refunds/{id}/complete', [AdminRefundController::class, 'complete'])->name('refunds.complete')->whereNumber('id');
    Route::post('/refunds/{id}/reject', [AdminRefundController::class, 'reject'])->name('refunds.reject')->whereNumber('id');
    Route::get('/activities', [AdminDashboardController::class, 'activities'])->name('activities.index');

    // 2. Quản lý phòng hợp nhất (Hạng phòng & Sơ đồ Phòng vật lý)
    Route::delete('room-types/media/{mediaId}', [AdminRoomTypeController::class, 'deleteMedia'])->name('room-types.delete-media')->whereNumber('mediaId');
    Route::post('room-types/{id}/add-rooms', [AdminRoomTypeController::class, 'addRooms'])->name('room-types.add-rooms')->whereNumber('id');
    Route::post('room-types/room/{roomId}/status', [AdminRoomTypeController::class, 'updateRoomStatus'])->name('room-types.update-room-status')->whereNumber('roomId');
    Route::delete('room-types/room/{roomId}', [AdminRoomTypeController::class, 'deleteRoom'])->name('room-types.delete-room')->whereNumber('roomId');
    Route::resource('room-types', AdminRoomTypeController::class);

    // 3. Admin CRUD Phòng cụ thể (số phòng, tầng, trạng thái...)
    Route::resource('rooms', AdminRoomController::class);

    // 4. Admin Quản lý Đặt phòng (xem danh sách, xác nhận, hủy, check-in, check-out, xóa)
    Route::get('/reservations', [AdminReservationController::class, 'index'])->name('reservations.index');
    Route::match(['POST', 'DELETE'], '/reservations/delete-all', [AdminReservationController::class, 'deleteAll'])->name('reservations.delete-all');
    Route::post('/reservations/bulk-delete', [AdminReservationController::class, 'bulkDelete'])->name('reservations.bulk-delete');
    Route::get('/reservations/{id}', [AdminReservationController::class, 'show'])->name('reservations.show')->whereNumber('id');
    Route::post('/reservations/{id}/confirm', [AdminReservationController::class, 'confirm'])->name('reservations.confirm')->whereNumber('id');
    Route::post('/reservations/{id}/confirm-payment', [AdminReservationController::class, 'confirmPayment'])->name('reservations.confirm-payment')->whereNumber('id');
    Route::post('/reservations/{id}/cancel', [AdminReservationController::class, 'cancel'])->name('reservations.cancel')->whereNumber('id');
    Route::post('/reservations/{id}/check-in', [AdminReservationController::class, 'checkIn'])->name('reservations.check-in')->whereNumber('id');
    Route::post('/reservations/{id}/check-out', [AdminReservationController::class, 'checkOut'])->name('reservations.check-out')->whereNumber('id');
    Route::delete('/reservations/{id}', [AdminReservationController::class, 'destroy'])->name('reservations.destroy')->whereNumber('id');

    // 5. Admin Quản lý Đánh giá & Bình luận trong Database
    Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
    Route::match(['POST', 'DELETE'], '/reviews/delete-all', [AdminReviewController::class, 'deleteAll'])->name('reviews.delete-all');
    Route::post('/reviews/bulk-delete', [AdminReviewController::class, 'bulkDelete'])->name('reviews.bulk-delete');
    Route::delete('/reviews/{id}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy')->whereNumber('id');

    // 6. Admin Quản lý Tài khoản / Người dùng trong Database
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::delete('/users/{id}', [AdminUserController::class, 'destroy'])->name('users.destroy')->whereNumber('id');
    Route::post('/users/{id}/role', [AdminUserController::class, 'updateRole'])->name('users.role')->whereNumber('id');
    Route::post('/users/promote-by-email', [AdminUserController::class, 'promoteByEmail'])->name('users.promote-by-email');
    Route::post('/users/clean-non-admin', [AdminUserController::class, 'cleanNonAdmin'])->name('users.clean-non-admin');

    // 7. Admin Tổng quan Cơ sở dữ liệu (Database Overview)
    Route::get('/database', [AdminUserController::class, 'databaseOverview'])->name('database.index');

    // 8. Admin Thư viện ảnh tập trung (Media Library)
    Route::get('/media', [AdminMediaController::class, 'index'])->name('media.index');
    Route::post('/media/upload', [AdminMediaController::class, 'upload'])->name('media.upload');
    Route::post('/media/bulk-delete', [AdminMediaController::class, 'bulkDelete'])->name('media.bulk-delete');
    Route::get('/media/picker', [AdminMediaController::class, 'picker'])->name('media.picker');
    Route::post('/media/{id}/featured', [AdminMediaController::class, 'toggleFeatured'])->name('media.featured')->whereNumber('id');
    Route::put('/media/{id}', [AdminMediaController::class, 'update'])->name('media.update')->whereNumber('id');
    Route::delete('/media/{id}', [AdminMediaController::class, 'destroy'])->name('media.destroy')->whereNumber('id');
});
