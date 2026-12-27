@extends('layouts.app')

@section('title', 'Detalji SMS OTP zapisa — MUP eUprava')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h1 class="h4 fw-bold mb-0">SMS OTP zapis #{{ $loginOtp->id }}</h1>
                    <a href="{{ route('otps.create') }}" class="btn btn-sm btn-outline-primary">Unos PIN-a</a>
                </div>
                <div class="card-body p-4">
                    <dl class="row mb-0">
                        <dt class="col-sm-5 text-muted">Korisnik</dt>
                        <dd class="col-sm-7 fw-semibold">{{ optional($loginOtp->user)->name ?? ('#' . $loginOtp->user_id) }}</dd>
                        <dt class="col-sm-5 text-muted">Važi do</dt>
                        <dd class="col-sm-7">{{ $loginOtp->expires_at?->format('d.m.Y. H:i') ?? '-' }}</dd>
                        <dt class="col-sm-5 text-muted">Iskorišćen</dt>
                        <dd class="col-sm-7">{{ $loginOtp->consumed_at ? 'Da' : 'Ne' }}</dd>
                        <dt class="col-sm-5 text-muted">Pokušaji</dt>
                        <dd class="col-sm-7">{{ $loginOtp->attempts }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
@endsection
