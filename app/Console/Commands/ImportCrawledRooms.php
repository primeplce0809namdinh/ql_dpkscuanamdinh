<?php

namespace App\Console\Commands;

use App\Models\ReservationRoom;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Console\Command;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class ImportCrawledRooms extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'rooms:import-crawled {--clean : Xóa toàn bộ phòng cũ và thay thế hoàn toàn bằng 600 phòng mới}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import 600 khách sạn và tạo phòng vật lý từ file crawled_hotels.json vào CSDL';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $jsonPath = base_path('crawled_hotels.json');
        if (!File::exists($jsonPath)) {
            $this->error("Không tìm thấy file: {$jsonPath}");

            return Command::FAILURE;
        }

        $records = json_decode(File::get($jsonPath), true);
        if (empty($records) || !is_array($records)) {
            $this->error('Dữ liệu trong crawled_hotels.json không hợp lệ hoặc rỗng!');

            return Command::FAILURE;
        }

        $totalCount = count($records);
        $this->info("Bắt đầu xử lý {$totalCount} khách sạn từ crawled_hotels.json...");

        // 1. Tự động kiểm tra và thêm các cột chi tiết nếu CSDL chưa chạy migration
        if (Schema::hasTable('room_types')) {
            $missingColumns = [];
            foreach (['bed_type', 'size_sqm', 'view_type', 'amenities'] as $col) {
                if (!Schema::hasColumn('room_types', $col)) {
                    $missingColumns[] = $col;
                }
            }

            if (!empty($missingColumns)) {
                $this->info('Đang tự động bổ sung các cột còn thiếu vào bảng room_types: ' . implode(', ', $missingColumns));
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
                $this->info('Đã cập nhật cấu trúc bảng room_types thành công.');
            }
        }

        $clean = $this->option('clean') || $this->confirm('Bạn có muốn xóa toàn bộ các phòng và hạng phòng cũ để thay thế hoàn toàn không?', true);

        if ($clean) {
            $this->warn('Đang làm sạch dữ liệu phòng cũ...');
            DB::statement('SET FOREIGN_KEY_CHECKS = 0;');
            ReservationRoom::truncate();
            Room::truncate();
            RoomType::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS = 1;');
            $this->info('Đã xóa sạch dữ liệu phòng cũ thành công.');
        }

        $this->output->progressStart($totalCount);
        $createdRoomsCount = 0;

        $hasBedType = Schema::hasColumn('room_types', 'bed_type');
        $hasSizeSqm = Schema::hasColumn('room_types', 'size_sqm');
        $hasViewType = Schema::hasColumn('room_types', 'view_type');
        $hasAmenities = Schema::hasColumn('room_types', 'amenities');

        DB::beginTransaction();
        try {
            foreach ($records as $index => $item) {
                $rtId = $index + 1;

                $roomTypeData = [
                    'id' => $rtId,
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
                    $roomTypeData['bed_type'] = $item['bed_type'] ?? '1 Giường Đôi';
                }
                if ($hasSizeSqm) {
                    $roomTypeData['size_sqm'] = $item['size_sqm'] ?? 30;
                }
                if ($hasViewType) {
                    $roomTypeData['view_type'] = $item['view_type'] ?? 'Hướng nhìn thành phố';
                }
                if ($hasAmenities) {
                    $roomTypeData['amenities'] = is_array($item['amenities']) ? json_encode($item['amenities'], JSON_UNESCAPED_UNICODE) : $item['amenities'];
                }

                $rt = RoomType::create($roomTypeData);

                // Tạo 2 phòng vật lý cho mỗi hạng phòng để khách hàng có thể đặt phòng ngay lập tức
                $floorNum = (($rtId - 1) % 9) + 1;
                for ($i = 1; $i <= 2; $i++) {
                    Room::create([
                        'room_type_id' => $rt->id,
                        'room_number' => (string) ($rtId * 100 + $i),
                        'floor' => "Tầng {$floorNum}",
                        'status' => 'Clean',
                    ]);
                    $createdRoomsCount++;
                }

                $this->output->progressAdvance();
            }

            DB::commit();
            $this->output->progressFinish();
            $this->newLine();
            $this->info('✅ ĐÃ THAY THẾ TOÀN BỘ PHÒNG THÀNH CÔNG!');
            $this->line("• Số hạng phòng (RoomType) mới: {$totalCount}");
            $this->line("• Số phòng vật lý (Room) sẵn sàng đặt: {$createdRoomsCount}");

            return Command::SUCCESS;
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->error('Lỗi trong quá trình import: ' . $e->getMessage());

            return Command::FAILURE;
        }
    }
}
