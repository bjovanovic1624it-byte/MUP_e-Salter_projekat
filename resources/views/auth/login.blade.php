@extends('layouts.app')

@section('title', __('Prijava') . ' — ' . __('MUP eUprava'))

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 border-bottom">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h1 class="h4 fw-bold mb-1">{{ __('Prijava na nalog') }}</h1>
                            <p class="small text-muted mb-0">Izaberite način prijave na portal elektronskih usluga MUP-a.</p>
                        </div>
                        <span class="badge bg-primary-subtle text-primary fs-6">
                            <i class="bi bi-box-arrow-in-right"></i>
                        </span>
                    </div>
                </div>

                <div class="card-body p-4">
                    {{-- Opcija prijave kvalifikovanim elektronskim sertifikatom (UC03) --}}
                    <div class="border rounded p-3 bg-light mb-4">
                        <div class="d-flex align-items-start gap-2 mb-2">
                            <i class="bi bi-credit-card-2-front text-primary fs-4"></i>
                            <div class="small">
                                <strong>{{ __('Kvalifikovani elektronski sertifikat') }} (eID)</strong>
                                <div class="text-muted">Prijavite se pomoću lične karte sa čipom i čitača kartica (potrebno za vozačku dozvolu).</div>
                            </div>
                        </div>
                        <a href="{{ route('logins.certificate') }}" class="btn btn-outline-primary btn-sm w-100">
                            <i class="bi bi-shield-lock me-1"></i>{{ __('Prijava sertifikatom') }}
                        </a>
                    </div>

                    <div class="alert alert-light border d-flex align-items-start gap-2 mb-4" role="note">
                        <i class="bi bi-shield-lock text-primary fs-5"></i>
                        <div class="small">
                            <strong>Dvofaktorska provera (SMS PIN):</strong> Nakon provere email adrese i lozinke, aplikacija šalje jednokratni PIN kod putem SMS poruke.
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logins.store') }}" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">
                                {{ __('Email adresa') }} <span class="text-danger">*</span>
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
                                    autofocus
                                >
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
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
                                    placeholder="Unesite lozinku"
                                    required
                                >
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label small" for="remember">
                                Zapamti prijavu na ovom uređaju
                            </label>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-mup btn-lg">
                                <i class="bi bi-arrow-right-circle me-2"></i>Nastavi na SMS PIN proveru
                            </button>
                            <a href="{{ url('/') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i>Povratak na početnu stranicu
                            </a>
                        </div>
                    </form>
                </div>

                <div class="card-footer bg-light text-center py-3">
                    <span class="small text-muted">Nemate korisnički nalog?</span>
                    <a href="{{ route('registrations.create') }}" class="small fw-semibold text-decoration-none ms-1">
                        Registrujte se ovde
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
