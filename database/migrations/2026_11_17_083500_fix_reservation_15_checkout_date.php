<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('reservations')) {
            $res15 = DB::table('reservations')->where('id', 15)->first();
            if ($res15) {
                $newCheckOut = '2026-11-25 12:00:00';
                $newPrice = 68000000; // 8 đêm x 8.500.000đ

                DB::table('reservations')->where('id', 15)->update([
                    'check_out_expected' => $newCheckOut,
                ]);

                DB::table('reservation_rooms')->where('reservation_id', 15)->update([
                    'check_out_date' => $newCheckOut,
                    'price' => $newPrice,
                ]);

                DB::table('invoices')->where('reservation_id', 15)->update([
                    'room_charge' => $newPrice,
                    'net_total' => $newPrice,
                    'gross_total' => $newPrice,
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Không hoàn tác lại dữ liệu lỗi cũ
    }
};
