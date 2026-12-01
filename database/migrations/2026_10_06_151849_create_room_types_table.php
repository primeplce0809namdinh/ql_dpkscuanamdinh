<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('room_types', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Tên loại phòng (vd: Standard, Superior, Deluxe...)
            $table->string('category')->nullable(); // Phân khúc: Bình dân, Trung bình, Cao cấp, Siêu cao cấp
            $table->text('description')->nullable();
            $table->string('location')->nullable(); // Địa điểm
            $table->decimal('price_per_day', 15, 2)->default(0);
            $table->decimal('price_per_week', 15, 2)->default(0);
            $table->decimal('price_per_month', 15, 2)->default(0);
            $table->integer('capacity')->default(2);
            $table->string('image')->nullable(); // URL hình ảnh
            $table->decimal('rating', 3, 1)->default(5.0); // Đánh giá
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('room_types');
    }
};
