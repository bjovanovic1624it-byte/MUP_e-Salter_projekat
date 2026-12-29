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
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_request_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('police_station_id')->constrained()->cascadeOnDelete();
            $table->dateTime('appointment_at');
            $table->string('status', 30)->default('booked');
            $table->timestamps();

            $table->index(['police_station_id', 'appointment_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
