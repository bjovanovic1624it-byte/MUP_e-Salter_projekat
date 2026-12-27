@extends('layouts.app')

@section('title', $policeStation->name . ' — MUP eUprava')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h1 class="h4 fw-bold mb-0">{{ $policeStation->name }}</h1>
                    <div class="d-flex gap-2">
                        <a href="{{ route('police-stations.edit', $policeStation) }}" class="btn btn-sm btn-outline-primary">{{ __('Izmeni') }}</a>
                        <a href="{{ route('police-stations.index') }}" class="btn btn-sm btn-outline-secondary">{{ __('Nazad') }}</a>
                    </div>
                </div>
                <div class="card-body p-4">
                    <dl class="row mb-0">
                        <dt class="col-sm-4 text-muted">Adresa</dt>
                        <dd class="col-sm-8 fw-semibold">{{ $policeStation->address }}</dd>
                        <dt class="col-sm-4 text-muted">Grad</dt>
                        <dd class="col-sm-8 fw-semibold">{{ $policeStation->city }}</dd>
                        <dt class="col-sm-4 text-muted">Status</dt>
                        <dd class="col-sm-8">
                            <span class="badge {{ $policeStation->is_active ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                                {{ $policeStation->is_active ? 'Aktivna' : 'Neaktivna' }}
                            </span>
                        </dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
@endsection
