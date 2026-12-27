@extends('layouts.app')

@section('title', __('Otpremljeni dokumenti') . ' — ' . __('MUP eUprava'))

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">{{ __('Otpremljeni dokumenti') }}</h1>
            <p class="text-muted mb-0">Pregled priložene prateće dokumentacije za zahteve (UC03: vozačka dozvola i ostali zahtevi).</p>
        </div>
        <a href="{{ route('uploaded-documents.create') }}" class="btn btn-mup">
            <i class="bi bi-cloud-upload me-1"></i>{{ __('Priloži prateću dokumentaciju') }}
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        @if ($uploadedDocuments->isNotEmpty())
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>{{ __('Broj zahteva') }}</th>
                            <th>Potreban dokument</th>
                            <th>Fajl</th>
                            <th>Tip</th>
                            <th>Status</th>
                            <th class="text-end">{{ __('Akcije') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($uploadedDocuments as $doc)
                            <tr>
                                <td class="font-monospace fw-semibold">
                                    @if ($doc->applicationRequest)
                                        <a href="{{ route('application-requests.show', $doc->applicationRequest) }}">
                                            {{ $doc->applicationRequest->request_number }}
                                        </a>
                                    @else
                                        #{{ $doc->application_request_id }}
                                    @endif
                                </td>
                                <td>{{ optional($doc->requiredDocument)->name ?? 'Prilog' }}</td>
                                <td>
                                    <i class="bi bi-file-earmark-text text-primary me-1"></i>
                                    {{ $doc->original_name }}
                                </td>
                                <td><code class="small">{{ $doc->mime_type }}</code></td>
                                <td>
                                    <span class="badge {{ $doc->status === 'verified' ? 'bg-success-subtle text-success' : 'bg-info-subtle text-info' }}">
                                        {{ ucfirst($doc->status) }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('uploaded-documents.show', $doc) }}" class="btn btn-outline-mup">{{ __('Detalji') }}</a>
                                        <a href="{{ route('uploaded-documents.edit', $doc) }}" class="btn btn-outline-secondary">{{ __('Izmeni') }}</a>
                                        <form method="POST" action="{{ route('uploaded-documents.destroy', $doc) }}" class="d-inline" onsubmit="return confirm('Ukloniti prilog?');">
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
            <div class="card-body text-center py-5">
                <i class="bi bi-cloud-arrow-up display-4 text-muted mb-3 d-block"></i>
                <h2 class="h5 fw-bold">Još uvek nema otpremljenih dokumenata</h2>
                <p class="text-muted mb-4">Izaberite zahtev i priložite traženu prateću dokumentaciju (PDF, JPG ili PNG).</p>
                <a href="{{ route('uploaded-documents.create') }}" class="btn btn-mup">
                    <i class="bi bi-cloud-upload me-1"></i>Priloži dokument
                </a>
            </div>
        @endif
    </div>
@endsection
