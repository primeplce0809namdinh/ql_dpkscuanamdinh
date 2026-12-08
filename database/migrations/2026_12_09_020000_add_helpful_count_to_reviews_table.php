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
        if (! Schema::hasTable('reviews') || Schema::hasColumn('reviews', 'helpful_count')) {
            return;
        }

        Schema::table('reviews', function (Blueprint $table): void {
            $table->unsignedInteger('helpful_count')->default(0)->after('is_verified');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('reviews') || ! Schema::hasColumn('reviews', 'helpful_count')) {
            return;
        }

        Schema::table('reviews', function (Blueprint $table): void {
            $table->dropColumn('helpful_count');
        });
    }
};
