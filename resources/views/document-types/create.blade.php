@extends('layouts.app')

@section('title', 'Nova vrsta dokumenta — MUP eUprava')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h1 class="h4 fw-bold mb-0">Dodaj vrstu dokumenta</h1>
                    <a href="{{ route('document-types.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>{{ __('Nazad') }}
                    </a>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('document-types.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Naziv dokumenta <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="slug" class="form-label fw-semibold">Slug (jedinstveni kod)</label>
                                <input type="text" class="form-control @error('slug') is-invalid @enderror" id="slug" name="slug" value="{{ old('slug') }}" placeholder="npr. drzavljanstvo-republike-srbije">
                                @error('slug')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="fee" class="form-label fw-semibold">Iznos takse (RSD) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control @error('fee') is-invalid @enderror" id="fee" name="fee" value="{{ old('fee', '0.00') }}" required>
                                @error('fee')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-semibold">Opis</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="translations" class="form-label fw-semibold">Prevodi (JSON, opciono)</label>
                            <textarea class="form-control font-monospace small @error('translations') is-invalid @enderror" id="translations" name="translations" rows="3" placeholder='{"hu":{"name":"...","description":"..."}}'>{{ old('translations') }}</textarea>
                            @error('translations')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="is_active">Aktivno za online podnošenje zahteva</label>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('document-types.index') }}" class="btn btn-outline-secondary">{{ __('Odustani') }}</a>
                            <button type="submit" class="btn btn-mup">
                                <i class="bi bi-check2-circle me-1"></i>{{ __('Sačuvaj') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
