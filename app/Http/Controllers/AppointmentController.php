<?php

namespace App\Http\Controllers;

use App\Http\Requests\AppointmentStoreRequest;
use App\Http\Requests\AppointmentUpdateRequest;
use App\Models\ApplicationRequest;
use App\Models\Appointment;
use App\Models\PoliceStation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Appointment::with(['applicationRequest.documentType', 'applicationRequest.payment', 'policeStation'])
            ->latest('id');

        if (auth()->check()) {
            $query->whereHas('applicationRequest', function ($subQuery) {
                $subQuery->where('user_id', auth()->id());
            });
        }

        $appointments = $query->get();

        return view('appointments.index', [
            'appointments' => $appointments,
        ]);
    }

    public function create(Request $request): View
    {
        PoliceStation::ensureDefaultsExist();

        $policeStations = PoliceStation::query()
            ->where('is_active', true)
            ->orderBy('city')
            ->orderBy('name')
            ->get();

        $applicationRequests = ApplicationRequest::with('documentType')
            ->when(auth()->check(), fn ($query) => $query->where('user_id', auth()->id()))
            ->doesntHave('appointment')
            ->latest('id')
            ->get();

        return view('appointments.create', [
            'policeStations' => $policeStations,
            'applicationRequests' => $applicationRequests,
        ]);
    }

    public function store(AppointmentStoreRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $appointment = Appointment::create([
            'application_request_id' => $validated['application_request_id'],
            'police_station_id' => $validated['police_station_id'],
            'appointment_at' => $validated['appointment_at'],
            'status' => 'booked',
        ]);

        $appRequest = ApplicationRequest::find($appointment->application_request_id);
        if ($appRequest && ! in_array($appRequest->status, ['paid', 'completed'], true)) {
            $appRequest->update(['status' => 'scheduled']);
        }

        return redirect()
            ->route('application-requests.show', $appointment->application_request_id)
            ->with('success', 'Termin u policijskoj stanici je uspešno zakazan. Pregledajte potvrdu, potrebnu dokumentaciju i status takse.');
    }

    public function show(Request $request, Appointment $appointment): View
    {
        $appointment->load(['applicationRequest.documentType', 'applicationRequest.payment', 'policeStation']);

        return view('appointments.show', [
            'appointment' => $appointment,
        ]);
    }

    public function edit(Request $request, Appointment $appointment): View
    {
        PoliceStation::ensureDefaultsExist();

        $policeStations = PoliceStation::query()
            ->where('is_active', true)
            ->orderBy('city')
            ->orderBy('name')
            ->get();

        $appointment->load('applicationRequest.documentType', 'policeStation');

        return view('appointments.edit', [
            'appointment' => $appointment,
            'policeStations' => $policeStations,
        ]);
    }

    public function update(AppointmentUpdateRequest $request, Appointment $appointment): RedirectResponse
    {
        $validated = $request->validated();

        $appointment->update([
            'police_station_id' => $validated['police_station_id'],
            'appointment_at' => $validated['appointment_at'],
            'status' => $validated['status'] ?? $appointment->status,
        ]);

        return redirect()
            ->route('appointments.show', $appointment)
            ->with('success', 'Termin je uspešno izmenjen.');
    }

    public function destroy(Request $request, Appointment $appointment): RedirectResponse
    {
        $appointment->delete();

        return redirect()
            ->route('appointments.index')
            ->with('status', 'Termin je obrisan.');
    }
}
