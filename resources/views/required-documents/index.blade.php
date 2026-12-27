@extends('layouts.app')

@section('title', __('Potrebna dokumenta') . ' — ' . __('MUP eUprava'))

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">{{ __('Potrebna dokumenta') }}</h1>
            <p class="text-muted mb-0">Pregled prateće dokumentacije po vrstama zahteva.</p>
        </div>
        <a href="{{ route('required-documents.create') }}" class="btn btn-mup">
            <i class="bi bi-plus-circle me-1"></i>Dodaj potreban dokument
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        @if ($requiredDocuments->isNotEmpty())
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Vrsta dokumenta</th>
                            <th>Naziv priloga</th>
                            <th>Status</th>
                            <th class="text-end">{{ __('Akcije') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($requiredDocuments as $reqDoc)
                            <tr>
                                <td class="fw-semibold">{{ optional($reqDoc->documentType)->name ?? '-' }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $reqDoc->name }}</div>
                                    @if ($reqDoc->description)
                                        <div class="small text-muted">{{ $reqDoc->description }}</div>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $reqDoc->is_required ? 'bg-danger-subtle text-danger' : 'bg-secondary-subtle text-secondary' }}">
                                        {{ $reqDoc->is_required ? __('Obavezno') : __('Po potrebi') }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('required-documents.show', $reqDoc) }}" class="btn btn-outline-mup">{{ __('Detalji') }}</a>
                                        <a href="{{ route('required-documents.edit', $reqDoc) }}" class="btn btn-outline-secondary">{{ __('Izmeni') }}</a>
                                        <form method="POST" action="{{ route('required-documents.destroy', $reqDoc) }}" class="d-inline" onsubmit="return confirm('Obrisati stavku?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger">{{ __('Obriši') }}</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="card-body text-center py-5 text-muted">
                Nema definisanih potrebnih dokumenata.
            </div>
        @endif
    </div>
@endsection
