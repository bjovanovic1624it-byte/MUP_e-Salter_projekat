@extends('layouts.app')

@section('title', 'Detalji zahteva ' . $applicationRequest->request_number . ' — MUP eUprava')

@section('content')
    @php
        $appointment = $applicationRequest->appointment;
        $payment = $applicationRequest->payment;
        $isPaid = optional($payment)->status === 'paid';
        $applicantData = is_array($applicationRequest->applicant_data)
            ? $applicationRequest->applicant_data
            : (json_decode((string) $applicationRequest->applicant_data, true) ?: []);

        $currentStep = 3;
        if ($appointment && !$isPaid) {
            $currentStep = 4;
        } elseif ($appointment && $isPaid) {
            $currentStep = 5;
        }

        $requiredDocs = optional($applicationRequest->documentType)->requiredDocuments ?? collect();

        $fieldLabels = [
            'full_name' => 'Ime i prezime',
            'jmbg' => 'JMBG',
            'birth_date' => 'Datum rođenja',
            'birth_place' => 'Mesto rođenja',
            'address' => 'Adresa prebivališta',
            'municipality' => 'Opština / Grad',
            'phone' => 'Kontakt telefon',
            'email' => 'Email adresa',
            'request_reason' => 'Razlog podnošenja zahteva',
        ];
    @endphp

    @include('partials.stepper', ['step' => $currentStep])

    {{-- Koraci 41-42: Poruka o uspešno podnetom zahtevu i dugme "Pokaži na listi zahteva" --}}
    @if ($isPaid)
        <div class="alert alert-success border-0 shadow-sm d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
            <div class="d-flex align-items-center gap-3">
                <i class="bi bi-check-circle-fill fs-2"></i>
                <div>
                    <h2 class="h5 fw-bold mb-1">Uspešno podnet zahtev!</h2>
                    <p class="mb-0 small">
                        Taksa je evidentirana kao <strong>Plaćena</strong>, a vaš termin u policijskoj stanici je potvrđen.
                    </p>
                </div>
            </div>
            <a href="{{ route('application-requests.index') }}" class="btn btn-success">
                <i class="bi bi-list-ul me-1"></i>Pokaži na listi zahteva
            </a>
        </div>
    @endif

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h1 class="h3 fw-bold mb-0">Zahtev {{ $applicationRequest->request_number }}</h1>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                    {{ optional($applicationRequest->documentType)->name ?? 'Pasoš' }}
                </span>
            </div>
            <p class="text-muted small mb-0">
                Status zahteva: <strong>{{ ucfirst($applicationRequest->status) }}</strong>
                @if ($applicationRequest->submitted_at)
                    · Podnet: {{ \Illuminate\Support\Carbon::parse($applicationRequest->submitted_at)->format('d.m.Y. H:i') }}
                @endif
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2 no-print">
            <a href="{{ route('application-requests.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Moji zahtevi
            </a>
            <button type="button" onclick="window.print()" class="btn btn-outline-mup">
                <i class="bi bi-printer me-1"></i>Štampaj potvrdu
            </button>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7 d-flex flex-column gap-4">
            {{-- Zakazani termin (korak 31) --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h5 fw-bold mb-0">
                        <i class="bi bi-calendar2-check text-primary me-2"></i>Zakazani termin
                    </h2>
                    @if ($appointment)
                        <span class="badge bg-success-subtle text-success">Potvrđen termin</span>
                    @else
                        <span class="badge bg-warning-subtle text-warning-emphasis">Nije zakazano</span>
                    @endif
                </div>
                <div class="card-body">
                    @if ($appointment)
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="small text-muted">Policijska stanica</div>
                                <div class="fw-semibold">{{ optional($appointment->policeStation)->name ?? 'Policijska stanica' }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted">Adresa i grad</div>
                                <div class="fw-semibold">
                                    {{ optional($appointment->policeStation)->address ?? '-' }}
                                    @if (optional($appointment->policeStation)->city)
                                        , {{ $appointment->policeStation->city }}
                                    @endif
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted">Datum i vreme</div>
                                <div class="fw-bold text-primary fs-5">
                                    {{ $appointment->appointment_at?->format('d.m.Y. u H:i') }}
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted">Status termina</div>
                                <div>
                                    <span class="badge bg-info-subtle text-info">{{ ucfirst($appointment->status) }}</span>
                                </div>
                            </div>
                        </div>
                    @else
                        <p class="text-muted mb-3">
                            Za ovaj zahtev još niste izabrali policijsku stanicu i termin dolaska.
                        </p>
                        <a href="{{ route('appointments.create', ['application_request_id' => $applicationRequest->id]) }}" class="btn btn-mup">
                            <i class="bi bi-calendar-plus me-1"></i>Zakaži termin u policijskoj stanici
                        </a>
                    @endif
                </div>
            </div>

            {{-- Lista potrebne dokumentacije (korak 31) --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h2 class="h5 fw-bold mb-0">
                        <i class="bi bi-file-earmark-check text-primary me-2"></i>Lista potrebne dokumentacije
                    </h2>
                </div>
                <div class="card-body">
                    <p class="small text-muted">
                        Prilikom dolaska na zakazani termin u policijsku stanicu potrebno je poneti sledeća dokumenta:
                    </p>

                    @if ($requiredDocs->isNotEmpty())
                        <ul class="list-group list-group-flush">
                            @foreach ($requiredDocs as $reqDoc)
                                <li class="list-group-item px-0 d-flex justify-content-between align-items-start gap-2">
                                    <div>
                                        <div class="fw-semibold">{{ $reqDoc->name }}</div>
                                        @if ($reqDoc->description)
                                            <div class="small text-muted">{{ $reqDoc->description }}</div>
                                        @endif
                                    </div>
                                    <span class="badge {{ $reqDoc->is_required ? 'bg-danger-subtle text-danger' : 'bg-secondary-subtle text-secondary' }}">
                                        {{ $reqDoc->is_required ? 'Obavezno' : 'Po potrebi' }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="fw-semibold">Važeća lična karta Republike Srbije</div>
                                    <div class="small text-muted">Original na uvid radi utvrđivanja identiteta.</div>
                                </div>
                                <span class="badge bg-danger-subtle text-danger">Obavezno</span>
                            </li>
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="fw-semibold">Prethodni pasoš</div>
                                    <div class="small text-muted">Na uvid i poništavanje (ukoliko ste ranije posedovali pasoš).</div>
                                </div>
                                <span class="badge bg-secondary-subtle text-secondary">Ako postoji</span>
                            </li>
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="fw-semibold">Dokaz o uplati republičke administrativne takse</div>
                                    <div class="small text-muted">Automatski evidentirano ukoliko je plaćeno online putem portala.</div>
                                </div>
                                <span class="badge {{ $isPaid ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                                    {{ $isPaid ? 'Plaćeno online' : 'Obavezno' }}
                                </span>
                            </li>
                        </ul>
                    @endif
                </div>
            </div>

            {{-- Lični podaci podnosioca --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h2 class="h5 fw-bold mb-0">
                        <i class="bi bi-person-lines-fill text-primary me-2"></i>Lični podaci podnosioca
                    </h2>
                </div>
                <div class="card-body">
                    @if (!empty($applicantData))
                        <dl class="row mb-0">
                            @foreach ($applicantData as $key => $value)
                                <dt class="col-sm-5 text-muted small py-1">{{ $fieldLabels[$key] ?? ucfirst(str_replace('_', ' ', $key)) }}</dt>
                                <dd class="col-sm-7 fw-semibold py-1 mb-0">{{ is_array($value) ? implode(', ', $value) : ($value ?: '-') }}</dd>
                            @endforeach
                        </dl>
                    @else
                        <p class="text-muted small mb-0">Podaci podnosioca su povezani sa korisničkim nalogom: <strong>{{ optional($applicationRequest->user)->name ?? '-' }}</strong>.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Desna kolona: Taksa i plaćanje (koraci 31-33) --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h5 fw-bold mb-0">
                        <i class="bi bi-credit-card text-primary me-2"></i>Taksa i plaćanje
                    </h2>
                    @if ($isPaid)
                        <span class="badge bg-success">Plaćena</span>
                    @elseif (optional($payment)->status === 'failed')
                        <span class="badge bg-danger">Neuspešna</span>
                    @elseif ($payment)
                        <span class="badge bg-warning text-dark">Na čekanju</span>
                    @else
                        <span class="badge bg-secondary">Neplaćena</span>
                    @endif
                </div>
                <div class="card-body p-4">
                    <div class="bg-light rounded p-3 mb-3">
                        <div class="small text-muted">Iznos republičke administrativne takse</div>
                        <div class="display-6 fw-bold text-dark">
                            {{ number_format((float) $applicationRequest->fee_amount, 2, ',', '.') }} <span class="fs-5">RSD</span>
                        </div>
                    </div>

                    @if ($payment)
                        <dl class="row small mb-3">
                            <dt class="col-6 text-muted">Poziv na broj</dt>
                            <dd class="col-6 fw-semibold font-monospace">{{ $payment->reference_number ?? '-' }}</dd>

                            <dt class="col-6 text-muted">Način plaćanja</dt>
                            <dd class="col-6 fw-semibold">{{ $payment->method === 'card' ? 'Online karticom' : ucfirst($payment->method) }}</dd>

                            <dt class="col-6 text-muted">Status uplate</dt>
                            <dd class="col-6 fw-semibold">{{ $isPaid ? 'Plaćena' : ucfirst($payment->status) }}</dd>

                            @if ($payment->paid_at)
                                <dt class="col-6 text-muted">Datum uplate</dt>
                                <dd class="col-6 fw-semibold">{{ \Illuminate\Support\Carbon::parse($payment->paid_at)->format('d.m.Y. H:i') }}</dd>
                            @endif
                        </dl>
                    @endif

                    @if (!$isPaid)
                        <div class="d-grid gap-2 no-print">
                            <a href="{{ route('payments.create', ['application_request_id' => $applicationRequest->id]) }}" class="btn btn-success btn-lg">
                                <i class="bi bi-credit-card me-2"></i>Pređi na plaćanje takse
                            </a>
                            @if (!$appointment)
                                <a href="{{ route('appointments.create', ['application_request_id' => $applicationRequest->id]) }}" class="btn btn-outline-mup">
                                    <i class="bi bi-calendar-plus me-1"></i>Prvo zakaži termin
                                </a>
                            @endif
                        </div>
                    @else
                        <div class="alert alert-success small mb-0">
                            <i class="bi bi-check-circle me-1"></i>
                            Uplata je uspešno evidentirana. Ponesite ličnu kartu u zakazano vreme.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
