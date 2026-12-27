<?php

namespace Database\Factories;

use App\Models\ApplicationRequest;
use App\Models\RequiredDocument;
use Illuminate\Database\Eloquent\Factories\Factory;

class UploadedDocumentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'application_request_id' => ApplicationRequest::factory(),
            'required_document_id' => RequiredDocument::factory(),
            'file_path' => 'uploaded_documents/' . fake()->uuid() . '.pdf',
            'original_name' => 'dokument.pdf',
            'mime_type' => 'application/pdf',
            'status' => 'uploaded',
        ];
    }
}
