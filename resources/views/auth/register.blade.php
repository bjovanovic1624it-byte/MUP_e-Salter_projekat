@extends('layouts.app')

@section('title', 'Registracija korisničkog naloga — MUP eUprava')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7 col-xl-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 border-bottom">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h1 class="h4 fw-bold mb-1">Registracija korisničkog naloga</h1>
                            <p class="small text-muted mb-0">Unesite tačne lične podatke za otvaranje naloga u MUP aplikaciji.</p>
                        </div>
                        <span class="badge bg-primary-subtle text-primary fs-6">
                            <i class="bi bi-person-plus"></i>
                        </span>
                    </div>
                </div>

                <div class="card-body p-4">
                    {{-- Alternativni tok A2: informacija o aktivaciji putem emaila --}}
                    <div class="alert alert-light border d-flex align-items-start gap-2 mb-4" role="note">
                        <i class="bi bi-envelope-check text-primary fs-5"></i>
                        <div class="small">
                            <strong>Aktivacija naloga:</strong> Nakon potvrde registracije, na vašu email adresu biće poslat link za aktivaciju. Nalog ostaje neaktivan dok ne kliknete na link u email poruci.
                        </div>
                    </div>

                    <form method="POST" action="{{ route('registrations.store') }}" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">
                                Ime i prezime <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input
                                    type="text"
                                    class="form-control @error('name') is-invalid @enderror"
                                    id="name"
                                    name="name"
                                    value="{{ old('name') }}"
                                    placeholder="npr. Dejan Žarković"
                                    required
                                    autofocus
                                >
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="jmbg" class="form-label fw-semibold">
                                    JMBG <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person-vcard"></i></span>
                                    <input
                                        type="text"
                                        class="form-control @error('jmbg') is-invalid @enderror"
                                        id="jmbg"
                                        name="jmbg"
                                        value="{{ old('jmbg') }}"
                                        placeholder="13 cifara"
                                        maxlength="13"
                                        inputmode="numeric"
                                        pattern="[0-9]{13}"
                                        required
                                    >
                                    @error('jmbg')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-text">Jedinstveni matični broj građana (tačno 13 cifara).</div>
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label fw-semibold">
                                    Broj mobilnog telefona <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-phone"></i></span>
                                    <input
                                        type="tel"
                                        class="form-control @error('phone') is-invalid @enderror"
                                        id="phone"
                                        name="phone"
                                        value="{{ old('phone') }}"
                                        placeholder="+381 64 123 4567"
                                        required
                                    >
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-text">Koristi se za slanje jednokratnog SMS PIN koda.</div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">
                                Email adresa <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input
                                    type="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="ime.prezime@primer.rs"
                                    required
                                >
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="password" class="form-label fw-semibold">
                                    Lozinka <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                    <input
                                        type="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        id="password"
                                        name="password"
                                        placeholder="Najmanje 8 karaktera"
                                        required
                                    >
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label fw-semibold">
                                    Potvrda lozinke <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                    <input
                                        type="password"
                                        class="form-control"
                                        id="password_confirmation"
                                        name="password_confirmation"
                                        placeholder="Ponovite lozinku"
                                        required
                                    >
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-mup btn-lg">
                                <i class="bi bi-check2-circle me-2"></i>Potvrdi registraciju
                            </button>
                            <a href="{{ url('/') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i>Povratak na početnu stranicu
                            </a>
                        </div>
                    </form>
                </div>

                <div class="card-footer bg-light text-center py-3">
                    <span class="small text-muted">Već imate aktiviran nalog?</span>
                    <a href="{{ route('logins.create') }}" class="small fw-semibold text-decoration-none ms-1">
                        Prijavite se ovde
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
