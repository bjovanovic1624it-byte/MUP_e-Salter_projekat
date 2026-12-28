<?php

namespace Tests\Feature;

use App\Models\ApplicationRequest;
use App\Models\DocumentType;
use App\Models\PoliceStation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class PassportReferenceUseCaseTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function citizen_completes_uc01_passport_application_flow(): void
    {
        DocumentType::ensureDefaultsExist();
        PoliceStation::ensureDefaultsExist();

        // 1. Registracija korisnika (Dejan Žarković)
        $registerResponse = $this->post(route('registrations.store'), [
            'name' => 'Dejan Žarković',
            'email' => 'dejan.uc01@example.com',
            'jmbg' => '0101990710099',
            'phone' => '+381641234567',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $registerResponse->assertRedirect(route('logins.create'));
        $verificationUrl = session('verification_url');
        $this->assertNotEmpty($verificationUrl);

        // 2. Aktivacija naloga putem verifikacionog linka
        $this->get($verificationUrl)->assertRedirect(route('logins.create'));
        $user = User::where('email', 'dejan.uc01@example.com')->firstOrFail();
        $this->assertNotNull($user->email_verified_at);

        // 3. Prijava lozinkom i slanje SMS OTP PIN-a
        $loginResponse = $this->post(route('logins.store'), [
            'email' => $user->email,
            'password' => 'Password123!',
        ]);

        $loginResponse->assertRedirect(route('otps.create'));
        preg_match('/demo PIN:\s*(\d{6})/', (string) session('status'), $matches);
        $this->assertArrayHasKey(1, $matches);

        // 4. Potvrda OTP koda
        $this->post(route('otps.store'), [
            'code' => $matches[1],
        ])->assertRedirect(route('application-requests.index'));

        $this->assertAuthenticatedAs($user);

        // 5. Kreiranje zahteva za izdavanje pasoša
        $passport = DocumentType::where('slug', 'pasos')->firstOrFail();
        $createRequestResponse = $this->post(route('application-requests.store'), [
            'document_type_id' => $passport->id,
            'applicant_data' => json_encode([
                'full_name' => 'Dejan Žarković',
                'jmbg' => '0101990710099',
            ]),
        ]);

        $applicationRequest = ApplicationRequest::where('user_id', $user->id)->firstOrFail();
        $this->assertSame('submitted', $applicationRequest->status);
        $createRequestResponse->assertRedirect(
            route('appointments.create', ['application_request_id' => $applicationRequest->id])
        );

        // 6. Zakazivanje termina u policijskoj stanici
        $station = PoliceStation::where('is_active', true)->firstOrFail();
        $appointmentAt = Carbon::now()->addDays(3)->setTime(10, 0);

        $this->post(route('appointments.store'), [
            'application_request_id' => $applicationRequest->id,
            'police_station_id' => $station->id,
            'appointment_at' => $appointmentAt->format('Y-m-d H:i:s'),
        ])->assertRedirect(route('application-requests.show', $applicationRequest->id));

        $this->assertSame('scheduled', $applicationRequest->fresh()->status);

        // 7. Online plaćanje takse karticom
        $this->post(route('payments.store'), [
            'application_request_id' => $applicationRequest->id,
            'reference_number' => '97-261228-00001',
            'amount' => $passport->fee,
            'method' => 'card',
            'card_holder' => 'Dejan Žarković',
            'card_number' => '4111111111111111',
            'card_expiry' => '12/28',
            'card_cvv' => '123',
        ])->assertRedirect(route('application-requests.show', $applicationRequest->id));

        $applicationRequest->refresh();
        $this->assertSame('paid', $applicationRequest->status);
        $this->assertDatabaseHas('payments', [
            'application_request_id' => $applicationRequest->id,
            'status' => 'paid',
        ]);

        // 8. Pregled potvrde i liste zahteva
        $this->get(route('application-requests.show', $applicationRequest))
            ->assertOk()
            ->assertSee($applicationRequest->request_number);

        $this->get(route('application-requests.index'))
            ->assertOk()
            ->assertSee($applicationRequest->request_number);
    }
}
