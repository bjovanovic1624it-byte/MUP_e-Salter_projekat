@extends('layouts.app')

@section('title', 'Izmena policijske stanice — MUP eUprava')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h1 class="h4 fw-bold mb-0">Izmena: {{ $policeStation->name }}</h1>
                    <a href="{{ route('police-stations.index') }}" class="btn btn-sm btn-outline-secondary">{{ __('Nazad') }}</a>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('police-stations.update', $policeStation) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Naziv stanice <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $policeStation->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label fw-semibold">Adresa <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('address') is-invalid @enderror" id="address" name="address" value="{{ old('address', $policeStation->address) }}" required>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="city" class="form-label fw-semibold">Grad <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('city') is-invalid @enderror" id="city" name="city" value="{{ old('city', $policeStation->city) }}" required>
                            @error('city')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" {{ old('is_active', $policeStation->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="is_active">Stanica je aktivna</label>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('police-stations.index') }}" class="btn btn-outline-secondary">{{ __('Odustani') }}</a>
                            <button type="submit" class="btn btn-mup">{{ __('Sačuvaj') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
