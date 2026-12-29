<?php

namespace Tests\Feature\Http\Controllers\Api;

use App\Models\ApplicationRequest;
use App\Models\DocumentType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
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
    public function sanctum_login_issues_bearer_token_and_logout_revokes_it(): void
    {
        DocumentType::ensureDefaultsExist();
        $user = User::factory()->create([
            'password' => 'secret123',
            'email_verified_at' => now(),
        ]);

        ApplicationRequest::factory()->create([
            'user_id' => $user->id,
            'request_number' => 'MUP-2026-TOKEN1',
        ]);

        $loginResponse = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'secret123',
            'device_name' => 'postman-test',
        ]);

        $loginResponse->assertStatus(200)
            ->assertJsonStructure(['token_type', 'token', 'user' => ['id', 'email', 'role']]);

        $token = $loginResponse->json('token');

        $this->withToken($token)
            ->getJson('/api/application-requests')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.request_number', 'MUP-2026-TOKEN1');

        $this->withToken($token)
            ->postJson('/api/logout')
            ->assertStatus(200);

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    #[Test]
    public function index_returns_only_authenticated_users_requests_or_all_for_admin(): void
    {
        DocumentType::ensureDefaultsExist();
        $user = User::factory()->create(['role' => 'citizen']);
        $otherUser = User::factory()->create(['role' => 'citizen']);
        $admin = User::factory()->create(['role' => 'admin']);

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

        Sanctum::actingAs($user);
        $response = $this->getJson('/api/application-requests');

        $response->assertStatus(200)
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.id', $ownNewer->id)
            ->assertJsonPath('data.1.id', $ownOlder->id)
            ->assertJsonMissing(['request_number' => 'MUP-2026-OTHER1']);

        Sanctum::actingAs($admin);
        $this->getJson('/api/application-requests')
            ->assertStatus(200)
            ->assertJsonCount(3, 'data');
    }

    #[Test]
    public function store_creates_application_request_with_201_and_validates_input(): void
    {
        DocumentType::ensureDefaultsExist();
        $user = User::factory()->create(['locale' => 'sr']);
        $passport = DocumentType::where('slug', 'pasos')->firstOrFail();

        Sanctum::actingAs($user);
        $response = $this->postJson('/api/application-requests', [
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

        // Validation error (422) including disallowed client status 'paid'
        $this->postJson('/api/application-requests', [
            'document_type_id' => 999999,
            'status' => 'paid',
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

        Sanctum::actingAs($user);
        $response = $this->postJson('/api/application-requests', [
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

        Sanctum::actingAs($owner);
        $this->getJson("/api/application-requests/{$applicationRequest->id}")
            ->assertStatus(200)
            ->assertJsonPath('data.id', $applicationRequest->id)
            ->assertJsonPath('data.request_number', $applicationRequest->request_number);

        Sanctum::actingAs($otherUser);
        $this->getJson("/api/application-requests/{$applicationRequest->id}")
            ->assertStatus(403);

        Sanctum::actingAs($owner);
        $this->getJson('/api/application-requests/999999')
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
        Sanctum::actingAs($otherUser);
        $this->putJson("/api/application-requests/{$applicationRequest->id}", [
            'status' => 'submitted',
        ])->assertStatus(403);

        // 404 for nonexistent
        Sanctum::actingAs($owner);
        $this->patchJson('/api/application-requests/999999', [
            'status' => 'submitted',
        ])->assertStatus(404);

        // 422 for client attempting to set paid directly
        $this->patchJson("/api/application-requests/{$applicationRequest->id}", [
            'status' => 'paid',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['status']);

        // 200 PATCH update by owner
        $response = $this->patchJson("/api/application-requests/{$applicationRequest->id}", [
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

        Sanctum::actingAs($otherUser);
        $this->deleteJson("/api/application-requests/{$applicationRequest->id}")
            ->assertStatus(403);

        $this->assertModelExists($applicationRequest);

        Sanctum::actingAs($owner);
        $this->deleteJson('/api/application-requests/999999')
            ->assertStatus(404);

        $this->deleteJson("/api/application-requests/{$applicationRequest->id}")
            ->assertStatus(200)
            ->assertJsonStructure(['message']);

        $this->assertModelMissing($applicationRequest);
    }
}
