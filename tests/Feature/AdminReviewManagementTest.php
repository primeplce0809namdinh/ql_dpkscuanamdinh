<?php

namespace Tests\Feature;

use App\Models\Review;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminReviewManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_reviews_page_separates_bulk_and_single_delete_forms(): void
    {
        $admin = User::factory()->admin()->create();
        $roomType = RoomType::create([
            'name' => 'Asia Hotel Hue - Junior Suite',
            'category' => 'Cao cấp',
            'location' => 'Hue, VN',
            'price_per_day' => 1650000,
            'capacity' => 2,
            'rating' => 5,
        ]);

        $review = Review::create([
            'room_type_id' => $roomType->id,
            'guest_name' => 'leminhtung',
            'rating' => 5,
            'title' => 'oke',
            'comment' => 'phong dep',
            'is_verified' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.reviews.index'));
        $response->assertOk();

        $html = $response->getContent();
        $bulkFormStart = strpos($html, 'id="bulkDeleteForm"');
        $bulkFormEnd = strpos($html, '</form>', (int) $bulkFormStart);
        $tableStart = strpos($html, '<table');

        $this->assertNotFalse($bulkFormStart);
        $this->assertNotFalse($bulkFormEnd);
        $this->assertNotFalse($tableStart);
        $this->assertLessThan($tableStart, $bulkFormEnd);
        $response->assertSee('form="bulkDeleteForm"', false);
        $response->assertSee(route('admin.reviews.destroy', $review->id), false);
    }

    public function test_admin_can_delete_single_review_and_bulk_delete_reviews(): void
    {
        $admin = User::factory()->admin()->create();
        $roomType = RoomType::create([
            'name' => 'La Casa Hanoi Hotel - Classic Garden View',
            'category' => 'Cao cấp',
            'location' => 'Hanoi, VN',
            'price_per_day' => 1450000,
            'capacity' => 2,
            'rating' => 4,
        ]);

        $reviewOne = Review::create([
            'room_type_id' => $roomType->id,
            'guest_name' => 'Khách 1',
            'rating' => 5,
            'comment' => 'Rất tốt',
        ]);
        $reviewTwo = Review::create([
            'room_type_id' => $roomType->id,
            'guest_name' => 'Khách 2',
            'rating' => 3,
            'comment' => 'Tạm ổn',
        ]);
        $reviewThree = Review::create([
            'room_type_id' => $roomType->id,
            'guest_name' => 'Khách 3',
            'rating' => 4,
            'comment' => 'Khá hài lòng',
        ]);

        $singleResponse = $this->actingAs($admin)->delete(route('admin.reviews.destroy', $reviewOne->id));
        $singleResponse->assertRedirect();
        $this->assertDatabaseMissing('reviews', ['id' => $reviewOne->id]);
        $this->assertSame(3.5, (float) $roomType->fresh()->rating);

        $bulkResponse = $this->actingAs($admin)->post(route('admin.reviews.bulk-delete'), [
            'ids' => [$reviewTwo->id, $reviewThree->id],
        ]);
        $bulkResponse->assertRedirect();
        $this->assertDatabaseMissing('reviews', ['id' => $reviewTwo->id]);
        $this->assertDatabaseMissing('reviews', ['id' => $reviewThree->id]);
        $this->assertSame(0.0, (float) $roomType->fresh()->rating);
    }
}
