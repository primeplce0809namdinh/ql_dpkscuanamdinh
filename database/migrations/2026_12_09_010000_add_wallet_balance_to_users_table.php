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
        if (! Schema::hasTable('users') || Schema::hasColumn('users', 'wallet_balance')) {
            return;
        }

        Schema::table('users', function (Blueprint $table): void {
            $table->decimal('wallet_balance', 15, 2)->default(0)->after('bank_account_holder');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('users') || ! Schema::hasColumn('users', 'wallet_balance')) {
            return;
        }

        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn('wallet_balance');
        });
    }
};
