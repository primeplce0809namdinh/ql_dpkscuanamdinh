<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $allRoomTypes = RoomType::all();
        foreach ($allRoomTypes as $rt) {
            $floorNum = (($rt->id - 1) % 9) + 1;
            for ($i = 1; $i <= 2; $i++) {
                $roomNumber = ($rt->id * 100) + $i;
                Room::firstOrCreate(
                    ['room_number' => (string) $roomNumber],
                    [
                        'room_type_id' => $rt->id,
                        'floor' => 'Tầng ' . $floorNum,
                        'status' => 'Clean',
                    ]
                );
            }
        }
    }
}
