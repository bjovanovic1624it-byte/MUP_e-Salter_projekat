@extends('layouts.app')

@section('title', __('Priloži prateću dokumentaciju') . ' — ' . __('MUP eUprava'))

@section('content')
    @php
        $requests = $applicationRequests ?? collect();
        $selectedRequestId = old('application_request_id', request('application_request_id', optional($selectedRequest ?? null)->id));
    @endphp

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h4 fw-bold mb-0">{{ __('Priloži prateću dokumentaciju') }}</h1>
                        <p class="small text-muted mb-0">Podržani formati: PDF, JPG, PNG (maksimalno 5 MB po fajlu).</p>
                    </div>
                    <a href="{{ route('uploaded-documents.index') }}" class="btn btn-sm btn-outline-secondary">{{ __('Nazad') }}</a>
                </div>

                <div class="card-body p-4">
                    <form method="POST" action="{{ route('uploaded-documents.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="application_request_id" class="form-label fw-semibold">Zahtev <span class="text-danger">*</span></label>
                            @if ($requests->isNotEmpty())
                                <select class="form-select @error('application_request_id') is-invalid @enderror" id="application_request_id" name="application_request_id" required>
                                    <option value="">-- Izaberite zahtev --</option>
                                    @foreach ($requests as $req)
                                        <option value="{{ $req->id }}" {{ (string) $selectedRequestId === (string) $req->id ? 'selected' : '' }}>
                                            {{ $req->request_number }} — {{ optional($req->documentType)->name ?? 'Dokument' }}
                                        </option>
                                    @endforeach
                                </select>
                            @else
                                <input type="number" class="form-control @error('application_request_id') is-invalid @enderror" id="application_request_id" name="application_request_id" value="{{ $selectedRequestId }}" required>
                            @endif
                            @error('application_request_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="required_document_id" class="form-label fw-semibold">Vrsta priloga (obavezni dokument)</label>
                            <select class="form-select @error('required_document_id') is-invalid @enderror" id="required_document_id" name="required_document_id">
                                <option value="">-- Opšti prilog --</option>
                                @foreach ($requiredDocuments ?? collect() as $reqDoc)
                                    <option value="{{ $reqDoc->id }}" {{ (string) old('required_document_id') === (string) $reqDoc->id ? 'selected' : '' }}>
                                        {{ $reqDoc->name }} {{ $reqDoc->is_required ? '(Obavezno)' : '(Po potrebi)' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('required_document_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="document_file" class="form-label fw-semibold">Izaberite fajl sa računara <span class="text-danger">*</span></label>
                            <input
                                type="file"
                                class="form-control @error('document_file') is-invalid @enderror"
                                id="document_file"
                                name="document_file"
                                accept=".pdf,.jpg,.jpeg,.png"
                                required
                            >
                            @error('document_file')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                Za prvu vozačku dozvolu priložite: 1) Potvrdu o položenom vozačkom ispitu, 2) Potvrdu o položenoj prvoj pomoći, 3) Važeće lekarsko uverenje.
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('uploaded-documents.index') }}" class="btn btn-outline-secondary">{{ __('Odustani') }}</a>
                            <button type="submit" class="btn btn-mup btn-lg">
                                <i class="bi bi-cloud-upload me-2"></i>Otpremi dokument
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
