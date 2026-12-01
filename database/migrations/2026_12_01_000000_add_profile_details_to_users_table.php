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
        if (! Schema::hasTable('users')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'phone')) {
                $table->string('phone', 20)->nullable()->after('email');
            }
            if (! Schema::hasColumn('users', 'date_of_birth')) {
                $table->date('date_of_birth')->nullable()->after('phone');
            }
            if (! Schema::hasColumn('users', 'gender')) {
                $table->string('gender', 20)->nullable()->after('date_of_birth');
            }
            if (! Schema::hasColumn('users', 'cccd')) {
                $table->string('cccd', 20)->nullable()->after('gender');
            }
            if (! Schema::hasColumn('users', 'address')) {
                $table->string('address', 500)->nullable()->after('cccd');
            }
            if (! Schema::hasColumn('users', 'payment_method_type')) {
                $table->string('payment_method_type', 20)->nullable()->after('address');
            }
            if (! Schema::hasColumn('users', 'bank_name')) {
                $table->string('bank_name', 120)->nullable()->after('payment_method_type');
            }
            if (! Schema::hasColumn('users', 'bank_account_number')) {
                $table->string('bank_account_number', 50)->nullable()->after('bank_name');
            }
            if (! Schema::hasColumn('users', 'bank_account_holder')) {
                $table->string('bank_account_holder', 120)->nullable()->after('bank_account_number');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('users')) {
            return;
        }

        $columns = [
            'phone',
            'date_of_birth',
            'gender',
            'cccd',
            'address',
            'payment_method_type',
            'bank_name',
            'bank_account_number',
            'bank_account_holder',
        ];

        $existing = array_values(array_filter($columns, static fn (string $col): bool => Schema::hasColumn('users', $col)));
        if (! empty($existing)) {
            Schema::table('users', function (Blueprint $table) use ($existing) {
                $table->dropColumn($existing);
            });
        }
    }
};
