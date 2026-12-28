<?php

namespace Tests\Feature\Http\Controllers\Api;

use App\Models\ApplicationRequest;
use App\Models\DocumentType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ApplicationRequestApiControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function unauthenticated_requests_return_401_json(): void
    {
        $applicationRequest = ApplicationRequest::factory()->create();

        $this->getJson('/api/application-requests')->assertStatus(401);
        $this->get('/api/application-requests')->assertStatus(401)->assertJsonStructure(['message']);
        $this->postJson('/api/application-requests', [])->assertStatus(401);
        $this->getJson("/api/application-requests/{$applicationRequest->id}")->assertStatus(401);
        $this->putJson("/api/application-requests/{$applicationRequest->id}", [])->assertStatus(401);
        $this->patchJson("/api/application-requests/{$applicationRequest->id}", [])->assertStatus(401);
        $this->deleteJson("/api/application-requests/{$applicationRequest->id}")->assertStatus(401);
    }

    #[Test]
    public function index_returns_only_authenticated_users_requests(): void
    {
        DocumentType::ensureDefaultsExist();
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $ownOlder = ApplicationRequest::factory()->create([
            'user_id' => $user->id,
            'request_number' => 'MUP-2026-OWN001',
        ]);
        $ownNewer = ApplicationRequest::factory()->create([
            'user_id' => $user->id,
            'request_number' => 'MUP-2026-OWN002',
        ]);
        ApplicationRequest::factory()->create([
            'user_id' => $otherUser->id,
            'request_number' => 'MUP-2026-OTHER1',
        ]);

        $response = $this->actingAs($user)->getJson('/api/application-requests');

        $response->assertStatus(200)
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.id', $ownNewer->id)
            ->assertJsonPath('data.1.id', $ownOlder->id)
            ->assertJsonMissing(['request_number' => 'MUP-2026-OTHER1']);
    }

    #[Test]
    public function store_creates_application_request_with_201_and_validates_input(): void
    {
        DocumentType::ensureDefaultsExist();
        $user = User::factory()->create(['locale' => 'sr']);
        $passport = DocumentType::where('slug', 'pasos')->firstOrFail();

        $response = $this->actingAs($user)->postJson('/api/application-requests', [
            'document_type_id' => $passport->id,
            'identity_method' => 'password_otp',
            'status' => 'submitted',
            'applicant_data' => [
                'full_name' => 'Dejan Žarković',
                'jmbg' => '0101990710011',
            ],
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.user_id', $user->id)
            ->assertJsonPath('data.document_type_id', $passport->id)
            ->assertJsonPath('data.status', 'submitted')
            ->assertJsonPath('data.fee_amount', (string) $passport->fee)
            ->assertJsonPath('data.applicant_data.full_name', 'Dejan Žarković')
            ->assertJsonPath('data.document_type.slug', 'pasos');

        $this->assertDatabaseHas('application_requests', [
            'user_id' => $user->id,
            'document_type_id' => $passport->id,
            'status' => 'submitted',
        ]);

        // Validation error (422)
        $this->actingAs($user)->postJson('/api/application-requests', [
            'document_type_id' => 999999,
            'status' => 'invalid_status',
            'applicant_data' => 'not-valid-json',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['document_type_id', 'status', 'applicant_data']);
    }

    #[Test]
    public function store_creates_draft_and_driver_license_with_physical_visit_required(): void
    {
        DocumentType::ensureDefaultsExist();
        $user = User::factory()->create();
        $driverLicense = DocumentType::where('slug', 'vozacka-dozvola')->firstOrFail();

        $response = $this->actingAs($user)->postJson('/api/application-requests', [
            'document_type_id' => $driverLicense->id,
            'identity_method' => 'certificate',
            'status' => 'draft',
            'applicant_data' => json_encode(['full_name' => 'Gavrilo Đorđević']),
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.status', 'draft')
            ->assertJsonPath('data.submitted_at', null)
            ->assertJsonPath('data.physical_visit_required', true);
    }

    #[Test]
    public function show_returns_200_for_owner_403_for_other_user_and_404_when_missing(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $applicationRequest = ApplicationRequest::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($owner)
            ->getJson("/api/application-requests/{$applicationRequest->id}")
            ->assertStatus(200)
            ->assertJsonPath('data.id', $applicationRequest->id)
            ->assertJsonPath('data.request_number', $applicationRequest->request_number);

        $this->actingAs($otherUser)
            ->getJson("/api/application-requests/{$applicationRequest->id}")
            ->assertStatus(403);

        $this->actingAs($owner)
            ->getJson('/api/application-requests/999999')
            ->assertStatus(404);
    }

    #[Test]
    public function update_modifies_request_for_owner_and_enforces_ownership_and_validation(): void
    {
        DocumentType::ensureDefaultsExist();
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $idCard = DocumentType::where('slug', 'licna-karta')->firstOrFail();
        $passport = DocumentType::where('slug', 'pasos')->firstOrFail();

        $applicationRequest = ApplicationRequest::factory()->create([
            'user_id' => $owner->id,
            'document_type_id' => $idCard->id,
            'status' => 'draft',
            'submitted_at' => null,
            'fee_amount' => $idCard->fee,
        ]);

        // 403 for another user
        $this->actingAs($otherUser)
            ->putJson("/api/application-requests/{$applicationRequest->id}", [
                'status' => 'submitted',
            ])
            ->assertStatus(403);

        // 404 for nonexistent
        $this->actingAs($owner)
            ->patchJson('/api/application-requests/999999', [
                'status' => 'submitted',
            ])
            ->assertStatus(404);

        // 422 for invalid payload
        $this->actingAs($owner)
            ->patchJson("/api/application-requests/{$applicationRequest->id}", [
                'status' => 'unknown',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['status']);

        // 422 for disallowed status transition (draft -> paid)
        $this->actingAs($owner)
            ->patchJson("/api/application-requests/{$applicationRequest->id}", [
                'status' => 'paid',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['status']);

        // 200 PATCH update by owner
        $response = $this->actingAs($owner)
            ->patchJson("/api/application-requests/{$applicationRequest->id}", [
                'document_type_id' => $passport->id,
                'status' => 'submitted',
                'locale' => 'hu',
                'applicant_data' => [
                    'full_name' => 'Ema Kovács',
                    'last_name' => 'Kovács',
                ],
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.status', 'submitted')
            ->assertJsonPath('data.locale', 'hu')
            ->assertJsonPath('data.document_type_id', $passport->id)
            ->assertJsonPath('data.fee_amount', (string) $passport->fee)
            ->assertJsonPath('data.applicant_data.last_name', 'Kovács');

        $this->assertNotNull($applicationRequest->fresh()->submitted_at);
    }

    #[Test]
    public function destroy_deletes_request_for_owner_and_enforces_ownership_and_404(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $applicationRequest = ApplicationRequest::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($otherUser)
            ->deleteJson("/api/application-requests/{$applicationRequest->id}")
            ->assertStatus(403);

        $this->assertModelExists($applicationRequest);

        $this->actingAs($owner)
            ->deleteJson('/api/application-requests/999999')
            ->assertStatus(404);

        $this->actingAs($owner)
            ->deleteJson("/api/application-requests/{$applicationRequest->id}")
            ->assertStatus(200)
            ->assertJsonStructure(['message']);

        $this->assertModelMissing($applicationRequest);
    }
}
