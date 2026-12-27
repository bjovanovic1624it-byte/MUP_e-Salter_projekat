<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\DocumentType;
use App\Models\RequiredDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class RequiredDocumentControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function crud_views_and_actions_work(): void
    {
        $docType = DocumentType::factory()->create();

        $this->get(route('required-documents.index'))
            ->assertOk()
            ->assertViewIs('required-documents.index');

        $this->get(route('required-documents.create'))
            ->assertOk()
            ->assertViewIs('required-documents.create');

        $this->post(route('required-documents.store'), [
            'document_type_id' => $docType->id,
            'name' => 'Važeće lekarsko uverenje',
            'description' => 'Ne starije od 6 meseci',
            'is_required' => 1,
        ])->assertRedirect(route('required-documents.index'));

        $requiredDocument = RequiredDocument::where('name', 'Važeće lekarsko uverenje')->firstOrFail();

        $this->get(route('required-documents.show', $requiredDocument))
            ->assertOk()
            ->assertViewIs('required-documents.show');

        $this->get(route('required-documents.edit', $requiredDocument))
            ->assertOk()
            ->assertViewIs('required-documents.edit');

        $this->put(route('required-documents.update', $requiredDocument), [
            'document_type_id' => $docType->id,
            'name' => 'Lekarsko uverenje B kategorije',
            'description' => 'Ažurirano',
            'is_required' => 1,
        ])->assertRedirect(route('required-documents.index'));

        $this->assertSame('Lekarsko uverenje B kategorije', $requiredDocument->fresh()->name);

        $this->delete(route('required-documents.destroy', $requiredDocument))
            ->assertRedirect(route('required-documents.index'));

        $this->assertModelMissing($requiredDocument);
    }
}
