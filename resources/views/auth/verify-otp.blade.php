@extends('layouts.app')

@section('title', 'Potvrda SMS PIN koda — MUP eUprava')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 border-bottom">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h1 class="h4 fw-bold mb-1">Verifikacija identiteta</h1>
                            <p class="small text-muted mb-0">Unesite jednokratni PIN dobijen putem SMS poruke.</p>
                        </div>
                        <span class="badge bg-primary-subtle text-primary fs-6">
                            <i class="bi bi-chat-dots"></i>
                        </span>
                    </div>
                </div>

                <div class="card-body p-4">
                    <div class="alert alert-primary bg-primary-subtle border-primary-subtle text-dark d-flex align-items-start gap-2 mb-4">
                        <i class="bi bi-phone-vibrate fs-5 text-primary"></i>
                        <div class="small">
                            Jednokratni 6-cifreni PIN kod je poslat na vaš registrovani broj telefona
                            @if (session('masked_phone'))
                                (<strong>{{ session('masked_phone') }}</strong>)
                            @endif
                            . Unesite kod ispod kako biste pristupili nalogu.
                        </div>
                    </div>

                    {{-- Alternativni tok A3: poruka o neispravnom PIN-u --}}
                    @if (session('otp_error'))
                        <div class="alert alert-danger d-flex align-items-center gap-2">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            <span>{{ session('otp_error') }}</span>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('otps.store') }}" novalidate>
                        @csrf

                        @if (session('otp_user_id') || old('user_id'))
                            <input type="hidden" name="user_id" value="{{ old('user_id', session('otp_user_id')) }}">
                        @endif

                        <div class="mb-4">
                            <label for="code" class="form-label fw-semibold">
                                Jednokratni SMS PIN <span class="text-danger">*</span>
                            </label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text"><i class="bi bi-key"></i></span>
                                <input
                                    type="text"
                                    class="form-control text-center fw-bold letter-spacing-2 @error('code') is-invalid @enderror"
                                    id="code"
                                    name="code"
                                    value="{{ old('code') }}"
                                    placeholder="______"
                                    maxlength="6"
                                    inputmode="numeric"
                                    pattern="[0-9]{6}"
                                    autocomplete="one-time-code"
                                    required
                                    autofocus
                                    style="letter-spacing: 0.45rem;"
                                >
                                @error('code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-text">
                                Ukoliko ste uneli pogrešan PIN, proverite poslednju SMS poruku i unesite kod ponovo.
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-mup btn-lg">
                                <i class="bi bi-shield-check me-2"></i>Potvrdi PIN i prijavi se
                            </button>
                            <a href="{{ route('logins.create') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i>Nazad na prijavu
                            </a>
                        </div>
                    </form>
                </div>

                <div class="card-footer bg-light py-3 text-center">
                    <small class="text-muted">
                        PIN kod važi ograničeno vreme. Ako niste dobili SMS, vratite se na prijavu i pokušajte ponovo.
                    </small>
                </div>
            </div>
        </div>
    </div>
@endsection
