<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\ApplicationRequest;
use App\Models\RequiredDocument;
use App\Models\UploadedDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class UploadedDocumentControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function crud_and_file_upload_work_for_uc03(): void
    {
        Storage::fake('public');

        $applicationRequest = ApplicationRequest::factory()->create();
        $requiredDocument = RequiredDocument::factory()->create([
            'document_type_id' => $applicationRequest->document_type_id,
            'name' => 'Potvrda o položenom vozačkom ispitu',
        ]);

        $this->get(route('uploaded-documents.index'))
            ->assertOk()
            ->assertViewIs('uploaded-documents.index');

        $this->get(route('uploaded-documents.create'))
            ->assertOk()
            ->assertViewIs('uploaded-documents.create');

        $file = UploadedFile::fake()->create('vozacki_ispit.pdf', 120, 'application/pdf');

        $this->post(route('uploaded-documents.store'), [
            'application_request_id' => $applicationRequest->id,
            'required_document_id' => $requiredDocument->id,
            'document_file' => $file,
        ])->assertRedirect(route('uploaded-documents.index'));

        $uploadedDocument = UploadedDocument::where('application_request_id', $applicationRequest->id)->firstOrFail();
        $this->assertSame('vozacki_ispit.pdf', $uploadedDocument->original_name);

        $this->get(route('uploaded-documents.show', $uploadedDocument))
            ->assertOk()
            ->assertViewIs('uploaded-documents.show');

        $this->get(route('uploaded-documents.edit', $uploadedDocument))
            ->assertOk()
            ->assertViewIs('uploaded-documents.edit');

        $this->put(route('uploaded-documents.update', $uploadedDocument), [
            'status' => 'verified',
        ])->assertRedirect(route('uploaded-documents.index'));

        $this->assertSame('verified', $uploadedDocument->fresh()->status);

        $this->delete(route('uploaded-documents.destroy', $uploadedDocument))
            ->assertRedirect(route('uploaded-documents.index'));

        $this->assertModelMissing($uploadedDocument);
    }
}
