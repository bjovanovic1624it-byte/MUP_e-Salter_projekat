@extends('layouts.app')

@section('title', 'Izmena uplate — MUP eUprava')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h1 class="h4 fw-bold mb-0">Izmena uplate #{{ $payment->id }}</h1>
                    <a href="{{ route('payments.show', $payment) }}" class="btn btn-sm btn-outline-secondary">{{ __('Nazad') }}</a>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('payments.update', $payment) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="method" class="form-label fw-semibold">Metod plaćanja</label>
                            <select class="form-select" id="method" name="method">
                                <option value="card" {{ old('method', $payment->method) === 'card' ? 'selected' : '' }}>Online kartica</option>
                                <option value="slip" {{ old('method', $payment->method) === 'slip' ? 'selected' : '' }}>Uplatnica</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label fw-semibold">Status uplate</label>
                            <select class="form-select" id="status" name="status">
                                <option value="pending" {{ old('status', $payment->status) === 'pending' ? 'selected' : '' }}>Na čekanju</option>
                                <option value="paid" {{ old('status', $payment->status) === 'paid' ? 'selected' : '' }}>Plaćena</option>
                                <option value="failed" {{ old('status', $payment->status) === 'failed' ? 'selected' : '' }}>Neuspešna</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="provider_reference" class="form-label fw-semibold">Referenca procesora</label>
                            <input type="text" class="form-control font-monospace" id="provider_reference" name="provider_reference" value="{{ old('provider_reference', $payment->provider_reference) }}">
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('payments.show', $payment) }}" class="btn btn-outline-secondary">{{ __('Odustani') }}</a>
                            <button type="submit" class="btn btn-mup">{{ __('Sačuvaj') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
