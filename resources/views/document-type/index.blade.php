@extends('layouts.app')

@section('title', 'Vrste zahteva za dokumenta — MUP eUprava')

@section('content')
    @include('partials.stepper', ['step' => 1])

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Dostupne vrste zahteva za lična dokumenta</h1>
            <p class="text-muted mb-0">Izaberite kategoriju dokumenta za koji želite da podnesete zahtev (npr. „Pasoš“).</p>
        </div>
        {{-- Alternativni tok A6: odustajanje i povratak na početnu stranicu naloga --}}
        <a href="{{ route('application-requests.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Odustani i vrati se na nalog
        </a>
    </div>

    {{-- Potrebni koraci za podnošenje zahteva (UC01 korak 23) --}}
    <div class="alert alert-light border shadow-sm mb-4">
        <div class="d-flex align-items-start gap-2">
            <i class="bi bi-info-circle-fill text-primary fs-5 mt-1"></i>
            <div class="small">
                <strong>Koraci za podnošenje zahteva:</strong>
                1) Izaberite vrstu dokumenta → 2) Proverite lične podatke sa bazom MUP-a → 3) Izaberite policijsku stanicu i slobodan termin → 4) Pregledajte dokumentaciju i izvršite uplatu takse.
            </div>
        </div>
    </div>

    @if (isset($documentTypes) && $documentTypes->isNotEmpty())
        {{-- Brzi izbor vrste dokumenta iz padajućeg menija --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('application-requests.create') }}" class="row g-2 align-items-end">
                    <div class="col-md-8">
                        <label for="quick_document_type_id" class="form-label fw-semibold mb-1">
                            Brzi izbor vrste dokumenta
                        </label>
                        <select id="quick_document_type_id" name="document_type_id" class="form-select" required>
                            <option value="">-- Izaberite vrstu dokumenta --</option>
                            @foreach ($documentTypes as $documentType)
                                @if ($documentType->is_active)
                                    <option value="{{ $documentType->id }}">
                                        {{ $documentType->name }} ({{ number_format((float) $documentType->fee, 2, ',', '.') }} RSD)
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 d-grid">
                        <button type="submit" class="btn btn-mup">
                            <i class="bi bi-arrow-right-circle me-1"></i>Podnesi zahtev
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="row g-4">
            @foreach ($documentTypes as $documentType)
                @php
                    $isPassport = str_contains(mb_strtolower($documentType->name), 'pasoš')
                        || str_contains(mb_strtolower($documentType->name), 'pasos');
                @endphp
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm card-hover {{ $isPassport ? 'border-top border-4 border-primary' : '' }}">
                        <div class="card-body d-flex flex-column p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="badge {{ $documentType->is_active ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary' }}">
                                    {{ $documentType->is_active ? 'Dostupno online' : 'Trenutno nedostupno' }}
                                </span>
                                <i class="bi {{ $isPassport ? 'bi-passport text-primary' : 'bi-person-badge text-secondary' }} fs-3"></i>
                            </div>

                            <h2 class="h5 fw-bold mb-2">{{ $documentType->name }}</h2>
                            <p class="text-muted small flex-grow-1 mb-3">
                                {{ $documentType->description ?: 'Elektronsko podnošenje zahteva, zakazivanje termina u policijskoj stanici i plaćanje republičke administrativne takse.' }}
                            </p>

                            <div class="bg-light rounded p-3 mb-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="small text-muted">Iznos takse:</span>
                                    <span class="fw-bold text-dark fs-5">
                                        {{ number_format((float) $documentType->fee, 2, ',', '.') }} RSD
                                    </span>
                                </div>
                            </div>

                            @if ($documentType->is_active)
                                <a href="{{ route('application-requests.create', ['document_type_id' => $documentType->id]) }}"
                                   class="btn btn-mup w-100">
                                    <i class="bi bi-arrow-right-circle me-1"></i>Izaberi {{ $documentType->name }}
                                </a>
                            @else
                                <button type="button" class="btn btn-secondary w-100" disabled>
                                    Trenutno nije dostupno
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-folder-x display-5 text-muted mb-3 d-block"></i>
                <h2 class="h5 fw-bold">Trenutno nema definisanih vrsta dokumenata</h2>
                <p class="text-muted mb-4">
                    U bazi podataka još nisu dodate vrste dokumenata. Možete direktno preći na obrazac za podnošenje novog zahteva ili se vratiti na listu zahteva.
                </p>
                <div class="d-flex justify-content-center gap-2">
                    <a href="{{ route('application-requests.create') }}" class="btn btn-mup">
                        <i class="bi bi-plus-circle me-1"></i>Podnesi novi zahtev
                    </a>
                    <a href="{{ route('application-requests.index') }}" class="btn btn-outline-secondary">
                        Nazad na Moje zahteve
                    </a>
                </div>
            </div>
        </div>
    @endif
@endsection
