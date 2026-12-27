<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('document_types')) {
            Schema::create('document_types', function (Blueprint $table) {
                $table->id();
                $table->string('name', 100);
                $table->string('slug', 100)->unique();
                $table->text('description')->nullable();
                $table->json('translations')->nullable();
                $table->decimal('fee', 10, 2)->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });

            return;
        }

        Schema::table('document_types', function (Blueprint $table) {
            if (! Schema::hasColumn('document_types', 'slug')) {
                $table->string('slug', 100)->nullable()->unique()->after('name');
            }
            if (! Schema::hasColumn('document_types', 'translations')) {
                $table->json('translations')->nullable()->after('description');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_types');
    }
};
