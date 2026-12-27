<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\ApplicationRequest;
use App\Models\Appointment;
use App\Models\PoliceStation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class AppointmentControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function index_displays_view(): void
    {
        $user = User::factory()->create();
        $requestModel = ApplicationRequest::factory()->create(['user_id' => $user->id]);
        Appointment::factory()->create(['application_request_id' => $requestModel->id]);

        $response = $this->actingAs($user)->get(route('appointments.index'));

        $response->assertOk();
        $response->assertViewIs('appointments.index');
        $response->assertViewHas('appointments');
    }

    #[Test]
    public function create_displays_view(): void
    {
        $this->get(route('appointments.create'))
            ->assertOk()
            ->assertViewIs('appointments.create');
    }

    #[Test]
    public function store_show_edit_update_and_destroy_work(): void
    {
        $applicationRequest = ApplicationRequest::factory()->create();
        $policeStation = PoliceStation::factory()->create();
        $appointmentAt = Carbon::now()->addDays(2)->startOfMinute();

        $response = $this->post(route('appointments.store'), [
            'application_request_id' => $applicationRequest->id,
            'police_station_id' => $policeStation->id,
            'appointment_at' => $appointmentAt->format('Y-m-d H:i:s'),
        ]);

        $appointment = Appointment::where('application_request_id', $applicationRequest->id)->firstOrFail();
        $response->assertRedirect(route('application-requests.show', $applicationRequest->id));

        $this->get(route('appointments.show', $appointment))
            ->assertOk()
            ->assertViewIs('appointments.show');

        $this->get(route('appointments.edit', $appointment))
            ->assertOk()
            ->assertViewIs('appointments.edit');

        $newDate = Carbon::now()->addDays(4)->setTime(8, 30);
        $this->put(route('appointments.update', $appointment), [
            'police_station_id' => $policeStation->id,
            'appointment_at' => $newDate->format('d/m/Y H:i'),
            'status' => 'rescheduled',
        ])->assertRedirect(route('appointments.show', $appointment));

        $this->assertSame('rescheduled', $appointment->fresh()->status);

        $this->delete(route('appointments.destroy', $appointment))
            ->assertRedirect(route('appointments.index'));

        $this->assertModelMissing($appointment);
    }
}
