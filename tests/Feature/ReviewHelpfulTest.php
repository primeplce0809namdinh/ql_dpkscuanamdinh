<?php

namespace Tests\Feature;

use App\Models\Review;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewHelpfulTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_review_starts_with_zero_helpful_likes_and_persists_real_votes(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $roomType = RoomType::create([
            'name' => 'La Casa Hanoi Hotel - Classic Garden View',
            'category' => 'Cao cấp',
            'location' => 'Hanoi, VN',
            'price_per_day' => 1450000,
            'capacity' => 2,
        ]);

        $storeResponse = $this->actingAs($user)->postJson(route('reviews.store', $roomType->id), [
            'guest_name' => $user->name,
            'rating' => 5,
            'trip_type' => 'Cặp đôi',
            'title' => 'Sạch sẽ',
            'comment' => 'Phòng đẹp và yên tĩnh',
        ]);

        $storeResponse->assertOk();
        $storeResponse->assertJsonPath('review.helpful_count', 0);

        $review = Review::first();
        $this->assertNotNull($review);
        $this->assertSame(0, (int) $review->helpful_count);

        $pageBeforeVote = $this->get(route('rooms.show', $roomType->id));
        $pageBeforeVote->assertOk();
        $pageBeforeVote->assertSee('Hữu ích (<span class="like-count">0</span>)', false);

        $voteUp = $this->actingAs($user)->postJson(route('reviews.helpful', $review->id));
        $voteUp->assertOk()->assertJson([
            'success' => true,
            'liked' => true,
            'helpful_count' => 1,
        ]);

        $review->refresh();
        $this->assertSame(1, (int) $review->helpful_count);

        $pageAfterVote = $this->actingAs($user)->get(route('rooms.show', $roomType->id));
        $pageAfterVote->assertOk();
        $pageAfterVote->assertSee('Hữu ích (<span class="like-count">1</span>)', false);

        $voteDown = $this->actingAs($user)->postJson(route('reviews.helpful', $review->id));
        $voteDown->assertOk()->assertJson([
            'success' => true,
            'liked' => false,
            'helpful_count' => 0,
        ]);
    }
}
