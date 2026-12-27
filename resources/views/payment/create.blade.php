@extends('layouts.app')

@section('title', 'Plaćanje takse — MUP eUprava')

@section('content')
    @include('partials.stepper', ['step' => 4])

    @php
        $reqObj = $applicationRequest ?? null;
        $requests = $applicationRequests ?? collect();
        $selectedRequestId = old('application_request_id', request('application_request_id', optional($reqObj)->id));
        $defaultAmount = old('amount', optional($reqObj)->fee_amount ?? request('amount', '3600.00'));
        $defaultReference = old('reference_number', '97-' . now()->format('ymd') . '-' . str_pad((string) ($selectedRequestId ?: 1), 5, '0', STR_PAD_LEFT));
        $selectedMethod = old('method', 'card');
    @endphp

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 no-print">
        <div>
            <h1 class="h3 fw-bold mb-1">Plaćanje republičke administrativne takse</h1>
            <p class="text-muted mb-0">
                Izaberite preuzimanje uplatnice ili izvršite elektronsko plaćanje platnom karticom.
            </p>
        </div>
        <a href="{{ route('application-requests.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Nazad na Moje zahteve
        </a>
    </div>

    {{-- Alternativni tok A5: neuspešna transakcija --}}
    @if (session('payment_error'))
        <div class="alert alert-danger border-0 shadow-sm d-flex align-items-start gap-2 mb-4 no-print">
            <i class="bi bi-credit-card-2-back-fill fs-4"></i>
            <div>
                <strong>Plaćanje nije uspešno izvršeno.</strong>
                <div class="small">{{ session('payment_error') }} Proverite podatke kartice i pokušajte ponovo.</div>
            </div>
        </div>
    @endif

    <div class="row g-4">
        {{-- Leva kolona: Opcije plaćanja (Plati online / Preuzmi uplatnicu) --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white pt-3 pb-0 border-bottom no-print">
                    <ul class="nav nav-tabs card-header-tabs" id="paymentTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button
                                class="nav-link {{ $selectedMethod === 'card' ? 'active fw-semibold' : '' }}"
                                id="tab-card-btn"
                                data-bs-toggle="tab"
                                data-bs-target="#tab-card"
                                type="button"
                                role="tab"
                                data-method="card"
                            >
                                <i class="bi bi-credit-card me-1"></i>Plati online (karticom)
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button
                                class="nav-link {{ $selectedMethod === 'slip' ? 'active fw-semibold' : '' }}"
                                id="tab-slip-btn"
                                data-bs-toggle="tab"
                                data-bs-target="#tab-slip"
                                type="button"
                                role="tab"
                                data-method="slip"
                            >
                                <i class="bi bi-receipt me-1"></i>Preuzmi uplatnicu
                            </button>
                        </li>
                    </ul>
                </div>

                <div class="card-body p-4">
                    <form id="paymentForm" method="POST" action="{{ route('payments.store') }}" novalidate>
                        @csrf
                        <input type="hidden" name="method" id="paymentMethodInput" value="{{ $selectedMethod }}">

                        {{-- Zajednički podaci o uplati --}}
                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label for="application_request_id" class="form-label fw-semibold">
                                    Zahtev <span class="text-danger">*</span>
                                </label>
                                @if ($requests->isNotEmpty())
                                    <select
                                        class="form-select @error('application_request_id') is-invalid @enderror"
                                        id="application_request_id"
                                        name="application_request_id"
                                        required
                                    >
                                        <option value="">-- Izaberite zahtev --</option>
                                        @foreach ($requests as $req)
                                            <option value="{{ $req->id }}" {{ (string) $selectedRequestId === (string) $req->id ? 'selected' : '' }}>
                                                {{ $req->request_number }}
                                            </option>
                                        @endforeach
                                    </select>
                                @else
                                    <input
                                        type="number"
                                        class="form-control @error('application_request_id') is-invalid @enderror"
                                        id="application_request_id"
                                        name="application_request_id"
                                        value="{{ $selectedRequestId }}"
                                        placeholder="ID zahteva"
                                        min="1"
                                        required
                                    >
                                @endif
                                @error('application_request_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="reference_number" class="form-label fw-semibold">
                                    Poziv na broj
                                </label>
                                <input
                                    type="text"
                                    class="form-control font-monospace @error('reference_number') is-invalid @enderror"
                                    id="reference_number"
                                    name="reference_number"
                                    value="{{ $defaultReference }}"
                                    readonly
                                >
                                @error('reference_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="amount" class="form-label fw-semibold">
                                    Iznos takse (RSD) <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="number"
                                    step="0.01"
                                    class="form-control fw-bold @error('amount') is-invalid @enderror"
                                    id="amount"
                                    name="amount"
                                    value="{{ $defaultAmount }}"
                                    required
                                >
                                @error('amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="tab-content">
                            {{-- TAB 1: Online plaćanje karticom (UC01 koraci 34-40) --}}
                            <div class="tab-pane fade {{ $selectedMethod === 'card' ? 'show active' : '' }}" id="tab-card" role="tabpanel">
                                <div class="border rounded p-3 p-md-4 bg-light mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h2 class="h6 fw-bold mb-0">
                                            <i class="bi bi-shield-lock-fill text-success me-2"></i>Formular za elektronsko plaćanje
                                        </h2>
                                        <div class="text-muted small">
                                            <i class="bi bi-credit-card-2-front me-1"></i>Visa / Mastercard / DinaCard
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="card_holder" class="form-label fw-semibold">Ime i prezime vlasnika kartice</label>
                                        <input
                                            type="text"
                                            class="form-control card-input"
                                            id="card_holder"
                                            name="card_holder"
                                            value="{{ old('card_holder', optional(auth()->user())->name ?? '') }}"
                                            placeholder="DEJAN ZARKOVIC"
                                        >
                                    </div>

                                    <div class="mb-3">
                                        <label for="card_number" class="form-label fw-semibold">Broj platne kartice</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-credit-card"></i></span>
                                            <input
                                                type="text"
                                                class="form-control font-monospace card-input"
                                                id="card_number"
                                                name="card_number"
                                                value="{{ old('card_number') }}"
                                                placeholder="4000 1234 5678 9010"
                                                maxlength="19"
                                                inputmode="numeric"
                                            >
                                        </div>
                                    </div>

                                    <div class="row g-3">
                                        <div class="col-6">
                                            <label for="card_expiry" class="form-label fw-semibold">Važi do (MM/GG)</label>
                                            <input
                                                type="text"
                                                class="form-control font-monospace card-input"
                                                id="card_expiry"
                                                name="card_expiry"
                                                value="{{ old('card_expiry') }}"
                                                placeholder="12/29"
                                                maxlength="5"
                                            >
                                        </div>
                                        <div class="col-6">
                                            <label for="card_cvv" class="form-label fw-semibold">CVV / CVC kod</label>
                                            <input
                                                type="password"
                                                class="form-control font-monospace card-input"
                                                id="card_cvv"
                                                name="card_cvv"
                                                placeholder="123"
                                                maxlength="4"
                                                inputmode="numeric"
                                            >
                                        </div>
                                    </div>
                                </div>

                                <div class="d-grid gap-2 no-print">
                                    <button type="submit" class="btn btn-success btn-lg">
                                        <i class="bi bi-lock-fill me-2"></i>Potvrdi uplatu ({{ number_format((float) $defaultAmount, 2, ',', '.') }} RSD)
                                    </button>
                                </div>
                            </div>

                            {{-- TAB 2: Preuzimanje uplatnice (UC01 korak 33) --}}
                            <div class="tab-pane fade {{ $selectedMethod === 'slip' ? 'show active' : '' }}" id="tab-slip" role="tabpanel">
                                <div class="border border-2 border-primary-subtle rounded p-4 bg-white mb-4">
                                    <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                                        <strong class="text-uppercase small">Nalog za uplatu (Opšta uplatnica)</strong>
                                        <span class="badge bg-primary-subtle text-primary">MUP Republike Srbije</span>
                                    </div>

                                    <div class="row g-3 small">
                                        <div class="col-md-6">
                                            <div class="text-muted">Uplatilac</div>
                                            <div class="fw-semibold border-bottom pb-1">
                                                {{ optional(auth()->user())->name ?? 'Podnosilac zahteva' }}
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="text-muted">Šifra plaćanja</div>
                                            <div class="fw-semibold font-monospace border-bottom pb-1">153</div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="text-muted">Valuta / Iznos</div>
                                            <div class="fw-bold border-bottom pb-1">RSD {{ number_format((float) $defaultAmount, 2, ',', '.') }}</div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="text-muted">Svrha uplate</div>
                                            <div class="fw-semibold border-bottom pb-1">Republička administrativna taksa za izdavanje pasoša</div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="text-muted">Račun primaoca</div>
                                            <div class="fw-semibold font-monospace border-bottom pb-1">840-742221843-57</div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="text-muted">Primalac</div>
                                            <div class="fw-semibold border-bottom pb-1">Budžet Republike Srbije — MUP</div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="text-muted">Model</div>
                                            <div class="fw-semibold font-monospace border-bottom pb-1">97</div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="text-muted">Poziv na broj</div>
                                            <div class="fw-semibold font-monospace border-bottom pb-1" id="slipReferencePreview">{{ $defaultReference }}</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex flex-wrap gap-2 no-print">
                                    <button type="button" onclick="window.print()" class="btn btn-outline-mup">
                                        <i class="bi bi-printer me-1"></i>Štampaj / Preuzmi uplatnicu
                                    </button>
                                    <button type="submit" class="btn btn-mup flex-grow-1">
                                        <i class="bi bi-check2-circle me-1"></i>Sačuvaj nalog za plaćanje uplatnicom
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Desna kolona: Pregled uplate --}}
        <div class="col-lg-4 no-print">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white py-3">
                    <h2 class="h6 fw-bold mb-0">
                        <i class="bi bi-receipt-cutoff text-primary me-2"></i>Podaci o uplati
                    </h2>
                </div>
                <div class="card-body">
                    <dl class="row small mb-0">
                        <dt class="col-5 text-muted">Primalac</dt>
                        <dd class="col-7 fw-semibold">Budžet RS — MUP</dd>

                        <dt class="col-5 text-muted">Svrha</dt>
                        <dd class="col-7">Taksa za izdavanje dokumenta</dd>

                        <dt class="col-5 text-muted">Poziv na broj</dt>
                        <dd class="col-7 font-monospace">{{ $defaultReference }}</dd>

                        <dt class="col-5 text-muted">Za uplatu</dt>
                        <dd class="col-7 fw-bold text-success fs-6">{{ number_format((float) $defaultAmount, 2, ',', '.') }} RSD</dd>
                    </dl>
                </div>
            </div>

            <div class="card border-0 shadow-sm bg-light">
                <div class="card-body small text-muted">
                    <i class="bi bi-info-circle text-primary me-1"></i>
                    Po potvrdi elektronskog plaćanja, sistem automatski ažurira status takse na <strong>„Plaćena“</strong> i prikazuje potvrdu o uspešno podnetom zahtevu.
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const methodInput = document.getElementById('paymentMethodInput');
        const tabButtons = document.querySelectorAll('#paymentTabs button[data-method]');
        const cardNumberInput = document.getElementById('card_number');
        const cardExpiryInput = document.getElementById('card_expiry');
        const refInput = document.getElementById('reference_number');
        const slipRefPreview = document.getElementById('slipReferencePreview');

        tabButtons.forEach(function (btn) {
            btn.addEventListener('shown.bs.tab', function () {
                if (methodInput) {
                    methodInput.value = btn.getAttribute('data-method') || 'card';
                }
            });
        });

        if (cardNumberInput) {
            cardNumberInput.addEventListener('input', function () {
                const digits = cardNumberInput.value.replace(/\D/g, '').slice(0, 16);
                cardNumberInput.value = digits.replace(/(.{4})/g, '$1 ').trim();
            });
        }

        if (cardExpiryInput) {
            cardExpiryInput.addEventListener('input', function () {
                const digits = cardExpiryInput.value.replace(/\D/g, '').slice(0, 4);
                cardExpiryInput.value = digits.length > 2 ? digits.slice(0, 2) + '/' + digits.slice(2) : digits;
            });
        }

        if (refInput && slipRefPreview) {
            refInput.addEventListener('input', function () {
                slipRefPreview.textContent = refInput.value;
            });
        }
    })();
</script>
@endpush
