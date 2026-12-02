<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Tạo hoặc cập nhật tài khoản Quản trị viên (Admin)
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('12345678'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // Tạo tài khoản Khách hàng mẫu
        User::firstOrCreate(
            ['email' => 'customer@gmail.com'],
            [
                'name' => 'Nguyễn Văn Khách',
                'password' => bcrypt('password'),
                'role' => 'customer',
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'),
                'role' => 'customer',
                'email_verified_at' => now(),
            ]
        );

        $roomTypes = [
            [
                'name' => 'Khách sạn Mường Thanh - Phòng Tiêu Chuẩn',
                'category' => 'Tiêu chuẩn',
                'description' => 'Phòng tiêu chuẩn thoải mái với đầy đủ tiện nghi cơ bản dành cho 2 người.',
                'location' => 'Nha Trang, Việt Nam',
                'price_per_day' => 500000,
                'price_per_week' => 3000000,
                'price_per_month' => 10000000,
                'capacity' => 2,
                'image' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=1200&q=80',
                'rating' => 4.2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'InterContinental - Deluxe City View',
                'category' => 'Cao cấp',
                'description' => 'Tầm nhìn tuyệt đẹp ra thành phố, không gian rộng rãi và thoáng đãng.',
                'location' => 'TP. Hồ Chí Minh, Việt Nam',
                'price_per_day' => 1500000,
                'price_per_week' => 9000000,
                'price_per_month' => 30000000,
                'capacity' => 2,
                'image' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=1200&q=80',
                'rating' => 4.6,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Khách sạn Vinpearl Luxury - Grand Executive Suite',
                'category' => 'Thương gia',
                'description' => 'Phòng khách sạn Executive Suite cao cấp chuẩn 5 sao, nội thất tinh tế cùng không gian tiếp khách và làm việc sang trọng.',
                'location' => 'Đà Nẵng, Việt Nam',
                'price_per_day' => 4500000,
                'price_per_week' => 28000000,
                'price_per_month' => 90000000,
                'capacity' => 4,
                'image' => 'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?auto=format&fit=crop&w=1200&q=80',
                'rating' => 4.9,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Khách sạn JW Marriott - Presidential Suite',
                'category' => 'Hạng sang',
                'description' => 'Phòng Tổng Thống sang trọng bậc nhất tại khách sạn 5 sao quốc tế, quản gia riêng 24/7 và tiện nghi đẳng cấp thượng lưu.',
                'location' => 'Phú Quốc, Việt Nam',
                'price_per_day' => 12000000,
                'price_per_week' => 75000000,
                'price_per_month' => 250000000,
                'capacity' => 6,
                'image' => 'https://images.unsplash.com/photo-1590490359683-658d3d23f972?auto=format&fit=crop&w=1200&q=80',
                'rating' => 5.0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Khách sạn Sofitel Legend Metropole - Opera Wing',
                'category' => 'Cao cấp',
                'description' => 'Phòng khách sạn di sản Pháp hơn 120 năm tuổi giữa lòng thủ đô Hà Nội, kiến trúc Đông Dương quý phái và thanh lịch.',
                'location' => 'Hà Nội, Việt Nam',
                'price_per_day' => 5500000,
                'price_per_week' => 35000000,
                'price_per_month' => 110000000,
                'capacity' => 2,
                'image' => 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=1200&q=80',
                'rating' => 4.8,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Khách sạn Sheraton - Royal King Suite',
                'category' => 'Siêu cao cấp',
                'description' => 'Phòng khách sạn hạng Royal Suite không gian rộng rãi, trang thiết bị nội thất thông minh cùng phòng tắm cẩm thạch ngắm vịnh biển.',
                'location' => 'Ninh Thuận, Việt Nam',
                'price_per_day' => 25000000,
                'price_per_week' => 160000000,
                'price_per_month' => 500000000,
                'capacity' => 3,
                'image' => 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=1200&q=80',
                'rating' => 5.0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Khách sạn The Reverie Saigon - Panorama Suite',
                'category' => 'Siêu cao cấp',
                'description' => 'Phòng khách sạn 6 sao với tầm nhìn 360 độ ngắm trọn sông Sài Gòn, nội thất Italia dát vàng sang trọng bậc nhất.',
                'location' => 'TP. Hồ Chí Minh, Việt Nam',
                'price_per_day' => 15000000,
                'price_per_week' => 95000000,
                'price_per_month' => 300000000,
                'capacity' => 4,
                'image' => 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=1200&q=80',
                'rating' => 4.9,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Khách sạn Meliá - Deluxe Grand Room',
                'category' => 'Cao cấp',
                'description' => 'Phòng khách sạn hiện đại phong cách châu Âu trang nhã, giường King êm ái cùng đầy đủ tiện nghi chuẩn quốc tế.',
                'location' => 'Đà Nẵng, Việt Nam',
                'price_per_day' => 2200000,
                'price_per_week' => 14000000,
                'price_per_month' => 45000000,
                'capacity' => 2,
                'image' => 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?auto=format&fit=crop&w=1200&q=80',
                'rating' => 4.5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Khách sạn FLC Grand Hotel - Standard Studio',
                'category' => 'Tiêu chuẩn',
                'description' => 'Phòng khách sạn Studio thông minh tối ưu không gian, view đồi xanh nhìn về vịnh kỳ quan, thích hợp công tác và du lịch.',
                'location' => 'Hạ Long, Việt Nam',
                'price_per_day' => 850000,
                'price_per_week' => 5500000,
                'price_per_month' => 18000000,
                'capacity' => 2,
                'image' => 'https://images.unsplash.com/photo-1560662105-57f8ad6ae2d1?auto=format&fit=crop&w=1200&q=80',
                'rating' => 4.1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Khách sạn Colline Đà Lạt - Deluxe Premium Room',
                'category' => 'Cao cấp',
                'description' => 'Khách sạn 4 sao ngay trung tâm phố núi Đà Lạt, phòng ngủ ấm áp sàn gỗ cao cấp với hệ thống điều hòa 2 chiều và bồn tắm đứng.',
                'location' => 'Đà Lạt, Việt Nam',
                'price_per_day' => 1800000,
                'price_per_week' => 11000000,
                'price_per_month' => 38000000,
                'capacity' => 2,
                'image' => 'https://images.unsplash.com/photo-1616046229478-9901c5536a45?auto=format&fit=crop&w=1200&q=80',
                'rating' => 4.8,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Khách sạn Silk Path Grand Sa Pa - Classic King Room',
                'category' => 'Cao cấp',
                'description' => 'Khách sạn 5 sao giữa lòng thị xã Sa Pa, phòng nghỉ ấm áp có hệ thống sưởi thông minh, ban công nhìn ra mây trắng.',
                'location' => 'Sa Pa, Việt Nam',
                'price_per_day' => 1200000,
                'price_per_week' => 7500000,
                'price_per_month' => 26000000,
                'capacity' => 2,
                'image' => 'https://images.unsplash.com/photo-1540518614846-7ede433c4ef0?auto=format&fit=crop&w=1200&q=80',
                'rating' => 4.7,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Khách sạn The Imperial Vũng Tàu - King Luxury Suite',
                'category' => 'Hạng sang',
                'description' => 'Phòng khách sạn phong cách cổ điển hoàng gia Anh Quốc tại Vũng Tàu, giường ngủ King đệm gấm hoàng gia sang trọng.',
                'location' => 'Vũng Tàu, Việt Nam',
                'price_per_day' => 8500000,
                'price_per_week' => 52000000,
                'price_per_month' => 170000000,
                'capacity' => 6,
                'image' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=1200&q=80',
                'rating' => 4.9,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        $jsonPath = base_path('crawled_hotels.json');
        if (\Illuminate\Support\Facades\File::exists($jsonPath)) {
            $this->call([
                RoomTypeSeeder::class,
                RoomSeeder::class,
            ]);
        } else {
            foreach ($roomTypes as $rtData) {
                \App\Models\RoomType::firstOrCreate(['name' => $rtData['name']], $rtData);
            }

            // Tạo các phòng cụ thể cho mỗi loại phòng
            $allRoomTypes = \App\Models\RoomType::all();
            foreach ($allRoomTypes as $rt) {
                for ($i = 1; $i <= 3; $i++) {
                    $roomNumber = ($rt->id * 100) + $i;
                    \App\Models\Room::firstOrCreate(
                        ['room_number' => (string)$roomNumber],
                        [
                            'room_type_id' => $rt->id,
                            'floor' => 'Tầng ' . $rt->id,
                            'status' => 'Clean',
                        ]
                    );
                }
            }
        }

        // Tạo danh mục dịch vụ & dịch vụ mẫu
        $cat = \App\Models\ServiceCategory::firstOrCreate(['name' => 'Ẩm thực & Tiện ích'], ['description' => 'Dịch vụ ăn uống và hỗ trợ']);
        \App\Models\Service::firstOrCreate(['name' => 'Buffet sáng cao cấp'], ['service_category_id' => $cat->id, 'price' => 150000]);
        \App\Models\Service::firstOrCreate(['name' => 'Xe đưa đón sân bay'], ['service_category_id' => $cat->id, 'price' => 300000]);
        \App\Models\Service::firstOrCreate(['name' => 'Dịch vụ giặt ủi lấy ngay'], ['service_category_id' => $cat->id, 'price' => 100000]);

        // Gieo dữ liệu thư viện ảnh tập trung (13 thư mục chuẩn khách sạn)
        $this->call(MediaFileSeeder::class);
    }
}
