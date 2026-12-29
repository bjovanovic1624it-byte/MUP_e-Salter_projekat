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
        $user = $request->user();

        $query = Appointment::with(['applicationRequest.documentType', 'applicationRequest.payment', 'policeStation'])
            ->latest('id');

        if (! $user->isAdmin()) {
            $query->whereHas('applicationRequest', function ($subQuery) use ($user) {
                $subQuery->where('user_id', $user->id);
            });
        }

        return view('appointments.index', [
            'appointments' => $query->get(),
        ]);
    }

    public function create(Request $request): View
    {
        PoliceStation::ensureDefaultsExist();

        $user = $request->user();
        if ($request->filled('application_request_id')) {
            $targetRequest = ApplicationRequest::findOrFail((int) $request->query('application_request_id'));
            $this->authorize('create', [Appointment::class, $targetRequest]);
        }

        $policeStations = PoliceStation::query()
            ->where('is_active', true)
            ->orderBy('city')
            ->orderBy('name')
            ->get();

        $applicationRequests = ApplicationRequest::with('documentType')
            ->when(! $user->isAdmin(), fn ($query) => $query->where('user_id', $user->id))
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

        $appRequest = ApplicationRequest::findOrFail($validated['application_request_id']);
        $this->authorize('create', [Appointment::class, $appRequest]);

        $appointment = Appointment::create([
            'application_request_id' => $appRequest->id,
            'police_station_id' => $validated['police_station_id'],
            'appointment_at' => $validated['appointment_at'],
            'status' => 'booked',
        ]);

        if (! in_array($appRequest->status, ['paid', 'completed'], true)) {
            $appRequest->update(['status' => 'scheduled']);
        }

        return redirect()
            ->route('application-requests.show', $appointment->application_request_id)
            ->with('success', 'Termin u policijskoj stanici je uspešno zakazan. Pregledajte potvrdu, potrebnu dokumentaciju i status takse.');
    }

    public function show(Request $request, Appointment $appointment): View
    {
        $appointment->load(['applicationRequest.documentType', 'applicationRequest.payment', 'policeStation']);
        $this->authorize('view', $appointment);

        return view('appointments.show', [
            'appointment' => $appointment,
        ]);
    }

    public function edit(Request $request, Appointment $appointment): View
    {
        $appointment->load('applicationRequest.documentType', 'policeStation');
        $this->authorize('update', $appointment);

        PoliceStation::ensureDefaultsExist();

        $policeStations = PoliceStation::query()
            ->where('is_active', true)
            ->orderBy('city')
            ->orderBy('name')
            ->get();

        return view('appointments.edit', [
            'appointment' => $appointment,
            'policeStations' => $policeStations,
        ]);
    }

    public function update(AppointmentUpdateRequest $request, Appointment $appointment): RedirectResponse
    {
        $appointment->load('applicationRequest');
        $this->authorize('update', $appointment);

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
        $appointment->load('applicationRequest');
        $this->authorize('delete', $appointment);

        $appointment->delete();

        return redirect()
            ->route('appointments.index')
            ->with('status', 'Termin je obrisan.');
    }
}
