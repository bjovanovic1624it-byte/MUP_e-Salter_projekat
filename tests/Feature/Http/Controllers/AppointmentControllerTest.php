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
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('appointments.create'))
            ->assertOk()
            ->assertViewIs('appointments.create');
    }

    #[Test]
    public function store_show_edit_update_and_destroy_work(): void
    {
        $user = User::factory()->create();
        $applicationRequest = ApplicationRequest::factory()->create(['user_id' => $user->id]);
        $policeStation = PoliceStation::factory()->create();
        $appointmentAt = Carbon::now()->addDays(2)->startOfMinute();

        $response = $this->actingAs($user)->post(route('appointments.store'), [
            'application_request_id' => $applicationRequest->id,
            'police_station_id' => $policeStation->id,
            'appointment_at' => $appointmentAt->format('Y-m-d H:i:s'),
        ]);

        $appointment = Appointment::where('application_request_id', $applicationRequest->id)->firstOrFail();
        $response->assertRedirect(route('application-requests.show', $applicationRequest->id));

        $this->actingAs($user)->get(route('appointments.show', $appointment))
            ->assertOk()
            ->assertViewIs('appointments.show');

        $this->actingAs($user)->get(route('appointments.edit', $appointment))
            ->assertOk()
            ->assertViewIs('appointments.edit');

        $newDate = Carbon::now()->addDays(4)->setTime(8, 30);
        $this->actingAs($user)->put(route('appointments.update', $appointment), [
            'police_station_id' => $policeStation->id,
            'appointment_at' => $newDate->format('d/m/Y H:i'),
            'status' => 'rescheduled',
        ])->assertRedirect(route('appointments.show', $appointment));

        $this->assertSame('rescheduled', $appointment->fresh()->status);

        $this->actingAs($user)->delete(route('appointments.destroy', $appointment))
            ->assertRedirect(route('appointments.index'));

        $this->assertModelMissing($appointment);
    }

    #[Test]
    public function user_cannot_book_or_access_another_users_appointment_and_duplicate_slot_is_rejected(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $policeStation = PoliceStation::factory()->create();
        $slot = Carbon::now()->addDays(3)->setTime(9, 0)->startOfMinute();

        $ownerRequest = ApplicationRequest::factory()->create(['user_id' => $owner->id]);
        $otherRequest = ApplicationRequest::factory()->create(['user_id' => $otherUser->id]);

        // Other user cannot book appointment for owner's request
        $this->actingAs($otherUser)
            ->post(route('appointments.store'), [
                'application_request_id' => $ownerRequest->id,
                'police_station_id' => $policeStation->id,
                'appointment_at' => $slot->format('Y-m-d H:i:s'),
            ])
            ->assertForbidden();

        // Owner books the slot
        $this->actingAs($owner)
            ->post(route('appointments.store'), [
                'application_request_id' => $ownerRequest->id,
                'police_station_id' => $policeStation->id,
                'appointment_at' => $slot->format('Y-m-d H:i:s'),
            ])
            ->assertRedirect(route('application-requests.show', $ownerRequest->id));

        $appointment = Appointment::where('application_request_id', $ownerRequest->id)->firstOrFail();

        // Other user cannot view, edit, update, or delete owner's appointment
        $this->actingAs($otherUser)->get(route('appointments.show', $appointment))->assertForbidden();
        $this->actingAs($otherUser)->get(route('appointments.edit', $appointment))->assertForbidden();
        $this->actingAs($otherUser)->delete(route('appointments.destroy', $appointment))->assertForbidden();

        // Same station + same time slot cannot be booked twice
        $this->actingAs($otherUser)
            ->post(route('appointments.store'), [
                'application_request_id' => $otherRequest->id,
                'police_station_id' => $policeStation->id,
                'appointment_at' => $slot->format('Y-m-d H:i:s'),
            ])
            ->assertSessionHasErrors('appointment_at');
    }
}
