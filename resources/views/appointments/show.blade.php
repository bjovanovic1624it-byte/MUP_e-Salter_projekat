@extends('layouts.app')

@section('title', 'Detalji termina — MUP eUprava')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h1 class="h4 fw-bold mb-0">Potvrda zakazanog termina</h1>
                    <a href="{{ route('appointments.index') }}" class="btn btn-sm btn-outline-secondary">{{ __('Nazad') }}</a>
                </div>
                <div class="card-body p-4">
                    <dl class="row mb-4">
                        <dt class="col-sm-4 text-muted">{{ __('Broj zahteva') }}</dt>
                        <dd class="col-sm-8 fw-semibold font-monospace">
                            @if ($appointment->applicationRequest)
                                <a href="{{ route('application-requests.show', $appointment->applicationRequest) }}">
                                    {{ $appointment->applicationRequest->request_number }}
                                </a>
                            @else
                                #{{ $appointment->application_request_id }}
                            @endif
                        </dd>
                        <dt class="col-sm-4 text-muted">{{ __('Policijska stanica') }}</dt>
                        <dd class="col-sm-8 fw-semibold">{{ optional($appointment->policeStation)->name ?? '-' }}</dd>
                        <dt class="col-sm-4 text-muted">Adresa</dt>
                        <dd class="col-sm-8">{{ optional($appointment->policeStation)->address }}, {{ optional($appointment->policeStation)->city }}</dd>
                        <dt class="col-sm-4 text-muted">Datum i vreme</dt>
                        <dd class="col-sm-8 fw-bold text-primary">{{ $appointment->appointment_at?->format('d/m/Y H:i') }}</dd>
                        <dt class="col-sm-4 text-muted">Status</dt>
                        <dd class="col-sm-8"><span class="badge bg-info-subtle text-info">{{ ucfirst($appointment->status) }}</span></dd>
                    </dl>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('appointments.edit', $appointment) }}" class="btn btn-outline-primary">
                            <i class="bi bi-calendar-range me-1"></i>Promeni termin
                        </a>
                        @if ($appointment->applicationRequest)
                            <a href="{{ route('application-requests.show', $appointment->applicationRequest) }}" class="btn btn-mup">
                                <i class="bi bi-eye me-1"></i>Pregledaj zahtev
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
