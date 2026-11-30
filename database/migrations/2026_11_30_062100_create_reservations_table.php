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
            $table->string('reservation_code', 32)->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('field_id')->constrained('fields')->cascadeOnDelete();
            $table->date('reservation_date');
            $table->string('start_time', 5);
            $table->string('end_time', 5);
            $table->unsignedTinyInteger('duration_hours');
            $table->unsignedBigInteger('total_price');
            $table->string('status', 20)->default('pending_payment');
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->index(['field_id', 'reservation_date', 'status'], 'reservations_field_date_status_idx');
            $table->index(['status', 'expires_at'], 'reservations_status_expires_idx');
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
