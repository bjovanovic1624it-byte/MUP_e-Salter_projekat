<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\DocumentType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class DocumentTypeControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function index_displays_view_with_all_six_default_documents(): void
    {
        $response = $this->get(route('document-types.index'));

        $response->assertOk();
        $response->assertViewIs('document-types.index');
        $response->assertSee('Lična karta');
        $response->assertSee('Pasoš');
        $response->assertSee('Vozačka dozvola');
        $response->assertSee('Privremena vozačka dozvola');
        $response->assertSee('Potvrda o mestu prebivališta');
        $response->assertSee('Državljanstvo Republike Srbije');
        $response->assertViewHas('documentTypes', fn ($items) => $items->count() === 6);
    }

    #[Test]
    public function create_show_edit_update_and_destroy_work(): void
    {
        $this->get(route('document-types.create'))
            ->assertOk()
            ->assertViewIs('document-types.create');

        $this->post(route('document-types.store'), [
            'name' => 'Test dokument',
            'slug' => 'test-dokument',
            'description' => 'Opis test dokumenta',
            'fee' => 500.00,
            'is_active' => 1,
        ])->assertRedirect(route('document-types.index'));

        $docType = DocumentType::where('slug', 'test-dokument')->firstOrFail();

        $this->get(route('document-types.show', $docType))
            ->assertOk()
            ->assertViewIs('document-types.show');

        $this->get(route('document-types.edit', $docType))
            ->assertOk()
            ->assertViewIs('document-types.edit');

        $this->put(route('document-types.update', $docType), [
            'name' => 'Izmenjen dokument',
            'slug' => 'test-dokument',
            'description' => 'Novi opis',
            'fee' => 750.00,
            'is_active' => 1,
        ])->assertRedirect(route('document-types.index'));

        $this->assertSame('Izmenjen dokument', $docType->fresh()->name);

        $this->delete(route('document-types.destroy', $docType))
            ->assertRedirect(route('document-types.index'));

        $this->assertModelMissing($docType);
    }
}
