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
        if (! Schema::hasTable('reviews')) {
            Schema::create('reviews', function (Blueprint $table) {
                $table->id();
                $table->foreignId('room_type_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->string('guest_name');
                $table->unsignedTinyInteger('rating')->default(5); // 1-5
                $table->string('trip_type')->nullable(); // 'Cặp đôi', 'Gia đình', 'Khách công tác', 'Nhóm bạn', 'Đi một mình'
                $table->string('title')->nullable();
                $table->text('comment');
                $table->boolean('is_verified')->default(true);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
