<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\ApplicationRequest;
use App\Models\RequiredDocument;
use App\Models\UploadedDocument;
use App\Models\User;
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

        $user = User::factory()->create(['role' => 'citizen']);
        $otherUser = User::factory()->create(['role' => 'citizen']);
        $admin = User::factory()->create(['role' => 'admin']);

        $applicationRequest = ApplicationRequest::factory()->create(['user_id' => $user->id]);
        $requiredDocument = RequiredDocument::factory()->create([
            'document_type_id' => $applicationRequest->document_type_id,
            'name' => 'Potvrda o položenom vozačkom ispitu',
        ]);

        $this->actingAs($user)->get(route('uploaded-documents.index'))
            ->assertOk()
            ->assertViewIs('uploaded-documents.index');

        $this->actingAs($user)->get(route('uploaded-documents.create'))
            ->assertOk()
            ->assertViewIs('uploaded-documents.create');

        $file = UploadedFile::fake()->create('vozacki_ispit.pdf', 120, 'application/pdf');

        // Other user cannot upload to owner's request
        $this->actingAs($otherUser)->post(route('uploaded-documents.store'), [
            'application_request_id' => $applicationRequest->id,
            'required_document_id' => $requiredDocument->id,
            'document_file' => $file,
        ])->assertForbidden();

        $this->actingAs($user)->post(route('uploaded-documents.store'), [
            'application_request_id' => $applicationRequest->id,
            'required_document_id' => $requiredDocument->id,
            'document_file' => $file,
        ])->assertRedirect(route('uploaded-documents.index'));

        $uploadedDocument = UploadedDocument::where('application_request_id', $applicationRequest->id)->firstOrFail();
        $this->assertSame('vozacki_ispit.pdf', $uploadedDocument->original_name);

        $this->actingAs($otherUser)->get(route('uploaded-documents.show', $uploadedDocument))->assertForbidden();

        $this->actingAs($user)->get(route('uploaded-documents.show', $uploadedDocument))
            ->assertOk()
            ->assertViewIs('uploaded-documents.show');

        $this->actingAs($admin)->get(route('uploaded-documents.edit', $uploadedDocument))
            ->assertOk()
            ->assertViewIs('uploaded-documents.edit');

        $this->actingAs($admin)->put(route('uploaded-documents.update', $uploadedDocument), [
            'status' => 'verified',
        ])->assertRedirect(route('uploaded-documents.index'));

        $this->assertSame('verified', $uploadedDocument->fresh()->status);

        $this->actingAs($user)->delete(route('uploaded-documents.destroy', $uploadedDocument))
            ->assertRedirect(route('uploaded-documents.index'));

        $this->assertModelMissing($uploadedDocument);
    }
}
