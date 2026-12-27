@extends('layouts.app')

@section('title', 'Izmena potrebnog dokumenta — MUP eUprava')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h1 class="h4 fw-bold mb-0">Izmena: {{ $requiredDocument->name }}</h1>
                    <a href="{{ route('required-documents.index') }}" class="btn btn-sm btn-outline-secondary">{{ __('Nazad') }}</a>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('required-documents.update', $requiredDocument) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="document_type_id" class="form-label fw-semibold">Vrsta dokumenta <span class="text-danger">*</span></label>
                            <select class="form-select" id="document_type_id" name="document_type_id" required>
                                @foreach ($documentTypes as $docType)
                                    <option value="{{ $docType->id }}" {{ (string) old('document_type_id', $requiredDocument->document_type_id) === (string) $docType->id ? 'selected' : '' }}>
                                        {{ $docType->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Naziv dokumenta <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $requiredDocument->name) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-semibold">Opis / napomena</label>
                            <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $requiredDocument->description) }}</textarea>
                        </div>

                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" role="switch" id="is_required" name="is_required" value="1" {{ old('is_required', $requiredDocument->is_required) ? 'checked' : '' }}>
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
