@extends('layouts.app')

@section('title', $uploadedDocument->original_name . ' — MUP eUprava')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h1 class="h4 fw-bold mb-0">Detalji priloženog dokumenta</h1>
                    <a href="{{ route('uploaded-documents.index') }}" class="btn btn-sm btn-outline-secondary">{{ __('Nazad') }}</a>
                </div>
                <div class="card-body p-4">
                    <dl class="row mb-4">
                        <dt class="col-sm-4 text-muted">{{ __('Broj zahteva') }}</dt>
                        <dd class="col-sm-8 font-monospace fw-semibold">
                            @if ($uploadedDocument->applicationRequest)
                                <a href="{{ route('application-requests.show', $uploadedDocument->applicationRequest) }}">
                                    {{ $uploadedDocument->applicationRequest->request_number }}
                                </a>
                            @else
                                #{{ $uploadedDocument->application_request_id }}
                            @endif
                        </dd>
                        <dt class="col-sm-4 text-muted">Vrsta priloga</dt>
                        <dd class="col-sm-8">{{ optional($uploadedDocument->requiredDocument)->name ?? 'Opšti prilog' }}</dd>
                        <dt class="col-sm-4 text-muted">Naziv fajla</dt>
                        <dd class="col-sm-8 fw-semibold">{{ $uploadedDocument->original_name }}</dd>
                        <dt class="col-sm-4 text-muted">MIME tip</dt>
                        <dd class="col-sm-8"><code>{{ $uploadedDocument->mime_type }}</code></dd>
                        <dt class="col-sm-4 text-muted">Putanja</dt>
                        <dd class="col-sm-8"><code>{{ $uploadedDocument->file_path }}</code></dd>
                        <dt class="col-sm-4 text-muted">Status</dt>
                        <dd class="col-sm-8"><span class="badge bg-info-subtle text-info">{{ ucfirst($uploadedDocument->status) }}</span></dd>
                    </dl>
                    <a href="{{ route('uploaded-documents.edit', $uploadedDocument) }}" class="btn btn-outline-primary">{{ __('Izmeni') }}</a>
                </div>
            </div>
        </div>
    </div>
@endsection
