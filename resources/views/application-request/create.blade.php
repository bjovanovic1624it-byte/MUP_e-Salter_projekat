@extends('layouts.app')

@section('title', 'Novi zahtev — Provera ličnih podataka — MUP eUprava')

@section('content')
    @include('partials.stepper', ['step' => 2])

    @php
        $user = auth()->user();
        $docTypes = ($documentTypes ?? collect())->isNotEmpty()
            ? $documentTypes
            : collect(\App\Models\DocumentType::defaultDefinitions())->map(
                fn (array $item, int $idx) => (object) array_merge($item, ['id' => $idx + 1])
            );
        $selectedDocTypeId = old('document_type_id', request('document_type_id', optional($selectedDocumentType ?? null)->id));
        $oldApplicant = [];
        if (old('applicant_data')) {
            $decoded = json_decode(old('applicant_data'), true);
            if (is_array($decoded)) {
                $oldApplicant = $decoded;
            }
        }
    @endphp

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h4 fw-bold mb-1">Provera ličnih podataka za zahtev</h1>
                        <p class="small text-muted mb-0">
                            Proverite prikazane podatke pre poređenja sa bazom podataka MUP-a i prelaska na zakazivanje termina.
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

                        <div class="mb-4">
                            <label for="document_type_id" class="form-label fw-semibold">
                                Vrsta dokumenta <span class="text-danger">*</span>
                            </label>
                            <select
                                class="form-select @error('document_type_id') is-invalid @enderror"
                                id="document_type_id"
                                name="document_type_id"
                                required
                            >
                                <option value="">-- Izaberite vrstu dokumenta --</option>
                                @foreach ($docTypes as $docType)
                                    <option value="{{ $docType->id }}"
                                        data-fee="{{ number_format((float) $docType->fee, 2, ',', '.') }}"
                                        {{ (string) $selectedDocTypeId === (string) $docType->id ? 'selected' : '' }}>
                                        {{ $docType->name }} ({{ number_format((float) $docType->fee, 2, ',', '.') }} RSD)
                                    </option>
                                @endforeach
                            </select>
                            @error('document_type_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <h2 class="h6 fw-bold text-uppercase text-muted border-bottom pb-2 mb-3">
                            Lični podaci građanina (provera sa bazom MUP-a)
                        </h2>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="full_name" class="form-label fw-semibold">Ime i prezime</label>
                                <input
                                    type="text"
                                    class="form-control applicant-field"
                                    id="full_name"
                                    data-key="full_name"
                                    value="{{ $oldApplicant['full_name'] ?? ($user->name ?? '') }}"
                                    placeholder="npr. Dejan Žarković"
                                    required
                                >
                            </div>
                            <div class="col-md-6">
                                <label for="jmbg" class="form-label fw-semibold">JMBG</label>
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
                                <label for="birth_date" class="form-label fw-semibold">Datum rođenja</label>
                                <input
                                    type="date"
                                    class="form-control applicant-field"
                                    id="birth_date"
                                    data-key="birth_date"
                                    value="{{ $oldApplicant['birth_date'] ?? '' }}"
                                    required
                                >
                            </div>
                            <div class="col-md-6">
                                <label for="birth_place" class="form-label fw-semibold">Mesto rođenja</label>
                                <input
                                    type="text"
                                    class="form-control applicant-field"
                                    id="birth_place"
                                    data-key="birth_place"
                                    value="{{ $oldApplicant['birth_place'] ?? '' }}"
                                    placeholder="npr. Beograd"
                                    required
                                >
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-8">
                                <label for="address" class="form-label fw-semibold">Adresa prebivališta</label>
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
                                <label for="municipality" class="form-label fw-semibold">Opština / Grad</label>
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
                                <label for="phone" class="form-label fw-semibold">Kontakt telefon</label>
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
                                <label for="email" class="form-label fw-semibold">Email adresa</label>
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
                            <label for="request_reason" class="form-label fw-semibold">Razlog podnošenja zahteva</label>
                            <select class="form-select applicant-field" id="request_reason" data-key="request_reason">
                                <option value="Izdavanje novog pasoša (prvi put)" {{ ($oldApplicant['request_reason'] ?? '') === 'Izdavanje novog pasoša (prvi put)' ? 'selected' : '' }}>
                                    Izdavanje novog pasoša (prvi put)
                                </option>
                                <option value="Zamena zbog isteka važenja" {{ ($oldApplicant['request_reason'] ?? '') === 'Zamena zbog isteka važenja' ? 'selected' : '' }}>
                                    Zamena zbog isteka važenja
                                </option>
                                <option value="Zamena zbog popunjenosti ili oštećenja" {{ ($oldApplicant['request_reason'] ?? '') === 'Zamena zbog popunjenosti ili oštećenja' ? 'selected' : '' }}>
                                    Zamena zbog popunjenosti ili oštećenja
                                </option>
                                <option value="Zamena zbog promene ličnih podataka" {{ ($oldApplicant['request_reason'] ?? '') === 'Zamena zbog promene ličnih podataka' ? 'selected' : '' }}>
                                    Zamena zbog promene ličnih podataka
                                </option>
                            </select>
                        </div>

                        @error('applicant_data')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror

                        <div class="form-check bg-light rounded p-3 ps-5 mb-4 border">
                            <input class="form-check-input" type="checkbox" id="confirmMupCheck" required>
                            <label class="form-check-label small" for="confirmMupCheck">
                                Potvrđujem da su navedeni lični podaci tačni i saglasan/na sam da aplikacija izvrši proveru podataka sa bazom podataka MUP-a.
                            </label>
                        </div>

                        <div class="d-flex flex-wrap gap-2 justify-content-between">
                            <a href="{{ route('application-requests.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle me-1"></i>Odustani
                            </a>
                            <button type="submit" class="btn btn-mup btn-lg">
                                <i class="bi bi-check2-square me-2"></i>Potvrdi podatke i nastavi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Desni panel: koraci i informacije --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white py-3">
                    <h2 class="h6 fw-bold mb-0">
                        <i class="bi bi-list-ol text-primary me-2"></i>Potrebni koraci za podnošenje
                    </h2>
                </div>
                <div class="card-body">
                    <ol class="small ps-3 mb-0 d-grid gap-2">
                        <li>Provera i potvrda ličnih podataka sa bazom MUP-a.</li>
                        <li>Izbor najbliže policijske stanice i slobodnog termina.</li>
                        <li>Pregled liste obavezne dokumentacije za dolazak na šalter.</li>
                        <li>Preuzimanje uplatnice ili online plaćanje takse karticom.</li>
                    </ol>
                </div>
            </div>

            <div class="card border-0 shadow-sm bg-light">
                <div class="card-body small">
                    <h3 class="h6 fw-bold mb-2">
                        <i class="bi bi-shield-check text-success me-1"></i>Provera u bazi MUP-a
                    </h3>
                    <p class="text-muted mb-0">
                        Po potvrdi podataka, sistem automatski proverava identitet i prebivalište u evidenciji MUP-a i otvara sledeći korak za zakazivanje termina.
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
        if (!form || !hiddenInput) return;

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

        form.querySelectorAll('.applicant-field').forEach(function (el) {
            el.addEventListener('input', syncApplicantJson);
            el.addEventListener('change', syncApplicantJson);
        });

        form.addEventListener('submit', function () {
            syncApplicantJson();
        });

        syncApplicantJson();
    })();
</script>
@endpush
