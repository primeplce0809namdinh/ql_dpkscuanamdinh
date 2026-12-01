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
        if (Schema::hasTable('room_types')) {
            // Chuẩn hóa tên phân khúc khách sạn chuyên nghiệp, thay thế từ "Trung bình" và "Bình dân"
            DB::table('room_types')
                ->where('category', 'Trung bình')
                ->update(['category' => 'Cao cấp']);

            DB::table('room_types')
                ->where('category', 'Bình dân')
                ->update(['category' => 'Tiêu chuẩn']);

            DB::table('room_types')
                ->where('category', 'Siêu cao cấp')
                ->update(['category' => 'Hạng sang']);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('room_types')) {
            DB::table('room_types')
                ->where('category', 'Cao cấp')
                ->update(['category' => 'Trung bình']);

            DB::table('room_types')
                ->where('category', 'Tiêu chuẩn')
                ->update(['category' => 'Bình dân']);

            DB::table('room_types')
                ->where('category', 'Hạng sang')
                ->update(['category' => 'Siêu cao cấp']);
        }
    }
};
