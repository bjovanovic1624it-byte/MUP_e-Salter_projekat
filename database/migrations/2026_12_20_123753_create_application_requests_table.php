<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('application_requests')) {
            Schema::create('application_requests', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('document_type_id')->constrained()->cascadeOnDelete();
                $table->string('request_number', 40)->unique();
                $table->string('identity_method', 30)->default('password_otp');
                $table->string('locale', 10)->default('sr');
                $table->string('status', 30)->default('draft');
                $table->json('applicant_data')->nullable();
                $table->decimal('fee_amount', 10, 2)->default(0);
                $table->timestamp('submitted_at')->nullable();
                $table->boolean('physical_visit_required')->default(false);
                $table->timestamps();
            });

            return;
        }

        Schema::table('application_requests', function (Blueprint $table) {
            if (! Schema::hasColumn('application_requests', 'identity_method')) {
                $table->string('identity_method', 30)->default('password_otp')->after('request_number');
            }
            if (! Schema::hasColumn('application_requests', 'locale')) {
                $table->string('locale', 10)->default('sr')->after('identity_method');
            }
            if (! Schema::hasColumn('application_requests', 'physical_visit_required')) {
                $table->boolean('physical_visit_required')->default(false)->after('submitted_at');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('application_requests');
    }
};
