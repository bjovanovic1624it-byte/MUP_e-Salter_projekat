@extends('layouts.app')

@section('title', 'Izmena termina — MUP eUprava')

@section('content')
    @php
        $isCancelIntent = request('action') === 'cancel';
        $selectedStatus = old('status', $isCancelIntent ? 'cancelled' : $appointment->status);
    @endphp

    <div class="row justify-content-center">
        <div class="col-lg-7">
            @if ($isCancelIntent)
                <div class="alert alert-warning border-0 shadow-sm mb-4">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Otkazivanje termina / zahteva:</strong> Možete promeniti status termina na <strong>Otkazan</strong> ili potpuno obrisati zakazani termin ispod.
                </div>
            @endif

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h1 class="h4 fw-bold mb-0">Promena ili otkazivanje zakazanog termina</h1>
                    <a href="{{ route('appointments.show', $appointment) }}" class="btn btn-sm btn-outline-secondary">{{ __('Nazad') }}</a>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('appointments.update', $appointment) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="police_station_id" class="form-label fw-semibold">{{ __('Policijska stanica') }} <span class="text-danger">*</span></label>
                            <select class="form-select @error('police_station_id') is-invalid @enderror" id="police_station_id" name="police_station_id" required>
                                @foreach ($policeStations as $station)
                                    <option value="{{ $station->id }}" {{ (string) old('police_station_id', $appointment->police_station_id) === (string) $station->id ? 'selected' : '' }}>
                                        {{ $station->name }} — {{ $station->address }}, {{ $station->city }}
                                    </option>
                                @endforeach
                            </select>
                            @error('police_station_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="appointment_at" class="form-label fw-semibold">Novi datum i vreme (dd/mm/yyyy HH:mm) <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                class="form-control font-monospace datetime-picker-dmy @error('appointment_at') is-invalid @enderror"
                                id="appointment_at"
                                name="appointment_at"
                                value="{{ old('appointment_at', $appointment->appointment_at?->format('d/m/Y H:i')) }}"
                                placeholder="dd/mm/yyyy HH:mm"
                                required
                            >
                            @error('appointment_at')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="status" class="form-label fw-semibold">Status termina</label>
                            <select class="form-select" id="status" name="status">
                                @foreach (['booked' => 'Zakazan', 'rescheduled' => 'Pomeren', 'completed' => 'Završen', 'cancelled' => 'Otkazan'] as $val => $lbl)
                                    <option value="{{ $val }}" {{ $selectedStatus === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('application-requests.index') }}" class="btn btn-outline-secondary">{{ __('Odustani') }}</a>
                            <button type="submit" class="btn btn-mup">{{ __('Sačuvaj') }}</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card border-danger-subtle shadow-sm">
                <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <div>
                        <h2 class="h6 fw-bold text-danger mb-1">Trajno brisanje zakazanog termina</h2>
                        <p class="small text-muted mb-0">Uklanja postojeći termin iz baze kako biste mogli zakazati novi ili odustati od termina.</p>
                    </div>
                    <form method="POST" action="{{ route('appointments.destroy', $appointment) }}" onsubmit="return confirm('Da li ste sigurni da želite da obrišete ovaj termin?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">
                            <i class="bi bi-trash me-1"></i>{{ __('Obriši') }} termin
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
