@extends('layouts.app')

@section('title', __('Provera ličnih podataka za zahtev') . ' — ' . __('MUP eUprava'))

@section('content')
    @include('partials.stepper', ['step' => 2])

    @php
        $locale = app()->getLocale();
        $user = auth()->user();
        $docTypes = ($documentTypes ?? collect())->isNotEmpty()
            ? $documentTypes
            : collect(\App\Models\DocumentType::defaultDefinitions())->map(
                fn (array $item, int $idx) => (object) array_merge($item, ['id' => $idx + 1, 'requiredDocuments' => collect()])
            );
        $selectedDocTypeId = old('document_type_id', request('document_type_id', optional($selectedDocumentType ?? null)->id));
        $oldApplicant = [];
        if (old('applicant_data')) {
            $decoded = json_decode(old('applicant_data'), true);
            if (is_array($decoded)) {
                $oldApplicant = $decoded;
            }
        }
        $nameParts = preg_split('/\s+/', trim((string) ($user->name ?? '')), 2);
        $defaultFirstName = $oldApplicant['first_name'] ?? ($nameParts[0] ?? '');
        $defaultLastName = $oldApplicant['last_name'] ?? ($nameParts[1] ?? '');
        $identityMethod = session('identity_method', 'password_otp');
    @endphp

    @if (session('mup_error'))
        <div class="alert alert-danger border-0 shadow-sm d-flex align-items-start gap-2 mb-4">
            <i class="bi bi-exclamation-octagon-fill fs-4"></i>
            <div>
                <strong>{{ __('Provera u bazi MUP-a') }}:</strong>
                <div class="small">{{ session('mup_error') }}</div>
            </div>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h4 fw-bold mb-1">{{ __('Provera ličnih podataka za zahtev') }}</h1>
                        <p class="small text-muted mb-0">
                            {{ $locale === 'hu'
                                ? 'Ellenőrizze és szükség esetén módosítsa az adatokat a kérelemben a Belügyminisztérium adatbázisával való egyeztetés előtt.'
                                : 'Proverite prikazane podatke (po potrebi izmenite prezime ili podatke u zahtevu) pre provere sa bazom MUP-a.' }}
                        </p>
                    </div>
                    <span class="badge bg-primary-subtle text-primary fs-6">
                        <i class="bi bi-person-vcard"></i>
                    </span>
                </div>

                <div class="card-body p-4">
                    <form id="applicationRequestForm" method="POST" action="{{ route('application-requests.store') }}" novalidate>
                        @csrf

                        <input type="hidden" name="applicant_data" id="applicant_data_json" value="{{ old('applicant_data', '{}') }}">
                        <input type="hidden" name="identity_method" value="{{ $identityMethod }}">
                        <input type="hidden" name="locale" value="{{ $locale }}">

                        <div class="mb-4">
                            <label for="document_type_id" class="form-label fw-semibold">
                                {{ __('Vrsta dokumenta') ?? 'Vrsta dokumenta' }} <span class="text-danger">*</span>
                            </label>
                            <select
                                class="form-select @error('document_type_id') is-invalid @enderror"
                                id="document_type_id"
                                name="document_type_id"
                                required
                            >
                                <option value="">-- {{ __('Izaberite vrstu dokumenta') }} --</option>
                                @foreach ($docTypes as $docType)
                                    @php
                                        $docLabel = method_exists($docType, 'localizedName')
                                            ? $docType->localizedName($locale)
                                            : ($docType->translations[$locale]['name'] ?? $docType->name);
                                        $reqDocsPayload = ($docType->requiredDocuments ?? collect())->map(fn ($d) => [
                                            'name' => $d->name,
                                            'is_required' => (bool) $d->is_required,
                                        ])->values();
                                    @endphp
                                    <option value="{{ $docType->id }}"
                                        data-slug="{{ $docType->slug ?? '' }}"
                                        data-fee="{{ number_format((float) $docType->fee, 2, ',', '.') }}"
                                        data-required-docs='@json($reqDocsPayload)'
                                        {{ (string) $selectedDocTypeId === (string) $docType->id ? 'selected' : '' }}>
                                        {{ $docLabel }} ({{ number_format((float) $docType->fee, 2, ',', '.') }} RSD)
                                    </option>
                                @endforeach
                            </select>
                            @error('document_type_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <h2 class="h6 fw-bold text-uppercase text-muted border-bottom pb-2 mb-3">
                            {{ $locale === 'hu' ? 'Személyes adatok (ellenőrzés a Belügyminisztériumnál)' : 'Lični podaci građanina (provera sa bazom MUP-a)' }}
                        </h2>

                        {{-- Razdvojeno Ime i Prezime (UC02: ispravka prezimena u formularu) --}}
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="first_name" class="form-label fw-semibold">{{ __('Ime') }}</label>
                                <input
                                    type="text"
                                    class="form-control applicant-field"
                                    id="first_name"
                                    data-key="first_name"
                                    value="{{ $defaultFirstName }}"
                                    placeholder="npr. Ema"
                                    required
                                >
                            </div>
                            <div class="col-md-6">
                                <label for="last_name" class="form-label fw-semibold">{{ __('Prezime') }}</label>
                                <input
                                    type="text"
                                    class="form-control applicant-field"
                                    id="last_name"
                                    data-key="last_name"
                                    value="{{ $defaultLastName }}"
                                    placeholder="npr. Kovaćs"
                                    required
                                >
                                <div class="form-text">
                                    {{ $locale === 'hu'
                                        ? 'A kérelemben végzett vezetéknév-módosítás nem módosítja a hivatalos anyakönyvet.'
                                        : 'Ispravka prezimena u formularu menja podatke samo u ovom zahtevu, ne i zvaničnu MUP evidenciju.' }}
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="full_name" class="form-label fw-semibold">{{ __('Ime i prezime') }}</label>
                                <input
                                    type="text"
                                    class="form-control applicant-field"
                                    id="full_name"
                                    data-key="full_name"
                                    value="{{ $oldApplicant['full_name'] ?? ($user->name ?? '') }}"
                                    required
                                >
                            </div>
                            <div class="col-md-6">
                                <label for="jmbg" class="form-label fw-semibold">{{ __('JMBG') }}</label>
                                <input
                                    type="text"
                                    class="form-control applicant-field"
                                    id="jmbg"
                                    data-key="jmbg"
                                    value="{{ $oldApplicant['jmbg'] ?? ($user->jmbg ?? '') }}"
                                    placeholder="13 cifara"
                                    maxlength="13"
                                    required
                                >
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="birth_date" class="form-label fw-semibold">{{ __('Datum rođenja') }} (dd/mm/yyyy)</label>
                                <input
                                    type="text"
                                    class="form-control font-monospace date-picker-dmy applicant-field"
                                    id="birth_date"
                                    data-key="birth_date"
                                    value="{{ !empty($oldApplicant['birth_date']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $oldApplicant['birth_date']) ? \Illuminate\Support\Carbon::parse($oldApplicant['birth_date'])->format('d/m/Y') : ($oldApplicant['birth_date'] ?? '') }}"
                                    placeholder="dd/mm/yyyy"
                                    required
                                >
                            </div>
                            <div class="col-md-6">
                                <label for="birth_place" class="form-label fw-semibold">{{ __('Mesto rođenja') }}</label>
                                <input
                                    type="text"
                                    class="form-control applicant-field"
                                    id="birth_place"
                                    data-key="birth_place"
                                    value="{{ $oldApplicant['birth_place'] ?? '' }}"
                                    placeholder="npr. Subotica / Beograd"
                                    required
                                >
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-8">
                                <label for="address" class="form-label fw-semibold">{{ __('Adresa prebivališta') }}</label>
                                <input
                                    type="text"
                                    class="form-control applicant-field"
                                    id="address"
                                    data-key="address"
                                    value="{{ $oldApplicant['address'] ?? '' }}"
                                    placeholder="Ulica i broj"
                                    required
                                >
                            </div>
                            <div class="col-md-4">
                                <label for="municipality" class="form-label fw-semibold">{{ __('Opština / Grad') }}</label>
                                <input
                                    type="text"
                                    class="form-control applicant-field"
                                    id="municipality"
                                    data-key="municipality"
                                    value="{{ $oldApplicant['municipality'] ?? '' }}"
                                    placeholder="npr. Novi Beograd"
                                    required
                                >
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="phone" class="form-label fw-semibold">{{ __('Kontakt telefon') }}</label>
                                <input
                                    type="tel"
                                    class="form-control applicant-field"
                                    id="phone"
                                    data-key="phone"
                                    value="{{ $oldApplicant['phone'] ?? ($user->phone ?? '') }}"
                                    placeholder="+381 6x xxx xxxx"
                                    required
                                >
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label fw-semibold">{{ __('Email adresa') }}</label>
                                <input
                                    type="email"
                                    class="form-control applicant-field"
                                    id="email"
                                    data-key="email"
                                    value="{{ $oldApplicant['email'] ?? ($user->email ?? '') }}"
                                    placeholder="ime.prezime@primer.rs"
                                    required
                                >
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="request_reason" class="form-label fw-semibold">{{ __('Razlog podnošenja zahteva') }}</label>
                            <select class="form-select applicant-field" id="request_reason" data-key="request_reason">
                                <option value="Izdavanje novog dokumenta (prvi put)" {{ ($oldApplicant['request_reason'] ?? '') === 'Izdavanje novog dokumenta (prvi put)' ? 'selected' : '' }}>
                                    Izdavanje novog dokumenta (prvi put)
                                </option>
                                <option value="Izdavanje prve vozačke dozvole" {{ ($oldApplicant['request_reason'] ?? '') === 'Izdavanje prve vozačke dozvole' ? 'selected' : '' }}>
                                    Izdavanje prve vozačke dozvole (UC03)
                                </option>
                                <option value="Zamena zbog isteka važenja" {{ ($oldApplicant['request_reason'] ?? '') === 'Zamena zbog isteka važenja' ? 'selected' : '' }}>
                                    Zamena zbog isteka važenja
                                </option>
                                <option value="Zamena zbog promene ličnih podataka" {{ ($oldApplicant['request_reason'] ?? '') === 'Zamena zbog promene ličnih podataka' ? 'selected' : '' }}>
                                    Zamena zbog promene ličnih podataka
                                </option>
                            </select>
                        </div>

                        @error('applicant_data')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror

                        <div class="form-check bg-light rounded p-3 ps-5 mb-3 border">
                            <input class="form-check-input" type="checkbox" id="confirmMupCheck" required>
                            <label class="form-check-label small" for="confirmMupCheck">
                                {{ $locale === 'hu'
                                    ? 'Kijelentem, hogy a megadott adatok valósak, és hozzájárulok azok ellenőrzéséhez a Belügyminisztérium nyilvántartásában.'
                                    : 'Potvrđujem da su navedeni lični podaci tačni i saglasan/na sam da aplikacija izvrši proveru podataka sa bazom podataka MUP-a.' }}
                            </label>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="simulate_mup_error" name="simulate_mup_error" value="1">
                            <label class="form-check-label small text-muted" for="simulate_mup_error">
                                [Test toka A4] Simuliraj neuspešnu proveru u MUP evidenciji
                            </label>
                        </div>

                        <div class="d-flex flex-wrap gap-2 justify-content-between">
                            <a href="{{ route('application-requests.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle me-1"></i>{{ __('Odustani') }}
                            </a>
                            <div class="d-flex flex-wrap gap-2">
                                <button type="submit" name="status" value="draft" class="btn btn-outline-mup">
                                    <i class="bi bi-save me-1"></i>{{ __('Sačuvaj kao nacrt') }}
                                </button>
                                <button type="submit" name="status" value="submitted" class="btn btn-mup btn-lg">
                                    <i class="bi bi-check2-square me-2"></i>{{ __('Potvrdi podatke i nastavi') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Desni panel: koraci, taksa i potrebna dokumentacija --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white py-3">
                    <h2 class="h6 fw-bold mb-0">
                        <i class="bi bi-info-circle text-primary me-2"></i>Pregled izabrane usluge
                    </h2>
                </div>
                <div class="card-body small">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">{{ __('Iznos takse') }}:</span>
                        <strong id="selectedFeeDisplay" class="fs-6 text-dark">- RSD</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Identifikacija:</span>
                        <span class="badge bg-info-subtle text-info">
                            {{ $identityMethod === 'certificate' ? 'eID Sertifikat' : 'Email + SMS PIN' }}
                        </span>
                    </div>
                    <h3 class="h6 fw-bold mb-2">{{ __('Potrebna dokumenta') }}</h3>
                    <ul id="requiredDocsPreview" class="list-group list-group-flush small"></ul>
                </div>
            </div>

            <div class="card border-0 shadow-sm bg-light">
                <div class="card-body small">
                    <h3 class="h6 fw-bold mb-2">
                        <i class="bi bi-shield-check text-success me-1"></i>{{ __('Provera u bazi MUP-a') }}
                    </h3>
                    <p class="text-muted mb-0">
                        Po potvrdi podataka, sistem automatski proverava identitet i prebivalište u evidenciji MUP-a. Kod zahteva za vozačku dozvolu otvara se i korak za prilaganje obaveznih dokumenata.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const form = document.getElementById('applicationRequestForm');
        const hiddenInput = document.getElementById('applicant_data_json');
        const firstInput = document.getElementById('first_name');
        const lastInput = document.getElementById('last_name');
        const fullInput = document.getElementById('full_name');
        const docSelect = document.getElementById('document_type_id');
        const reasonSelect = document.getElementById('request_reason');
        const feeDisplay = document.getElementById('selectedFeeDisplay');
        const reqDocsList = document.getElementById('requiredDocsPreview');

        if (!form || !hiddenInput) return;

        function syncFullName() {
            if (firstInput && lastInput && fullInput) {
                const combined = (firstInput.value.trim() + ' ' + lastInput.value.trim()).trim();
                if (combined) {
                    fullInput.value = combined;
                }
            }
        }

        function syncApplicantJson() {
            const payload = {};
            form.querySelectorAll('.applicant-field').forEach(function (el) {
                const key = el.getAttribute('data-key');
                if (key) {
                    payload[key] = el.value.trim();
                }
            });
            hiddenInput.value = JSON.stringify(payload);
        }

        function updateDocPreview() {
            if (!docSelect) return;
            const opt = docSelect.options[docSelect.selectedIndex];
            if (!opt || !opt.value) return;

            const fee = opt.getAttribute('data-fee') || '0,00';
            if (feeDisplay) feeDisplay.textContent = fee + ' RSD';

            const slug = opt.getAttribute('data-slug') || '';
            if (reasonSelect && slug === 'vozacka-dozvola') {
                reasonSelect.value = 'Izdavanje prve vozačke dozvole';
            }

            if (reqDocsList) {
                reqDocsList.innerHTML = '';
                let docs = [];
                try {
                    docs = JSON.parse(opt.getAttribute('data-required-docs') || '[]');
                } catch (e) {}

                if (docs.length === 0) {
                    const li = document.createElement('li');
                    li.className = 'list-group-item bg-transparent px-0 text-muted';
                    li.textContent = 'Važeća lična karta i dokaz o uplati takse.';
                    reqDocsList.appendChild(li);
                } else {
                    docs.forEach(function (d) {
                        const li = document.createElement('li');
                        li.className = 'list-group-item bg-transparent px-0 d-flex justify-content-between align-items-start gap-2';
                        li.innerHTML = '<span>' + d.name + '</span><span class="badge ' + (d.is_required ? 'bg-danger-subtle text-danger' : 'bg-secondary-subtle text-secondary') + '">' + (d.is_required ? 'Obavezno' : 'Opc.') + '</span>';
                        reqDocsList.appendChild(li);
                    });
                }
            }
            syncApplicantJson();
        }

        if (firstInput) firstInput.addEventListener('input', syncFullName);
        if (lastInput) lastInput.addEventListener('input', syncFullName);
        if (docSelect) docSelect.addEventListener('change', updateDocPreview);

        form.querySelectorAll('.applicant-field').forEach(function (el) {
            el.addEventListener('input', syncApplicantJson);
            el.addEventListener('change', syncApplicantJson);
        });

        form.addEventListener('submit', function () {
            syncApplicantJson();
        });

        updateDocPreview();
        syncApplicantJson();
    })();
</script>
@endpush
