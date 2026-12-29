<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\ApplicationRequest;
use App\Models\Appointment;
use App\Models\DocumentType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ApplicationRequestControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function guests_are_redirected_to_login(): void
    {
        $applicationRequest = ApplicationRequest::factory()->create();

        $this->get(route('application-requests.index'))->assertRedirect(route('logins.create'));
        $this->get(route('application-requests.create'))->assertRedirect(route('logins.create'));
        $this->post(route('application-requests.store'), [])->assertRedirect(route('logins.create'));
        $this->get(route('application-requests.show', $applicationRequest))->assertRedirect(route('logins.create'));
    }

    #[Test]
    public function index_displays_view(): void
    {
        $user = User::factory()->create();
        ApplicationRequest::factory()->count(2)->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get(route('application-requests.index'));

        $response->assertOk();
        $response->assertViewIs('application-requests.index');
        $response->assertViewHas('applicationRequests');
    }

    #[Test]
    public function create_displays_view(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('application-requests.create'))
            ->assertOk()
            ->assertViewIs('application-requests.create');
    }

    #[Test]
    public function store_saves_passport_request_and_redirects_to_appointment(): void
    {
        DocumentType::ensureDefaultsExist();
        $user = User::factory()->create();
        $passport = DocumentType::where('slug', 'pasos')->firstOrFail();

        $response = $this->actingAs($user)->post(route('application-requests.store'), [
            'document_type_id' => $passport->id,
            'applicant_data' => json_encode(['full_name' => 'Dejan Žarković', 'jmbg' => '0101990710011']),
        ]);

        $applicationRequest = ApplicationRequest::where('user_id', $user->id)->firstOrFail();
        $this->assertSame('Dejan Žarković', $applicationRequest->applicant_data['full_name']);
        $response->assertRedirect(route('appointments.create', ['application_request_id' => $applicationRequest->id]));
    }

    #[Test]
    public function client_cannot_set_paid_status_directly(): void
    {
        DocumentType::ensureDefaultsExist();
        $user = User::factory()->create();
        $passport = DocumentType::where('slug', 'pasos')->firstOrFail();

        $this->actingAs($user)
            ->post(route('application-requests.store'), [
                'document_type_id' => $passport->id,
                'status' => 'paid',
            ])
            ->assertSessionHasErrors('status');
    }

    #[Test]
    public function store_saves_driver_license_with_physical_visit_required_for_uc03(): void
    {
        DocumentType::ensureDefaultsExist();
        $user = User::factory()->create();
        $driverLicense = DocumentType::where('slug', 'vozacka-dozvola')->firstOrFail();

        $response = $this->actingAs($user)
            ->withSession(['identity_method' => 'certificate'])
            ->post(route('application-requests.store'), [
                'document_type_id' => $driverLicense->id,
                'applicant_data' => json_encode(['full_name' => 'Gavrilo Đorđević']),
            ]);

        $applicationRequest = ApplicationRequest::where('user_id', $user->id)->firstOrFail();
        $this->assertTrue($applicationRequest->physical_visit_required);
        $this->assertSame('certificate', $applicationRequest->identity_method);
        $response->assertRedirect(route('application-requests.show', $applicationRequest));
    }

    #[Test]
    public function citizenship_follows_passport_flow_with_euprava_required_documents(): void
    {
        DocumentType::ensureDefaultsExist();
        $user = User::factory()->create();
        $citizenship = DocumentType::where('slug', 'drzavljanstvo-republike-srbije')->firstOrFail();

        $this->assertDatabaseHas('required_documents', [
            'document_type_id' => $citizenship->id,
            'name' => 'Dokumenti izdati putem portala eUprava',
        ]);

        $response = $this->actingAs($user)->post(route('application-requests.store'), [
            'document_type_id' => $citizenship->id,
            'applicant_data' => json_encode(['full_name' => 'Dejan Žarković', 'birth_date' => '01/01/1990']),
        ]);

        $applicationRequest = ApplicationRequest::where('user_id', $user->id)
            ->where('document_type_id', $citizenship->id)
            ->firstOrFail();

        $response->assertRedirect(route('appointments.create', ['application_request_id' => $applicationRequest->id]));
    }

    #[Test]
    public function index_table_links_edit_and_cancel_to_existing_appointment_process(): void
    {
        $user = User::factory()->create();
        $appReq = ApplicationRequest::factory()->create(['user_id' => $user->id]);
        $appointment = Appointment::factory()->create(['application_request_id' => $appReq->id]);

        $response = $this->actingAs($user)->get(route('application-requests.index'));

        $response->assertOk();
        $response->assertSee(route('appointments.edit', $appointment));
        $response->assertSee(route('appointments.edit', [$appointment, 'action' => 'cancel']));
    }

    #[Test]
    public function show_edit_update_and_destroy_work(): void
    {
        $user = User::factory()->create();
        $applicationRequest = ApplicationRequest::factory()->create(['user_id' => $user->id, 'status' => 'draft']);

        $this->actingAs($user)->get(route('application-requests.show', $applicationRequest))
            ->assertOk()
            ->assertViewIs('application-requests.show');

        $this->actingAs($user)->get(route('application-requests.edit', $applicationRequest))
            ->assertOk()
            ->assertViewIs('application-requests.edit');

        $this->actingAs($user)->put(route('application-requests.update', $applicationRequest), [
            'applicant_data' => json_encode(['last_name' => 'Kovács', 'full_name' => 'Ema Kovács']),
            'status' => 'submitted',
        ])->assertRedirect(route('application-requests.show', $applicationRequest));

        $this->assertSame('Kovács', $applicationRequest->fresh()->applicant_data['last_name']);

        $this->actingAs($user)->delete(route('application-requests.destroy', $applicationRequest))
            ->assertRedirect(route('application-requests.index'));

        $this->assertModelMissing($applicationRequest);
    }

    #[Test]
    public function user_cannot_view_or_modify_another_users_application_request(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $applicationRequest = ApplicationRequest::factory()->create([
            'user_id' => $owner->id,
            'status' => 'draft',
        ]);

        $this->actingAs($otherUser)
            ->get(route('application-requests.show', $applicationRequest))
            ->assertForbidden();

        $this->actingAs($otherUser)
            ->get(route('application-requests.edit', $applicationRequest))
            ->assertForbidden();

        $this->actingAs($otherUser)
            ->put(route('application-requests.update', $applicationRequest), [
                'status' => 'submitted',
                'applicant_data' => json_encode(['full_name' => 'Neovlašćena izmena']),
            ])
            ->assertForbidden();

        $this->actingAs($otherUser)
            ->delete(route('application-requests.destroy', $applicationRequest))
            ->assertForbidden();

        $this->assertSame('draft', $applicationRequest->fresh()->status);
        $this->assertModelExists($applicationRequest);
    }
}
