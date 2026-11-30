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
        Schema::create('operational_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('field_id')->unique()->constrained('fields')->cascadeOnDelete();
            $table->string('open_time', 5)->default('07:00');
            $table->string('close_time', 5)->default('24:00');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('operational_schedules');
    }
};
