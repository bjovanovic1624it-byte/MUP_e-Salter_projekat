@extends('layouts.app')

@section('title', 'Moji zahtevi — MUP eUprava')

@section('content')
    @php
        $requests = $applicationRequests ?? collect();
        $totalCount = $requests->count();
        $scheduledCount = $requests->filter(fn ($r) => $r->appointment !== null)->count();
        $paidCount = $requests->filter(fn ($r) => optional($r->payment)->status === 'paid')->count();
    @endphp

    {{-- Zaglavlje korisničkog naloga (UC01 koraci 19-20, 42-44) --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <span class="badge bg-success-subtle text-success border border-success-subtle mb-2">
                    <i class="bi bi-person-check me-1"></i>Korisnički nalog
                </span>
                <h1 class="h3 fw-bold mb-1">
                    @auth
                        Dobrodošli, {{ auth()->user()->name }}
                    @else
                        Moji zahtevi za izdavanje dokumenata
                    @endauth
                </h1>
                <p class="text-muted mb-0">
                    Pregledajte podnete zahteve, zakazane termine u policijskim stanicama i statuse uplata taksi.
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('document-types.index') }}" class="btn btn-mup btn-lg">
                    <i class="bi bi-plus-circle me-2"></i>+ Novi zahtev
                </a>
                <a href="{{ route('appointments.index') }}" class="btn btn-outline-mup btn-lg">
                    <i class="bi bi-calendar-check me-2"></i>Termini
                </a>
            </div>
        </div>
    </div>

    {{-- Brza statistika --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-primary-subtle text-primary p-3">
                        <i class="bi bi-file-earmark-text fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Ukupno zahteva</div>
                        <div class="h4 fw-bold mb-0">{{ $totalCount }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-info-subtle text-info p-3">
                        <i class="bi bi-calendar2-check fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Zakazani termini</div>
                        <div class="h4 fw-bold mb-0">{{ $scheduledCount }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-success-subtle text-success p-3">
                        <i class="bi bi-credit-card-2-front fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Plaćene takse</div>
                        <div class="h4 fw-bold mb-0">{{ $paidCount }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Sekcija: Moji zahtevi --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h2 class="h5 fw-bold mb-0">
                <i class="bi bi-folder2-open text-primary me-2"></i>Moji zahtevi
            </h2>
            <a href="{{ route('document-types.index') }}" class="btn btn-sm btn-outline-mup">
                <i class="bi bi-plus-lg me-1"></i>Novi zahtev
            </a>
        </div>

        @if ($requests->isNotEmpty())
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Broj zahteva</th>
                            <th>Dokument</th>
                            <th>Status zahteva</th>
                            <th>Zakazani termin</th>
                            <th>Taksa i status</th>
                            <th class="text-end">Akcije</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($requests as $applicationRequest)
                            @php
                                $statusMap = [
                                    'draft' => ['label' => 'Nacrt', 'class' => 'bg-secondary-subtle text-secondary'],
                                    'submitted' => ['label' => 'Podnet', 'class' => 'bg-primary-subtle text-primary'],
                                    'scheduled' => ['label' => 'Zakazan termin', 'class' => 'bg-info-subtle text-info'],
                                    'paid' => ['label' => 'Plaćena taksa', 'class' => 'bg-success-subtle text-success'],
                                    'completed' => ['label' => 'Završen', 'class' => 'bg-success text-white'],
                                    'rejected' => ['label' => 'Odbijen', 'class' => 'bg-danger-subtle text-danger'],
                                ];
                                $st = $statusMap[$applicationRequest->status] ?? ['label' => ucfirst($applicationRequest->status), 'class' => 'bg-light text-dark'];
                                $paymentStatus = optional($applicationRequest->payment)->status;
                            @endphp
                            <tr>
                                <td>
                                    <span class="fw-semibold font-monospace">{{ $applicationRequest->request_number }}</span>
                                    @if ($applicationRequest->submitted_at)
                                        <div class="small text-muted">
                                            {{ \Illuminate\Support\Carbon::parse($applicationRequest->submitted_at)->format('d.m.Y. H:i') }}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <span class="fw-semibold">{{ optional($applicationRequest->documentType)->name ?? 'Lični dokument' }}</span>
                                </td>
                                <td>
                                    <span class="badge {{ $st['class'] }}">{{ $st['label'] }}</span>
                                </td>
                                <td>
                                    @if ($applicationRequest->appointment)
                                        <div class="small fw-semibold">
                                            {{ optional($applicationRequest->appointment->policeStation)->name ?? 'Policijska stanica' }}
                                        </div>
                                        <div class="small text-muted">
                                            <i class="bi bi-clock me-1"></i>{{ $applicationRequest->appointment->appointment_at?->format('d.m.Y. u H:i') }}
                                        </div>
                                    @else
                                        <a href="{{ route('appointments.create', ['application_request_id' => $applicationRequest->id]) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-calendar-plus me-1"></i>Zakaži termin
                                        </a>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ number_format((float) $applicationRequest->fee_amount, 2, ',', '.') }} RSD</div>
                                    @if ($paymentStatus === 'paid')
                                        <span class="badge bg-success-subtle text-success">Plaćena</span>
                                    @elseif ($paymentStatus === 'pending')
                                        <span class="badge bg-warning-subtle text-warning-emphasis">Na čekanju</span>
                                    @elseif ($paymentStatus === 'failed')
                                        <span class="badge bg-danger-subtle text-danger">Neuspešna</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">Neplaćena</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('application-requests.show', $applicationRequest) }}" class="btn btn-outline-mup">
                                            <i class="bi bi-eye me-1"></i>Detalji
                                        </a>
                                        @if ($paymentStatus !== 'paid')
                                            <a href="{{ route('payments.create', ['application_request_id' => $applicationRequest->id]) }}" class="btn btn-success">
                                                <i class="bi bi-credit-card me-1"></i>Plati
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="card-body text-center py-5">
                <i class="bi bi-inbox display-4 text-muted mb-3 d-block"></i>
                <h3 class="h5 fw-bold">Još uvek nemate podnetih zahteva</h3>
                <p class="text-muted mb-4">
                    Kliknite na dugme ispod da izaberete vrstu dokumenta (npr. Pasoš) i započnete podnošenje zahteva.
                </p>
                <a href="{{ route('document-types.index') }}" class="btn btn-mup btn-lg">
                    <i class="bi bi-plus-circle me-2"></i>+ Novi zahtev
                </a>
            </div>
        @endif
    </div>
@endsection
