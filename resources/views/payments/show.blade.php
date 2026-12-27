@extends('layouts.app')

@section('title', 'Potvrda o uplati — MUP eUprava')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h1 class="h4 fw-bold mb-0">Potvrda o uplati takse</h1>
                    <a href="{{ route('payments.index') }}" class="btn btn-sm btn-outline-secondary">{{ __('Nazad') }}</a>
                </div>
                <div class="card-body p-4">
                    <dl class="row mb-4">
                        <dt class="col-sm-4 text-muted">{{ __('Broj zahteva') }}</dt>
                        <dd class="col-sm-8 font-monospace fw-semibold">
                            @if ($payment->applicationRequest)
                                <a href="{{ route('application-requests.show', $payment->applicationRequest) }}">
                                    {{ $payment->applicationRequest->request_number }}
                                </a>
                            @else
                                #{{ $payment->application_request_id }}
                            @endif
                        </dd>
                        <dt class="col-sm-4 text-muted">Poziv na broj</dt>
                        <dd class="col-sm-8 font-monospace">{{ $payment->reference_number ?? '-' }}</dd>
                        <dt class="col-sm-4 text-muted">Iznos</dt>
                        <dd class="col-sm-8 fw-bold">{{ number_format((float) $payment->amount, 2, ',', '.') }} RSD</dd>
                        <dt class="col-sm-4 text-muted">Metod</dt>
                        <dd class="col-sm-8">{{ $payment->method === 'card' ? 'Online karticom' : 'Uplatnica' }}</dd>
                        <dt class="col-sm-4 text-muted">Status</dt>
                        <dd class="col-sm-8">
                            <span class="badge {{ $payment->status === 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ $payment->status === 'paid' ? __('Plaćena') : ucfirst($payment->status) }}
                            </span>
                        </dd>
                        <dt class="col-sm-4 text-muted">Referenca procesora</dt>
                        <dd class="col-sm-8 font-monospace">{{ $payment->provider_reference ?? '-' }}</dd>
                    </dl>

                    @if ($payment->applicationRequest)
                        <a href="{{ route('application-requests.show', $payment->applicationRequest) }}" class="btn btn-mup">
                            <i class="bi bi-eye me-1"></i>Povratak na zahtev
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
