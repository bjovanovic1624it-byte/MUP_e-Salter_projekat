@extends('layouts.app')

@section('title', $documentType->localizedName() . ' — MUP eUprava')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">{{ $documentType->localizedName() }}</h1>
            <p class="text-muted small mb-0">Slug: <code>{{ $documentType->slug }}</code></p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('application-requests.create', ['document_type_id' => $documentType->id]) }}" class="btn btn-mup">
                <i class="bi bi-plus-circle me-1"></i>{{ __('Podnesi zahtev') }}
            </a>
            <a href="{{ route('document-types.edit', $documentType) }}" class="btn btn-outline-primary">
                <i class="bi bi-pencil me-1"></i>{{ __('Izmeni') }}
            </a>
            <a href="{{ route('document-types.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>{{ __('Nazad') }}
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h2 class="h5 fw-bold mb-0">Informacije o dokumentu</h2>
                </div>
                <div class="card-body">
                    <p class="mb-3">{{ $documentType->localizedDescription() ?: 'Nema dodatnog opisa.' }}</p>
                    <dl class="row mb-0">
                        <dt class="col-sm-4 text-muted">Status</dt>
                        <dd class="col-sm-8">
                            <span class="badge {{ $documentType->is_active ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                                {{ $documentType->is_active ? __('Dostupno online') : __('Trenutno nedostupno') }}
                            </span>
                        </dd>
                        <dt class="col-sm-4 text-muted">{{ __('Iznos takse') }}</dt>
                        <dd class="col-sm-8 fw-bold">{{ number_format((float) $documentType->fee, 2, ',', '.') }} RSD</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h5 fw-bold mb-0">{{ __('Potrebna dokumenta') }}</h2>
                    <a href="{{ route('required-documents.create') }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-plus-lg"></i>
                    </a>
                </div>
                <div class="card-body">
                    @if ($documentType->requiredDocuments->isNotEmpty())
                        <ul class="list-group list-group-flush">
                            @foreach ($documentType->requiredDocuments as $reqDoc)
                                <li class="list-group-item px-0 d-flex justify-content-between align-items-start gap-2">
                                    <div>
                                        <div class="fw-semibold">{{ $reqDoc->name }}</div>
                                        @if ($reqDoc->description)
                                            <div class="small text-muted">{{ $reqDoc->description }}</div>
                                        @endif
                                    </div>
                                    <span class="badge {{ $reqDoc->is_required ? 'bg-danger-subtle text-danger' : 'bg-secondary-subtle text-secondary' }}">
                                        {{ $reqDoc->is_required ? __('Obavezno') : __('Po potrebi') }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted small mb-0">Za ovu vrstu dokumenta nisu definisani dodatni prilozi.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
