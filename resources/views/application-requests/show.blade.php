@extends('layouts.app')

@section('title', 'Zahtev ' . $applicationRequest->request_number . ' — ' . __('MUP eUprava'))

@section('content')
    @php
        $locale = app()->getLocale();
        $appointment = $applicationRequest->appointment;
        $payment = $applicationRequest->payment;
        $isPaid = optional($payment)->status === 'paid';
        $applicantData = is_array($applicationRequest->applicant_data)
            ? $applicationRequest->applicant_data
            : (json_decode((string) $applicationRequest->applicant_data, true) ?: []);

        $currentStep = 2;
        if ($applicationRequest->status !== 'draft') {
            $currentStep = 3;
        }
        if ($appointment && !$isPaid) {
            $currentStep = 4;
        } elseif ($appointment && $isPaid) {
            $currentStep = 5;
        }

        $requiredDocs = optional($applicationRequest->documentType)->requiredDocuments ?? collect();
        $uploadedDocs = $applicationRequest->uploadedDocuments ?? collect();
        $uploadedByReqId = $uploadedDocs->keyBy('required_document_id');

        $missingRequiredDocs = $requiredDocs
            ->where('is_required', true)
            ->filter(fn ($reqDoc) => ! $uploadedByReqId->has($reqDoc->id));

        $isDriverLicense = optional($applicationRequest->documentType)->slug === 'vozacka-dozvola'
            || str_contains(mb_strtolower((string) optional($applicationRequest->documentType)->name), 'vozačk');

        $fieldLabels = [
            'first_name' => __('Ime'),
            'last_name' => __('Prezime'),
            'full_name' => __('Ime i prezime'),
            'jmbg' => __('JMBG'),
            'birth_date' => __('Datum rođenja'),
            'birth_place' => __('Mesto rođenja'),
            'address' => __('Adresa prebivališta'),
            'municipality' => __('Opština / Grad'),
            'phone' => __('Kontakt telefon'),
            'email' => __('Email adresa'),
            'request_reason' => __('Razlog podnošenja zahteva'),
        ];
    @endphp

    @include('partials.stepper', ['step' => $currentStep])

    {{-- Poruka o uspešno podnetom zahtevu (UC01, UC02, UC03) --}}
    @if ($isPaid && $appointment)
        <div class="alert alert-success border-0 shadow-sm d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
            <div class="d-flex align-items-center gap-3">
                <i class="bi bi-check-circle-fill fs-2"></i>
                <div>
                    <h2 class="h5 fw-bold mb-1">{{ __('Uspešno podnet zahtev!') }}</h2>
                    <p class="mb-0 small">
                        Taksa je evidentirana kao <strong>{{ __('Plaćena') }}</strong>, a vaš termin u policijskoj stanici je potvrđen.
                    </p>
                </div>
            </div>
            <a href="{{ route('application-requests.index') }}" class="btn btn-success">
                <i class="bi bi-list-ul me-1"></i>{{ __('Pokaži na listi zahteva') }}
            </a>
        </div>
    @elseif ($applicationRequest->status === 'draft')
        <div class="alert alert-warning border-0 shadow-sm d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
            <div>
                <strong>Zahtev je sačuvan kao nacrt (Draft).</strong>
                <div class="small">Možete izmeniti lične podatke ili potvrditi podnošenje zahteva kada budete spremni.</div>
            </div>
            <form method="POST" action="{{ route('application-requests.update', $applicationRequest) }}">
                @csrf
                @method('PUT')
                <input type="hidden" name="status" value="submitted">
                <button type="submit" class="btn btn-mup btn-sm">
                    <i class="bi bi-send-check me-1"></i>{{ __('Potvrdi podnošenje zahteva') }}
                </button>
            </form>
        </div>
    @endif

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                <h1 class="h3 fw-bold mb-0">Zahtev {{ $applicationRequest->request_number }}</h1>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                    {{ $applicationRequest->documentType ? $applicationRequest->documentType->localizedName($locale) : 'Dokument' }}
                </span>
                <span class="badge bg-info-subtle text-info">
                    {{ $applicationRequest->identity_method === 'certificate' ? 'eID Sertifikat' : 'SMS PIN' }}
                </span>
            </div>
            <p class="text-muted small mb-0">
                Status: <strong>{{ ucfirst($applicationRequest->status) }}</strong>
                @if ($applicationRequest->submitted_at)
                    · Podnet: {{ \Illuminate\Support\Carbon::parse($applicationRequest->submitted_at)->format('d/m/Y H:i') }}
                @endif
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2 no-print">
            <a href="{{ route('application-requests.edit', $applicationRequest) }}" class="btn btn-outline-primary">
                <i class="bi bi-pencil me-1"></i>{{ __('Izmeni podatke') }}
            </a>
            <a href="{{ route('application-requests.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>{{ __('Moji zahtevi') }}
            </a>
            <button type="button" onclick="window.print()" class="btn btn-outline-mup">
                <i class="bi bi-printer me-1"></i>{{ __('Štampaj potvrdu') }}
            </button>
        </div>
    </div>

    {{-- UC03: Informacije o fizičkom dolasku u MUP --}}
    @if ($applicationRequest->physical_visit_required || $isDriverLicense)
        <div class="alert alert-info border-0 shadow-sm d-flex align-items-start gap-3 mb-4">
            <i class="bi bi-building-exclamation fs-3 text-info"></i>
            <div>
                <h2 class="h6 fw-bold mb-1">{{ __('Fizički dolazak u MUP') }} — Obaveštenje za građanina</h2>
                <p class="small mb-0">
                    Nakon elektronskog podnošenja zahteva, neophodan je fizički dolazak u izabranu policijsku stanicu u zakazanom terminu radi:
                    <strong>predaje originalnih dokumenata na uvid, obavljanja biometrijskih radnji (fotografisanje i potpis) i naknadnog preuzimanja izrađene vozačke dozvole</strong>.
                </p>
            </div>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-7 d-flex flex-column gap-4">
            {{-- Zakazani termin --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h5 fw-bold mb-0">
                        <i class="bi bi-calendar2-check text-primary me-2"></i>{{ __('Zakazani termin') }}
                    </h2>
                    @if ($appointment)
                        <span class="badge bg-success-subtle text-success">Potvrđen termin</span>
                    @else
                        <span class="badge bg-warning-subtle text-warning-emphasis">Nije zakazano</span>
                    @endif
                </div>
                <div class="card-body">
                    @if ($appointment)
                        <div class="row g-3 mb-3">
                            <div class="col-sm-6">
                                <div class="small text-muted">{{ __('Policijska stanica') }}</div>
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
                                    {{ $appointment->appointment_at?->format('d/m/Y H:i') }}
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted">Status termina</div>
                                <div>
                                    <span class="badge bg-info-subtle text-info">{{ ucfirst($appointment->status) }}</span>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('appointments.edit', $appointment) }}" class="btn btn-sm btn-outline-primary no-print">
                            <i class="bi bi-calendar-range me-1"></i>Promeni termin (ponovno zakazivanje)
                        </a>
                    @else
                        <p class="text-muted mb-3">
                            Za ovaj zahtev još niste izabrali policijsku stanicu i termin dolaska.
                        </p>
                        <a href="{{ route('appointments.create', ['application_request_id' => $applicationRequest->id]) }}" class="btn btn-mup">
                            <i class="bi bi-calendar-plus me-1"></i>{{ __('Zakaži termin') }}
                        </a>
                    @endif
                </div>
            </div>

            {{-- UC03: Potrebna i priložena dokumentacija (upload PDF/JPG/PNG) --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h5 fw-bold mb-0">
                        <i class="bi bi-file-earmark-arrow-up text-primary me-2"></i>{{ __('Potrebna dokumenta') }} i prilozi
                    </h2>
                    @if ($isDriverLicense && $missingRequiredDocs->isNotEmpty())
                        <span class="badge bg-danger-subtle text-danger">Nedostaju obavezna dokumenta ({{ $missingRequiredDocs->count() }})</span>
                    @elseif ($requiredDocs->isNotEmpty())
                        <span class="badge bg-success-subtle text-success">Kompletirano</span>
                    @endif
                </div>
                <div class="card-body">
                    @if ($isDriverLicense && $missingRequiredDocs->isNotEmpty())
                        <div class="alert alert-warning small mb-3">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i>
                            <strong>Nedostaje obavezna dokumentacija:</strong> Da biste kompletirali zahtev za vozačku dozvolu, priložite sva tri obavezna dokumenta (potvrda o položenom vozačkom ispitu, potvrda o prvoj pomoći i važeće lekarsko uverenje).
                        </div>
                    @endif

                    @if ($requiredDocs->isNotEmpty())
                        <ul class="list-group list-group-flush mb-4">
                            @foreach ($requiredDocs as $reqDoc)
                                @php
                                    $uploaded = $uploadedByReqId->get($reqDoc->id);
                                    $isFeeProof = str_contains(mb_strtolower($reqDoc->name), 'dokaz o uplati');
                                @endphp
                                <li class="list-group-item px-0">
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                        <div>
                                            <div class="fw-semibold">{{ $reqDoc->name }}</div>
                                            @if ($reqDoc->description)
                                                <div class="small text-muted">{{ $reqDoc->description }}</div>
                                            @endif
                                        </div>
                                        @if ($uploaded)
                                            <span class="badge bg-success-subtle text-success">
                                                <i class="bi bi-check-circle me-1"></i>Otpremljeno
                                            </span>
                                        @elseif ($isFeeProof && $isPaid)
                                            <span class="badge bg-success-subtle text-success">
                                                <i class="bi bi-check-circle me-1"></i>Plaćeno online
                                            </span>
                                        @else
                                            <span class="badge {{ $reqDoc->is_required ? 'bg-danger-subtle text-danger' : 'bg-secondary-subtle text-secondary' }}">
                                                {{ $reqDoc->is_required ? __('Obavezno') : __('Po potrebi') }}
                                            </span>
                                        @endif
                                    </div>

                                    @if ($uploaded)
                                        <div class="d-flex justify-content-between align-items-center bg-light rounded px-3 py-2 small">
                                            <span>
                                                <i class="bi bi-file-earmark-check text-success me-1"></i>
                                                <strong>{{ $uploaded->original_name }}</strong>
                                                <span class="text-muted">({{ $uploaded->mime_type }})</span>
                                            </span>
                                            <form method="POST" action="{{ route('uploaded-documents.destroy', [$uploaded, 'back_to_request' => 1]) }}" class="no-print">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-link text-danger p-0">Ukloni</button>
                                            </form>
                                        </div>
                                    @elseif (! ($isFeeProof && $isPaid))
                                        <form method="POST" action="{{ route('uploaded-documents.store') }}" enctype="multipart/form-data" class="row g-2 align-items-center no-print">
                                            @csrf
                                            <input type="hidden" name="application_request_id" value="{{ $applicationRequest->id }}">
                                            <input type="hidden" name="required_document_id" value="{{ $reqDoc->id }}">
                                            <input type="hidden" name="redirect_to" value="request">
                                            <div class="col-sm-8">
                                                <input type="file" name="document_file" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png" required>
                                            </div>
                                            <div class="col-sm-4 d-grid">
                                                <button type="submit" class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-cloud-upload me-1"></i>Priloži
                                                </button>
                                            </div>
                                        </form>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="small text-muted mb-3">
                            Prilikom dolaska u policijsku stanicu ponesite važeću ličnu kartu i dokaz o uplati takse.
                        </p>
                    @endif

                    <a href="{{ route('uploaded-documents.create', ['application_request_id' => $applicationRequest->id]) }}" class="btn btn-sm btn-outline-secondary no-print">
                        <i class="bi bi-paperclip me-1"></i>Dodaj dodatni prilog
                    </a>
                </div>
            </div>

            {{-- Lični podaci podnosioca --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h5 fw-bold mb-0">
                        <i class="bi bi-person-lines-fill text-primary me-2"></i>Lični podaci podnosioca
                    </h2>
                    <a href="{{ route('application-requests.edit', $applicationRequest) }}" class="btn btn-sm btn-outline-primary no-print">
                        <i class="bi bi-pencil me-1"></i>{{ __('Izmeni') }}
                    </a>
                </div>
                <div class="card-body">
                    @if (!empty($applicantData))
                        <dl class="row mb-0">
                            @foreach ($applicantData as $key => $value)
                                @php
                                    $displayVal = is_array($value) ? implode(', ', $value) : ($value ?: '-');
                                    if ($key === 'birth_date' && is_string($displayVal) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $displayVal)) {
                                        $displayVal = \Illuminate\Support\Carbon::parse($displayVal)->format('d/m/Y');
                                    }
                                @endphp
                                <dt class="col-sm-5 text-muted small py-1">{{ $fieldLabels[$key] ?? ucfirst(str_replace('_', ' ', $key)) }}</dt>
                                <dd class="col-sm-7 fw-semibold py-1 mb-0">{{ $displayVal }}</dd>
                            @endforeach
                        </dl>
                    @else
                        <p class="text-muted small mb-0">Podaci podnosioca su povezani sa nalogom: <strong>{{ optional($applicationRequest->user)->name ?? '-' }}</strong>.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Desna kolona: Taksa i plaćanje --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h5 fw-bold mb-0">
                        <i class="bi bi-credit-card text-primary me-2"></i>{{ __('Taksa i status') }}
                    </h2>
                    @if ($isPaid)
                        <span class="badge bg-success">{{ __('Plaćena') }}</span>
                    @elseif (optional($payment)->status === 'failed')
                        <span class="badge bg-danger">{{ __('Neuspešna') }}</span>
                    @elseif ($payment)
                        <span class="badge bg-warning text-dark">{{ __('Na čekanju') }}</span>
                    @else
                        <span class="badge bg-secondary">{{ __('Neplaćena') }}</span>
                    @endif
                </div>
                <div class="card-body p-4">
                    <div class="bg-light rounded p-3 mb-3">
                        <div class="small text-muted">{{ __('Iznos takse') }}</div>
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
                            <dd class="col-6 fw-semibold">{{ $isPaid ? __('Plaćena') : ucfirst($payment->status) }}</dd>

                            @if ($payment->paid_at)
                                <dt class="col-6 text-muted">Datum uplate</dt>
                                <dd class="col-6 fw-semibold">{{ \Illuminate\Support\Carbon::parse($payment->paid_at)->format('d/m/Y H:i') }}</dd>
                            @endif
                        </dl>
                    @endif

                    @if (!$isPaid)
                        <div class="d-grid gap-2 no-print">
                            <a href="{{ route('payments.create', ['application_request_id' => $applicationRequest->id]) }}" class="btn btn-success btn-lg">
                                <i class="bi bi-credit-card me-2"></i>{{ __('Pređi na plaćanje takse') }}
                            </a>
                            @if (!$appointment)
                                <a href="{{ route('appointments.create', ['application_request_id' => $applicationRequest->id]) }}" class="btn btn-outline-mup">
                                    <i class="bi bi-calendar-plus me-1"></i>{{ __('Zakaži termin') }}
                                </a>
                            @endif
                        </div>
                    @else
                        <div class="alert alert-success small mb-0">
                            <i class="bi bi-check-circle me-1"></i>
                            Uplata je uspešno evidentirana. Ponesite ličnu kartu i potrebnu dokumentaciju u zakazano vreme.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
