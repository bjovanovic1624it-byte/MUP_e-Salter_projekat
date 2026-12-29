<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\DocumentType;
use App\Models\RequiredDocument;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class RequiredDocumentControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function crud_views_and_actions_work_for_admin(): void
    {
        $citizen = User::factory()->create(['role' => 'citizen']);
        $admin = User::factory()->create(['role' => 'admin']);
        $docType = DocumentType::factory()->create();

        $this->actingAs($citizen)->get(route('required-documents.index'))
            ->assertOk()
            ->assertViewIs('required-documents.index');

        $this->actingAs($citizen)->get(route('required-documents.create'))->assertForbidden();

        $this->actingAs($admin)->get(route('required-documents.create'))
            ->assertOk()
            ->assertViewIs('required-documents.create');

        $this->actingAs($admin)->post(route('required-documents.store'), [
            'document_type_id' => $docType->id,
            'name' => 'Važeće lekarsko uverenje',
            'description' => 'Ne starije od 6 meseci',
            'is_required' => 1,
        ])->assertRedirect(route('required-documents.index'));

        $requiredDocument = RequiredDocument::where('name', 'Važeće lekarsko uverenje')->firstOrFail();

        $this->actingAs($citizen)->get(route('required-documents.show', $requiredDocument))
            ->assertOk()
            ->assertViewIs('required-documents.show');

        $this->actingAs($admin)->get(route('required-documents.edit', $requiredDocument))
            ->assertOk()
            ->assertViewIs('required-documents.edit');

        $this->actingAs($admin)->put(route('required-documents.update', $requiredDocument), [
            'document_type_id' => $docType->id,
            'name' => 'Lekarsko uverenje B kategorije',
            'description' => 'Ažurirano',
            'is_required' => 1,
        ])->assertRedirect(route('required-documents.index'));

        $this->assertSame('Lekarsko uverenje B kategorije', $requiredDocument->fresh()->name);

        $this->actingAs($admin)->delete(route('required-documents.destroy', $requiredDocument))
            ->assertRedirect(route('required-documents.index'));

        $this->assertModelMissing($requiredDocument);
    }
}
