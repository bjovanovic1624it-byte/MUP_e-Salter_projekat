@extends('layouts.app')

@section('title', __('Uplate') . ' — ' . __('MUP eUprava'))

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">{{ __('Uplate') }}</h1>
            <p class="text-muted mb-0">Pregled evidentiranih uplata administrativnih taksi.</p>
        </div>
        <a href="{{ route('payments.create') }}" class="btn btn-mup">
            <i class="bi bi-credit-card me-1"></i>Nova uplata
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        @if ($payments->isNotEmpty())
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>{{ __('Broj zahteva') }}</th>
                            <th>Poziv na broj</th>
                            <th>Iznos</th>
                            <th>Metod</th>
                            <th>Status</th>
                            <th class="text-end">{{ __('Akcije') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($payments as $payment)
                            <tr>
                                <td class="font-monospace fw-semibold">
                                    {{ optional($payment->applicationRequest)->request_number ?? ('#' . $payment->application_request_id) }}
                                </td>
                                <td class="font-monospace">{{ $payment->reference_number ?? '-' }}</td>
                                <td class="fw-bold">{{ number_format((float) $payment->amount, 2, ',', '.') }} RSD</td>
                                <td>{{ $payment->method === 'card' ? 'Online karticom' : 'Uplatnica' }}</td>
                                <td>
                                    <span class="badge {{ $payment->status === 'paid' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning-emphasis' }}">
                                        {{ $payment->status === 'paid' ? __('Plaćena') : ucfirst($payment->status) }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('payments.show', $payment) }}" class="btn btn-outline-mup">{{ __('Detalji') }}</a>
                                        <a href="{{ route('payments.edit', $payment) }}" class="btn btn-outline-secondary">{{ __('Izmeni') }}</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="card-body text-center py-5 text-muted">
                Nema evidentiranih uplata.
            </div>
        @endif
    </div>
@endsection
