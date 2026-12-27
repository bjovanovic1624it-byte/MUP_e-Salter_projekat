@extends('layouts.app')

@section('title', 'Evidencija SMS OTP koda — MUP eUprava')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h1 class="h4 fw-bold mb-0">Kreiraj SMS OTP zapis</h1>
                    <a href="{{ route('otps.create') }}" class="btn btn-sm btn-outline-primary">Provera PIN-a</a>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('login-otps.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="user_id" class="form-label fw-semibold">Korisnik <span class="text-danger">*</span></label>
                            <select class="form-select @error('user_id') is-invalid @enderror" id="user_id" name="user_id" required>
                                <option value="">-- Izaberite korisnika --</option>
                                @foreach ($users ?? collect() as $u)
                                    <option value="{{ $u->id }}" {{ (string) old('user_id') === (string) $u->id ? 'selected' : '' }}>
                                        {{ $u->name }} ({{ $u->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="code_hash" class="form-label fw-semibold">Hash OTP koda <span class="text-danger">*</span></label>
                            <input type="text" class="form-control font-monospace @error('code_hash') is-invalid @enderror" id="code_hash" name="code_hash" value="{{ old('code_hash') }}" required>
                            @error('code_hash')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="expires_at" class="form-label fw-semibold">Važi do (dd/mm/yyyy HH:mm) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control font-monospace datetime-picker-dmy @error('expires_at') is-invalid @enderror" id="expires_at" name="expires_at" value="{{ old('expires_at', now()->addMinutes(10)->format('d/m/Y H:i')) }}" placeholder="dd/mm/yyyy HH:mm" required>
                            @error('expires_at')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-mup w-100">{{ __('Sačuvaj') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
