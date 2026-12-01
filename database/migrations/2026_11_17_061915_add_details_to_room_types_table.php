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

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('room_types', function (Blueprint $table) {
            $columns = [];
            foreach (['bed_type', 'size_sqm', 'view_type', 'amenities'] as $col) {
                if (Schema::hasColumn('room_types', $col)) {
                    $columns[] = $col;
                }
            }
            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
