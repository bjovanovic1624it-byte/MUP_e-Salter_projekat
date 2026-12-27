@extends('layouts.app')

@section('title', __('Policijske stanice') . ' — ' . __('MUP eUprava'))

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">{{ __('Policijske stanice') }}</h1>
            <p class="text-muted mb-0">Spisak policijskih stanica i uprava dostupnih za zakazivanje termina.</p>
        </div>
        <a href="{{ route('police-stations.create') }}" class="btn btn-mup">
            <i class="bi bi-plus-circle me-1"></i>Dodaj policijsku stanicu
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        @if ($policeStations->isNotEmpty())
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Naziv stanice</th>
                            <th>Adresa</th>
                            <th>Grad</th>
                            <th>Status</th>
                            <th class="text-end">{{ __('Akcije') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($policeStations as $station)
                            <tr>
                                <td class="fw-semibold">{{ $station->name }}</td>
                                <td>{{ $station->address }}</td>
                                <td>{{ $station->city }}</td>
                                <td>
                                    <span class="badge {{ $station->is_active ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                                        {{ $station->is_active ? 'Aktivna' : 'Neaktivna' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('police-stations.show', $station) }}" class="btn btn-outline-mup">{{ __('Detalji') }}</a>
                                        <a href="{{ route('police-stations.edit', $station) }}" class="btn btn-outline-secondary">{{ __('Izmeni') }}</a>
                                        <form method="POST" action="{{ route('police-stations.destroy', $station) }}" class="d-inline" onsubmit="return confirm('Obrisati policijsku stanicu?');">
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
                Nema unetih policijskih stanica.
            </div>
        @endif
    </div>
@endsection
