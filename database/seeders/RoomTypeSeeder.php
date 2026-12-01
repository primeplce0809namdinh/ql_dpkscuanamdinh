<?php

namespace Database\Seeders;

use App\Models\RoomType;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class RoomTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonPath = base_path('crawled_hotels.json');
        if (!File::exists($jsonPath)) {
            return;
        }

        // Đảm bảo cấu trúc cột có sẵn
        if (Schema::hasTable('room_types')) {
            $missing = [];
            foreach (['bed_type', 'size_sqm', 'view_type', 'amenities'] as $col) {
                if (!Schema::hasColumn('room_types', $col)) {
                    $missing[] = $col;
                }
            }
            if (!empty($missing)) {
                Schema::table('room_types', function (Blueprint $table) {
                    if (!Schema::hasColumn('room_types', 'bed_type')) {
                        $table->string('bed_type')->nullable()->after('capacity');
                    }
                    if (!Schema::hasColumn('room_types', 'size_sqm')) {
                        $table->integer('size_sqm')->nullable()->after('bed_type');
                    }
                    if (!Schema::hasColumn('room_types', 'view_type')) {
                        $table->string('view_type')->nullable()->after('size_sqm');
                    }
                    if (!Schema::hasColumn('room_types', 'amenities')) {
                        $table->text('amenities')->nullable()->after('view_type');
                    }
                });
            }
        }

        $records = json_decode(File::get($jsonPath), true);
        if (empty($records) || !is_array($records)) {
            return;
        }

        $hasBedType = Schema::hasColumn('room_types', 'bed_type');
        $hasSizeSqm = Schema::hasColumn('room_types', 'size_sqm');
        $hasViewType = Schema::hasColumn('room_types', 'view_type');
        $hasAmenities = Schema::hasColumn('room_types', 'amenities');

        foreach ($records as $index => $item) {
            $data = [
                'name' => $item['name'],
                'category' => $item['category'] ?? 'Tiêu chuẩn',
                'description' => $item['description'] ?? null,
                'location' => $item['location'] ?? 'Việt Nam',
                'price_per_day' => $item['price_per_day'] ?? 500000,
                'price_per_week' => $item['price_per_week'] ?? 3000000,
                'price_per_month' => $item['price_per_month'] ?? 10000000,
                'capacity' => $item['capacity'] ?? 2,
                'image' => $item['image'] ?? null,
                'rating' => $item['rating'] ?? 4.8,
            ];

            if ($hasBedType) {
                $data['bed_type'] = $item['bed_type'] ?? '1 Giường Đôi';
            }
            if ($hasSizeSqm) {
                $data['size_sqm'] = $item['size_sqm'] ?? 30;
            }
            if ($hasViewType) {
                $data['view_type'] = $item['view_type'] ?? 'Hướng nhìn thành phố';
            }
            if ($hasAmenities) {
                $data['amenities'] = is_array($item['amenities']) ? json_encode($item['amenities'], JSON_UNESCAPED_UNICODE) : $item['amenities'];
            }

            RoomType::firstOrCreate(['id' => $index + 1], $data);
        }
    }
}
