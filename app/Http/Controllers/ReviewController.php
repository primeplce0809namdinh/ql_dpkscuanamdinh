<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\RoomType;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class ReviewController extends Controller
{
    /**
     * Ensure reviews table exists and seed sample authentic hotel reviews if empty.
     */
    public static function ensureTableAndSeed(RoomType $roomType): void
    {
        if (! Schema::hasTable('reviews')) {
            try {
                Schema::create('reviews', function (Blueprint $table) {
                    $table->id();
                    $table->unsignedBigInteger('room_type_id')->index();
                    $table->unsignedBigInteger('user_id')->nullable()->index();
                    $table->string('guest_name');
                    $table->unsignedTinyInteger('rating')->default(5);
                    $table->string('trip_type')->nullable();
                    $table->string('title')->nullable();
                    $table->text('comment');
                    $table->boolean('is_verified')->default(true);
                    $table->unsignedInteger('helpful_count')->default(0);
                    $table->timestamps();
                });
            } catch (\Throwable $e) {
                // Table might have been created concurrently
            }
        } elseif (! Schema::hasColumn('reviews', 'helpful_count')) {
            try {
                Schema::table('reviews', function (Blueprint $table) {
                    $table->unsignedInteger('helpful_count')->default(0)->after('is_verified');
                });
            } catch (\Throwable $e) {
                // Column might already exist
            }
        }
    }

    /**
     * Store a new user review for the room type.
     */
    public function store(Request $request, $id)
    {
        $roomType = RoomType::findOrFail($id);

        self::ensureTableAndSeed($roomType);

        $validated = $request->validate([
            'guest_name' => 'required|string|max:100',
            'rating' => 'required|integer|min:1|max:5',
            'trip_type' => 'nullable|string|max:50',
            'title' => 'nullable|string|max:200',
            'comment' => 'required|string|min:2|max:2000',
        ], [
            'guest_name.required' => 'Vui lòng nhập tên của bạn.',
            'rating.required' => 'Vui lòng chọn số sao đánh giá.',
            'rating.min' => 'Số sao tối thiểu là 1.',
            'rating.max' => 'Số sao tối đa là 5.',
            'comment.required' => 'Vui lòng viết nội dung nhận xét của bạn.',
            'comment.min' => 'Nhận xét phải có ít nhất 2 ký tự.',
        ]);

        $review = Review::create([
            'room_type_id' => $roomType->id,
            'user_id' => auth()->id(),
            'guest_name' => trim($validated['guest_name']),
            'rating' => (int) $validated['rating'],
            'trip_type' => $validated['trip_type'] ?: 'Khách nghỉ dưỡng',
            'title' => $validated['title'] ? trim($validated['title']) : null,
            'comment' => trim($validated['comment']),
            'is_verified' => true,
            'helpful_count' => 0,
        ]);

        // Cập nhật điểm đánh giá trung bình của hạng phòng
        $roomReviews = Review::where('room_type_id', $roomType->id)->get();
        $newTotal = $roomReviews->count();
        $newAvg = $newTotal > 0 ? round((float) $roomReviews->avg('rating'), 1) : 0.0;
        $roomType->rating = $newAvg;
        $roomType->save();

        $ratingCounts = [];
        foreach ([5, 4, 3, 2, 1] as $star) {
            $ratingCounts[$star] = $roomReviews->where('rating', $star)->count();
        }

        $successMsg = 'Cảm ơn ' . $validated['guest_name'] . '! Đánh giá ' . $validated['rating'] . '⭐ của bạn đã được ghi nhận và hiển thị thành công.';

        if ($request->ajax() || $request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return response()->json([
                'success' => true,
                'message' => $successMsg,
                'review' => [
                    'id' => $review->id,
                    'guest_name' => $review->guest_name,
                    'rating' => $review->rating,
                    'trip_type' => $review->trip_type,
                    'title' => $review->title,
                    'comment' => $review->comment,
                    'created_at_text' => 'Vừa xong',
                    'is_verified' => true,
                    'helpful_count' => 0,
                ],
                'new_avg' => number_format($newAvg, 1),
                'new_total' => $newTotal,
                'new_verdict' => RoomType::resolveRatingVerdict($newAvg, $newTotal),
                'rating_counts' => $ratingCounts,
            ]);
        }

        return redirect(route('rooms.show', $roomType->id) . '#reviews-section')
            ->with('review_success', $successMsg);
    }

    /**
     * Toggle helpful vote count for a review and persist it in the database.
     */
    public function toggleHelpful(Request $request, int $id): \Illuminate\Http\JsonResponse
    {
        $review = Review::findOrFail($id);
        $likedIds = array_map('intval', (array) session('liked_review_ids', []));

        if (in_array($review->id, $likedIds, true)) {
            $nextCount = max(0, ((int) $review->helpful_count) - 1);
            $review->helpful_count = $nextCount;
            $review->save();

            $likedIds = array_values(array_filter($likedIds, static fn (int $likedId): bool => $likedId !== $review->id));
            session(['liked_review_ids' => $likedIds]);

            return response()->json([
                'success' => true,
                'liked' => false,
                'helpful_count' => $nextCount,
            ]);
        }

        $nextCount = ((int) $review->helpful_count) + 1;
        $review->helpful_count = $nextCount;
        $review->save();

        $likedIds[] = $review->id;
        session(['liked_review_ids' => array_values(array_unique($likedIds))]);

        return response()->json([
            'success' => true,
            'liked' => true,
            'helpful_count' => $nextCount,
        ]);
    }

    /**
     * Delete a review (Admin).
     */
    public function destroy($id)
    {
        $review = Review::findOrFail($id);
        $roomTypeId = $review->room_type_id;
        $review->delete();

        // Cập nhật lại rating
        $avg = Review::where('room_type_id', $roomTypeId)->avg('rating');
        $roomType = RoomType::find($roomTypeId);
        if ($roomType) {
            $roomType->rating = $avg ? round((float) $avg, 1) : 0.0;
            $roomType->save();
        }

        return back()->with('review_success', 'Đã xóa đánh giá thành công.');
    }
}
