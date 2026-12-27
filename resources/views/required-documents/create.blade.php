@extends('layouts.app')

@section('title', 'Novi potreban dokument — MUP eUprava')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h1 class="h4 fw-bold mb-0">Dodaj potreban dokument</h1>
                    <a href="{{ route('required-documents.index') }}" class="btn btn-sm btn-outline-secondary">{{ __('Nazad') }}</a>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('required-documents.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="document_type_id" class="form-label fw-semibold">Vrsta dokumenta <span class="text-danger">*</span></label>
                            <select class="form-select @error('document_type_id') is-invalid @enderror" id="document_type_id" name="document_type_id" required>
                                <option value="">-- Izaberite --</option>
                                @foreach ($documentTypes as $docType)
                                    <option value="{{ $docType->id }}" {{ (string) old('document_type_id') === (string) $docType->id ? 'selected' : '' }}>
                                        {{ $docType->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('document_type_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Naziv dokumenta <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-semibold">Opis / napomena</label>
                            <textarea class="form-control" id="description" name="description" rows="3">{{ old('description') }}</textarea>
                        </div>

                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" role="switch" id="is_required" name="is_required" value="1" {{ old('is_required', true) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="is_required">Obavezan dokument</label>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('required-documents.index') }}" class="btn btn-outline-secondary">{{ __('Odustani') }}</a>
                            <button type="submit" class="btn btn-mup">{{ __('Sačuvaj') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
