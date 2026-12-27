@extends('layouts.app')

@section('title', __('Vrste dokumenata') . ' — ' . __('MUP eUprava'))

@section('content')
    @include('partials.stepper', ['step' => 1])

    @php
        $locale = app()->getLocale();
    @endphp

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">{{ __('Dostupne vrste zahteva za lična dokumenta') }}</h1>
            <p class="text-muted mb-0">
                {{ $locale === 'hu'
                    ? 'Válassza ki az igényelni kívánt okmány típusát (pl. Útlevél, Személyi igazolvány, Vezetői engedély).'
                    : 'Izaberite kategoriju dokumenta za koji želite da podnesete zahtev (npr. Pasoš, Lična karta, Vozačka dozvola).' }}
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('document-types.create') }}" class="btn btn-outline-primary">
                <i class="bi bi-plus-lg me-1"></i>{{ __('Dodaj') }}
            </a>
            <a href="{{ route('application-requests.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>{{ __('Odustani') }}
            </a>
        </div>
    </div>

    {{-- Potrebni koraci za podnošenje zahteva --}}
    <div class="alert alert-light border shadow-sm mb-4">
        <div class="d-flex align-items-start gap-2">
            <i class="bi bi-info-circle-fill text-primary fs-5 mt-1"></i>
            <div class="small">
                <strong>{{ $locale === 'hu' ? 'A kérelem benyújtásának lépései:' : 'Koraci za podnošenje zahteva:' }}</strong>
                {{ $locale === 'hu'
                    ? '1) Okmánytípus kiválasztása → 2) Személyes adatok ellenőrzése és mellékletek feltöltése → 3) Időpontfoglalás a rendőrkapitányságon → 4) Illeték befizetése online vagy csekkel.'
                    : '1) Izaberite vrstu dokumenta → 2) Proverite lične podatke sa bazom MUP-a (i priložite dokumentaciju ako je potrebna) → 3) Izaberite policijsku stanicu i slobodan termin → 4) Izvršite uplatu takse.' }}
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
                            {{ __('Izaberite vrstu dokumenta') }}
                        </label>
                        <select id="quick_document_type_id" name="document_type_id" class="form-select" required>
                            <option value="">-- {{ __('Izaberite vrstu dokumenta') }} --</option>
                            @foreach ($documentTypes as $documentType)
                                @if ($documentType->is_active)
                                    <option value="{{ $documentType->id }}">
                                        {{ $documentType->localizedName($locale) }} ({{ number_format((float) $documentType->fee, 2, ',', '.') }} RSD)
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 d-grid">
                        <button type="submit" class="btn btn-mup">
                            <i class="bi bi-arrow-right-circle me-1"></i>{{ __('Podnesi zahtev') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="row g-4">
            @foreach ($documentTypes as $documentType)
                @php
                    $lowerName = mb_strtolower($documentType->name);
                    $isPassport = str_contains($lowerName, 'pasoš') || str_contains($lowerName, 'pasos');
                    $icon = match (true) {
                        $isPassport => 'bi-passport text-primary',
                        str_contains($lowerName, 'vozačk') => 'bi-car-front text-info',
                        str_contains($lowerName, 'lična') => 'bi-person-vcard text-success',
                        str_contains($lowerName, 'prebivali') => 'bi-house-check text-warning',
                        str_contains($lowerName, 'državljan') => 'bi-award text-danger',
                        default => 'bi-person-badge text-secondary',
                    };
                @endphp
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm card-hover {{ $isPassport ? 'border-top border-4 border-primary' : '' }}">
                        <div class="card-body d-flex flex-column p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="badge {{ $documentType->is_active ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary' }}">
                                    {{ $documentType->is_active ? __('Dostupno online') : __('Trenutno nedostupno') }}
                                </span>
                                <i class="bi {{ $icon }} fs-3"></i>
                            </div>

                            <h2 class="h5 fw-bold mb-2">{{ $documentType->localizedName($locale) }}</h2>
                            <p class="text-muted small flex-grow-1 mb-3">
                                {{ $documentType->localizedDescription($locale) ?: 'Elektronsko podnošenje zahteva, zakazivanje termina u policijskoj stanici i plaćanje republičke administrativne takse.' }}
                            </p>

                            @if ($documentType->requiredDocuments && $documentType->requiredDocuments->isNotEmpty())
                                <div class="small text-muted mb-3">
                                    <i class="bi bi-paperclip me-1"></i>
                                    {{ $locale === 'hu' ? 'Szükséges dokumentumok:' : 'Potrebna dokumenta:' }}
                                    <strong>{{ $documentType->requiredDocuments->count() }}</strong>
                                </div>
                            @endif

                            <div class="bg-light rounded p-3 mb-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="small text-muted">{{ __('Iznos takse') }}:</span>
                                    <span class="fw-bold text-dark fs-5">
                                        {{ number_format((float) $documentType->fee, 2, ',', '.') }} RSD
                                    </span>
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                @if ($documentType->is_active)
                                    <a href="{{ route('application-requests.create', ['document_type_id' => $documentType->id]) }}"
                                       class="btn btn-mup">
                                        <i class="bi bi-arrow-right-circle me-1"></i>{{ __('Izaberi') }}: {{ $documentType->localizedName($locale) }}
                                    </a>
                                @else
                                    <button type="button" class="btn btn-secondary" disabled>
                                        {{ __('Trenutno nedostupno') }}
                                    </button>
                                @endif
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('document-types.show', $documentType) }}" class="btn btn-outline-secondary">
                                        <i class="bi bi-eye me-1"></i>{{ __('Detalji') }}
                                    </a>
                                    <a href="{{ route('document-types.edit', $documentType) }}" class="btn btn-outline-secondary">
                                        <i class="bi bi-pencil me-1"></i>{{ __('Izmeni') }}
                                    </a>
                                </div>
                            </div>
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
                <a href="{{ route('document-types.create') }}" class="btn btn-mup mt-2">
                    <i class="bi bi-plus-circle me-1"></i>Dodaj vrstu dokumenta
                </a>
            </div>
        </div>
    @endif
@endsection
