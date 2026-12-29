<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('uploaded_documents')) {
            Schema::create('uploaded_documents', function (Blueprint $table) {
                $table->id();
                $table->foreignId('application_request_id')->constrained()->cascadeOnDelete();
                $table->foreignId('required_document_id')->nullable()->constrained()->nullOnDelete();
                $table->string('file_path', 255);
                $table->string('original_name', 255);
                $table->string('mime_type', 100);
                $table->string('status', 30)->default('uploaded');
                $table->timestamps();
            });

            return;
        }

        Schema::table('uploaded_documents', function (Blueprint $table) {
            if (! Schema::hasColumn('uploaded_documents', 'original_name')) {
                $table->string('original_name', 255)->default('dokument.pdf')->after('file_path');
            }
            if (! Schema::hasColumn('uploaded_documents', 'mime_type')) {
                $table->string('mime_type', 100)->default('application/pdf')->after('original_name');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('uploaded_documents');
    }
};
