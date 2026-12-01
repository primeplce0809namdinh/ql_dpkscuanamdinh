<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\RoomType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReviewController extends Controller
{
    /**
     * Display a listing of all reviews and comments stored in the database.
     */
    public function index(Request $request): View
    {
        $query = Review::with(['roomType', 'user']);

        // Tìm kiếm theo tên khách, tiêu đề hoặc nội dung bình luận
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('guest_name', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('comment', 'like', "%{$search}%");
            });
        }

        // Lọc theo số sao
        if ($request->filled('rating')) {
            $query->where('rating', (int) $request->rating);
        }

        // Lọc theo hạng phòng
        if ($request->filled('room_type_id')) {
            $query->where('room_type_id', (int) $request->room_type_id);
        }

        $reviews = $query->latest('id')->paginate(12)->withQueryString();

        $stats = [
            'total' => Review::count(),
            'avg_rating' => round((float) Review::avg('rating') ?: 5.0, 1),
            'five_star' => Review::where('rating', 5)->count(),
            'with_account' => Review::whereNotNull('user_id')->count(),
        ];

        $roomTypes = RoomType::select('id', 'name')->orderBy('name')->get();

        return view('admin.reviews.index', compact('reviews', 'stats', 'roomTypes'));
    }

    /**
     * Delete a single review/comment from the database.
     */
    public function destroy(int|string $id): RedirectResponse
    {
        // An toàn tuyệt đối: nếu route khớp chuỗi 'delete-all', chuyển hướng xóa toàn bộ
        if ($id === 'delete-all') {
            return $this->deleteAll();
        }

        $review = Review::find($id);
        if (! $review) {
            return back()->with('info', 'Bình luận này không tồn tại hoặc đã được xóa trước đó.');
        }

        $roomTypeId = $review->room_type_id;
        $guestName = $review->guest_name;

        $review->delete();

        // Tự động tính toán lại điểm rating trung bình của loại phòng
        $this->recalculateRoomRating($roomTypeId);

        return back()->with('success', "Đã xóa bình luận của [{$guestName}] khỏi cơ sở dữ liệu thành công!");
    }

    /**
     * Bulk delete selected reviews from the database.
     */
    public function bulkDelete(Request $request): RedirectResponse
    {
        $ids = $request->input('ids', []);
        if (empty($ids) || ! is_array($ids)) {
            return back()->with('error', 'Vui lòng chọn ít nhất một bình luận để xóa!');
        }

        $roomTypeIds = Review::whereIn('id', $ids)->pluck('room_type_id')->unique();
        $count = Review::whereIn('id', $ids)->delete();

        foreach ($roomTypeIds as $rtId) {
            $this->recalculateRoomRating($rtId);
        }

        return back()->with('success', "Đã xóa thành công {$count} bình luận được chọn khỏi cơ sở dữ liệu!");
    }

    /**
     * Delete ALL reviews from the database.
     */
    public function deleteAll(): RedirectResponse
    {
        $count = Review::count();

        DB::transaction(function () {
            Review::query()->delete();
            RoomType::query()->update(['rating' => 0]);
        });

        return back()->with('success', "Đã dọn sạch toàn bộ {$count} bình luận/đánh giá khỏi cơ sở dữ liệu thành công!");
    }

    /**
     * Recalculate and update the average rating for a room type.
     */
    private function recalculateRoomRating(int $roomTypeId): void
    {
        $roomType = RoomType::find($roomTypeId);
        if ($roomType) {
            $avg = Review::where('room_type_id', $roomTypeId)->avg('rating');
            $roomType->rating = $avg ? round((float) $avg, 1) : 0;
            $roomType->save();
        }
    }
}

