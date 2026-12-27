@extends('layouts.app')

@section('title', __('Zakazani termini') . ' — ' . __('MUP eUprava'))

@section('content')
    @php
        $locale = app()->getLocale();
        $appointmentList = $appointments ?? collect();
    @endphp

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">{{ __('Zakazani termini') }}</h1>
            <p class="text-muted mb-0">Pregled svih rezervisanih termina u policijskim stanicama za podnete zahteve.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('application-requests.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-folder2-open me-1"></i>{{ __('Moji zahtevi') }}
            </a>
            <a href="{{ route('appointments.create') }}" class="btn btn-mup">
                <i class="bi bi-calendar-plus me-1"></i>{{ __('Zakaži termin') }}
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        @if ($appointmentList->isNotEmpty())
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>{{ __('Broj zahteva') }}</th>
                            <th>{{ __('Policijska stanica') }}</th>
                            <th>Datum i vreme</th>
                            <th>Status</th>
                            <th class="text-end">{{ __('Akcije') }}</th>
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
                                            {{ $appointment->applicationRequest->documentType ? $appointment->applicationRequest->documentType->localizedName($locale) : 'Dokument' }}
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
                                        {{ $appointment->appointment_at?->format('d/m/Y H:i') }}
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
                                        <a href="{{ route('appointments.show', $appointment) }}" class="btn btn-outline-mup">
                                            <i class="bi bi-eye me-1"></i>{{ __('Detalji') }}
                                        </a>
                                        <a href="{{ route('appointments.edit', $appointment) }}" class="btn btn-outline-secondary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        @if ($appointment->applicationRequest && optional($appointment->applicationRequest->payment)->status !== 'paid')
                                            <a href="{{ route('payments.create', ['application_request_id' => $appointment->application_request_id]) }}" class="btn btn-success">
                                                <i class="bi bi-credit-card me-1"></i>{{ __('Plati') }}
                                            </a>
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
                    <i class="bi bi-calendar-plus me-1"></i>{{ __('Zakaži termin') }}
                </a>
            </div>
        @endif
    </div>
@endsection
