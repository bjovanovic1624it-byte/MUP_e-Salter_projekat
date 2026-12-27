@extends('layouts.app')

@section('title', __('Prijava sertifikatom') . ' — ' . __('MUP eUprava'))

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-9 col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 border-bottom">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h1 class="h4 fw-bold mb-1">{{ __('Kvalifikovani elektronski sertifikat') }}</h1>
                            <p class="small text-muted mb-0">Elektronska identifikacija putem lične karte sa čipom i čitača kartica.</p>
                        </div>
                        <span class="badge bg-info-subtle text-info fs-5">
                            <i class="bi bi-credit-card-2-front"></i>
                        </span>
                    </div>
                </div>

                <div class="card-body p-4">
                    @if (session('certificate_error'))
                        <div class="alert alert-danger d-flex align-items-start gap-2 mb-4">
                            <i class="bi bi-exclamation-octagon-fill fs-5 mt-1"></i>
                            <div>
                                <strong>Identifikacija nije uspela!</strong>
                                <div class="small mb-2">{{ session('certificate_error') }}</div>
                                <a href="{{ route('logins.create') }}" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-box-arrow-in-right me-1"></i>Prijavi se bez sertifikata (Email + SMS PIN)
                                </a>
                            </div>
                        </div>
                    @endif

                    <div class="alert alert-light border small mb-4">
                        <ol class="mb-0 ps-3 d-grid gap-1">
                            <li>Povežite čitač pametnih kartica sa računarom.</li>
                            <li>Postavite ličnu kartu sa čipom u čitač ili pripremite aktivni eID token.</li>
                            <li>Izaberite očitani sertifikat i potvrdite identifikaciju PIN-om.</li>
                        </ol>
                    </div>

                    <form method="POST" action="{{ route('logins.certificate.store') }}" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="certificate_serial" class="form-label fw-semibold">
                                Očitani kvalifikovani sertifikat <span class="text-danger">*</span>
                            </label>
                            <select
                                class="form-select @error('certificate_serial') is-invalid @enderror"
                                id="certificate_serial"
                                name="certificate_serial"
                                required
                            >
                                <option value="CERT-RS-MUP-2026-0045" {{ old('certificate_serial') === 'CERT-RS-MUP-2026-0045' ? 'selected' : '' }}>
                                    Gavrilo Đorđević (JMBG: 2003998710045) — Serijski br. CERT-RS-MUP-2026-0045
                                </option>
                                <option value="CERT-RS-MUP-2026-0011" {{ old('certificate_serial') === 'CERT-RS-MUP-2026-0011' ? 'selected' : '' }}>
                                    Dejan Žarković (JMBG: 0101990710011) — Serijski br. CERT-RS-MUP-2026-0011
                                </option>
                                <option value="NO_CERTIFICATE" {{ old('certificate_serial') === 'NO_CERTIFICATE' ? 'selected' : '' }}>
                                    Nemam digitalni sertifikat / čitač kartica
                                </option>
                                <option value="CERT-INVALID-EXPIRED" {{ old('certificate_serial') === 'CERT-INVALID-EXPIRED' ? 'selected' : '' }}>
                                    [Test greške A1] Nevažeći / istekao sertifikat
                                </option>
                            </select>
                            @error('certificate_serial')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div id="noCertificateNotice" class="alert alert-warning small d-none mb-3">
                            <i class="bi bi-info-circle-fill me-1"></i>
                            Ukoliko nemate digitalni sertifikat, kliknite na dugme ispod i prijavite se standardnim putem (email adresa, lozinka i jednokratni SMS PIN kod).
                        </div>

                        <div id="certificateFieldsWrapper">
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="full_name" class="form-label fw-semibold">Podaci sa sertifikata (Ime i prezime)</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="full_name"
                                        name="full_name"
                                        value="{{ old('full_name', 'Gavrilo Đorđević') }}"
                                    >
                                </div>
                                <div class="col-md-6">
                                    <label for="jmbg" class="form-label fw-semibold">JMBG sa sertifikata</label>
                                    <input
                                        type="text"
                                        class="form-control @error('jmbg') is-invalid @enderror"
                                        id="jmbg"
                                        name="jmbg"
                                        value="{{ old('jmbg', '2003998710045') }}"
                                        maxlength="13"
                                    >
                                    @error('jmbg')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-check bg-light rounded p-3 ps-5 border mb-4">
                                <input
                                    class="form-check-input @error('pin_confirmed') is-invalid @enderror"
                                    type="checkbox"
                                    value="1"
                                    id="pin_confirmed"
                                    name="pin_confirmed"
                                    {{ old('pin_confirmed') ? 'checked' : '' }}
                                    required
                                >
                                <label class="form-check-label small" for="pin_confirmed">
                                    Potvrđujem elektronsku identifikaciju unosom PIN-a na čitaču lične karte / eID aplikaciji.
                                </label>
                                @error('pin_confirmed')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" id="certSubmitBtn" class="btn btn-mup btn-lg">
                                <i class="bi bi-shield-check me-2"></i>Proveri sertifikat i prijavi se
                            </button>
                            <a href="{{ route('logins.create') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Nemate sertifikat? Prijavite se emailom i SMS PIN-om
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const select = document.getElementById('certificate_serial');
        const nameInput = document.getElementById('full_name');
        const jmbgInput = document.getElementById('jmbg');
        const pinInput = document.getElementById('pin_confirmed');
        const fieldsWrapper = document.getElementById('certificateFieldsWrapper');
        const noCertNotice = document.getElementById('noCertificateNotice');
        const submitBtn = document.getElementById('certSubmitBtn');
        if (!select) return;

        function syncState() {
            const val = select.value;
            const isNoCert = val === 'NO_CERTIFICATE';

            if (fieldsWrapper) fieldsWrapper.classList.toggle('d-none', isNoCert);
            if (noCertNotice) noCertNotice.classList.toggle('d-none', !isNoCert);
            if (pinInput) pinInput.required = !isNoCert;

            if (submitBtn) {
                submitBtn.innerHTML = isNoCert
                    ? '<i class="bi bi-arrow-right-circle me-2"></i>Nastavi na prijavu bez sertifikata (Email + SMS PIN)'
                    : '<i class="bi bi-shield-check me-2"></i>Proveri sertifikat i prijavi se';
            }

            if (val === 'CERT-RS-MUP-2026-0011' && nameInput && jmbgInput) {
                nameInput.value = 'Dejan Žarković';
                jmbgInput.value = '0101990710011';
            } else if (val === 'CERT-RS-MUP-2026-0045' && nameInput && jmbgInput) {
                nameInput.value = 'Gavrilo Đorđević';
                jmbgInput.value = '2003998710045';
            }
        }

        select.addEventListener('change', syncState);
        syncState();
    })();
</script>
@endpush
