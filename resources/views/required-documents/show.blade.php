@extends('layouts.app')

@section('title', $requiredDocument->name . ' — MUP eUprava')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h1 class="h4 fw-bold mb-0">{{ $requiredDocument->name }}</h1>
                    <a href="{{ route('required-documents.index') }}" class="btn btn-sm btn-outline-secondary">{{ __('Nazad') }}</a>
                </div>
                <div class="card-body p-4">
                    <dl class="row mb-4">
                        <dt class="col-sm-4 text-muted">Vrsta zahteva</dt>
                        <dd class="col-sm-8 fw-semibold">{{ optional($requiredDocument->documentType)->name ?? '-' }}</dd>
                        <dt class="col-sm-4 text-muted">Obaveznost</dt>
                        <dd class="col-sm-8">
                            <span class="badge {{ $requiredDocument->is_required ? 'bg-danger-subtle text-danger' : 'bg-secondary-subtle text-secondary' }}">
                                {{ $requiredDocument->is_required ? __('Obavezno') : __('Po potrebi') }}
                            </span>
                        </dd>
                        <dt class="col-sm-4 text-muted">Opis</dt>
                        <dd class="col-sm-8">{{ $requiredDocument->description ?: '-' }}</dd>
                    </dl>
                    <a href="{{ route('required-documents.edit', $requiredDocument) }}" class="btn btn-outline-primary">{{ __('Izmeni') }}</a>
                </div>
            </div>
        </div>
    </div>
@endsection
