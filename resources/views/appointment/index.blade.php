@extends('layouts.app')

@section('title', 'Zakazani termini — MUP eUprava')

@section('content')
    @php
        $appointmentList = $appointments ?? collect();
    @endphp

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Zakazani termini</h1>
            <p class="text-muted mb-0">Pregled svih rezervisanih termina u policijskim stanicama za podnete zahteve.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('application-requests.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-folder2-open me-1"></i>Moji zahtevi
            </a>
            <a href="{{ route('appointments.create') }}" class="btn btn-mup">
                <i class="bi bi-calendar-plus me-1"></i>Zakaži novi termin
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        @if ($appointmentList->isNotEmpty())
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Broj zahteva</th>
                            <th>Policijska stanica</th>
                            <th>Datum i vreme</th>
                            <th>Status</th>
                            <th class="text-end">Akcije</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($appointmentList as $appointment)
                            <tr>
                                <td>
                                    @if ($appointment->applicationRequest)
                                        <a href="{{ route('application-requests.show', $appointment->applicationRequest) }}" class="fw-semibold font-monospace text-decoration-none">
                                            {{ $appointment->applicationRequest->request_number }}
                                        </a>
                                        <div class="small text-muted">
                                            {{ optional($appointment->applicationRequest->documentType)->name ?? 'Dokument' }}
                                        </div>
                                    @else
                                        <span class="text-muted">#{{ $appointment->application_request_id }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ optional($appointment->policeStation)->name ?? 'Policijska stanica' }}</div>
                                    <div class="small text-muted">
                                        {{ optional($appointment->policeStation)->address ?? '-' }}
                                        @if (optional($appointment->policeStation)->city)
                                            , {{ $appointment->policeStation->city }}
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-bold text-primary">
                                        {{ $appointment->appointment_at?->format('d.m.Y. u H:i') }}
                                    </span>
                                </td>
                                <td>
                                    @if ($appointment->status === 'booked')
                                        <span class="badge bg-success-subtle text-success">Zakazan</span>
                                    @elseif ($appointment->status === 'cancelled')
                                        <span class="badge bg-danger-subtle text-danger">Otkazan</span>
                                    @else
                                        <span class="badge bg-info-subtle text-info">{{ ucfirst($appointment->status) }}</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        @if ($appointment->applicationRequest)
                                            <a href="{{ route('application-requests.show', $appointment->applicationRequest) }}" class="btn btn-outline-mup">
                                                <i class="bi bi-eye me-1"></i>Detalji zahteva
                                            </a>
                                            @if (optional($appointment->applicationRequest->payment)->status !== 'paid')
                                                <a href="{{ route('payments.create', ['application_request_id' => $appointment->application_request_id]) }}" class="btn btn-success">
                                                    <i class="bi bi-credit-card me-1"></i>Plati taksu
                                                </a>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="card-body text-center py-5">
                <i class="bi bi-calendar-x display-4 text-muted mb-3 d-block"></i>
                <h2 class="h5 fw-bold">Nema zakazanih termina</h2>
                <p class="text-muted mb-4">Izaberite zahtev i rezervišite slobodan termin u najbližoj policijskoj stanici.</p>
                <a href="{{ route('appointments.create') }}" class="btn btn-mup">
                    <i class="bi bi-calendar-plus me-1"></i>Zakaži termin
                </a>
            </div>
        @endif
    </div>
@endsection
