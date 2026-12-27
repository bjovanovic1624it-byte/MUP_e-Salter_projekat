@extends('layouts.app')

@section('title', 'Izmena statusa dokumenta — MUP eUprava')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h1 class="h4 fw-bold mb-0">Izmena: {{ $uploadedDocument->original_name }}</h1>
                    <a href="{{ route('uploaded-documents.index') }}" class="btn btn-sm btn-outline-secondary">{{ __('Nazad') }}</a>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('uploaded-documents.update', $uploadedDocument) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="status" class="form-label fw-semibold">Status dokumenta</label>
                            <select class="form-select" id="status" name="status">
                                <option value="uploaded" {{ old('status', $uploadedDocument->status) === 'uploaded' ? 'selected' : '' }}>Otpremljen (uploaded)</option>
                                <option value="verified" {{ old('status', $uploadedDocument->status) === 'verified' ? 'selected' : '' }}>Verifikovan (verified)</option>
                                <option value="rejected" {{ old('status', $uploadedDocument->status) === 'rejected' ? 'selected' : '' }}>Odbijen (rejected)</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('uploaded-documents.index') }}" class="btn btn-outline-secondary">{{ __('Odustani') }}</a>
                            <button type="submit" class="btn btn-mup">{{ __('Sačuvaj') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
