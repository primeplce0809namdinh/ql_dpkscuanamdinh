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
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guest_id')->constrained()->cascadeOnDelete();
            $table->string('source')->default('Direct');
            $table->enum('status', ['Pending', 'Confirmed', 'Checked-in', 'Checked-out', 'Canceled', 'No-show'])->default('Pending');
            $table->dateTime('check_in_expected');
            $table->dateTime('check_out_expected');
            $table->decimal('deposit', 15, 2)->default(0);
            $table->text('cancellation_reason')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
