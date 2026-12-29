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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_request_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('reference_number', 60)->nullable()->unique();
            $table->decimal('amount', 10, 2);
            $table->string('method', 30);
            $table->string('status', 30)->default('pending');
            $table->string('provider_reference', 150)->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
