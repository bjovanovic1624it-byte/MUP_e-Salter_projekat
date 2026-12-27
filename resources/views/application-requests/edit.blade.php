@extends('layouts.app')

@section('title', 'Izmena zahteva ' . $applicationRequest->request_number . ' — MUP eUprava')

@section('content')
    @php
        $isCancelIntent = request('action') === 'cancel';
        $data = is_array($applicationRequest->applicant_data)
            ? $applicationRequest->applicant_data
            : (json_decode((string) $applicationRequest->applicant_data, true) ?: []);
        $selectedStatus = old('status', $isCancelIntent ? 'cancelled' : $applicationRequest->status);
    @endphp

    <div class="row justify-content-center">
        <div class="col-lg-8">
            @if ($isCancelIntent)
                <div class="alert alert-warning border-0 shadow-sm mb-4">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Otkazivanje zahteva:</strong> Možete promeniti status zahteva na <strong>Otkazan</strong> ili trajno obrisati zahtev ispod.
                </div>
            @endif

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h4 fw-bold mb-0">Izmena zahteva {{ $applicationRequest->request_number }}</h1>
                        <p class="small text-muted mb-0">Izmena podataka u zahtevu ne menja zvaničnu MUP evidenciju (UC02).</p>
                    </div>
                    <a href="{{ route('application-requests.show', $applicationRequest) }}" class="btn btn-sm btn-outline-secondary">{{ __('Nazad') }}</a>
                </div>

                <div class="card-body p-4">
                    <form id="editRequestForm" method="POST" action="{{ route('application-requests.update', $applicationRequest) }}">
                        @csrf
                        @method('PUT')

                        <input type="hidden" name="applicant_data" id="edit_applicant_data_json" value="{{ old('applicant_data', json_encode($data)) }}">

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="edit_first_name" class="form-label fw-semibold">{{ __('Ime') }}</label>
                                <input type="text" class="form-control edit-applicant-field" id="edit_first_name" data-key="first_name" value="{{ $data['first_name'] ?? '' }}">
                            </div>
                            <div class="col-md-6">
                                <label for="edit_last_name" class="form-label fw-semibold">{{ __('Prezime') }}</label>
                                <input type="text" class="form-control edit-applicant-field" id="edit_last_name" data-key="last_name" value="{{ $data['last_name'] ?? '' }}">
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="edit_full_name" class="form-label fw-semibold">{{ __('Ime i prezime') }}</label>
                                <input type="text" class="form-control edit-applicant-field" id="edit_full_name" data-key="full_name" value="{{ $data['full_name'] ?? '' }}">
                            </div>
                            <div class="col-md-6">
                                <label for="edit_jmbg" class="form-label fw-semibold">{{ __('JMBG') }}</label>
                                <input type="text" class="form-control edit-applicant-field" id="edit_jmbg" data-key="jmbg" value="{{ $data['jmbg'] ?? '' }}" maxlength="13">
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-8">
                                <label for="edit_address" class="form-label fw-semibold">{{ __('Adresa prebivališta') }}</label>
                                <input type="text" class="form-control edit-applicant-field" id="edit_address" data-key="address" value="{{ $data['address'] ?? '' }}">
                            </div>
                            <div class="col-md-4">
                                <label for="edit_municipality" class="form-label fw-semibold">{{ __('Opština / Grad') }}</label>
                                <input type="text" class="form-control edit-applicant-field" id="edit_municipality" data-key="municipality" value="{{ $data['municipality'] ?? '' }}">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="status" class="form-label fw-semibold">Status zahteva</label>
                            <select class="form-select" id="status" name="status">
                                @foreach (['draft' => 'Nacrt (Draft)', 'submitted' => 'Podnet', 'scheduled' => 'Zakazan termin', 'paid' => 'Plaćena taksa', 'completed' => 'Završen', 'cancelled' => 'Otkazan'] as $val => $lbl)
                                    <option value="{{ $val }}" {{ $selectedStatus === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('application-requests.index') }}" class="btn btn-outline-secondary">{{ __('Odustani') }}</a>
                            <button type="submit" class="btn btn-mup">
                                <i class="bi bi-check2-circle me-1"></i>{{ __('Sačuvaj') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card border-danger-subtle shadow-sm">
                <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <div>
                        <h2 class="h6 fw-bold text-danger mb-1">Trajno brisanje zahteva</h2>
                        <p class="small text-muted mb-0">Briše zahtev iz liste vaših podnetih zahteva.</p>
                    </div>
                    <form method="POST" action="{{ route('application-requests.destroy', $applicationRequest) }}" onsubmit="return confirm('Da li ste sigurni da želite da obrišete ovaj zahtev?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">
                            <i class="bi bi-trash me-1"></i>{{ __('Obriši') }} zahtev
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const form = document.getElementById('editRequestForm');
        const hidden = document.getElementById('edit_applicant_data_json');
        const first = document.getElementById('edit_first_name');
        const last = document.getElementById('edit_last_name');
        const full = document.getElementById('edit_full_name');
        if (!form || !hidden) return;

        let baseData = {};
        try {
            baseData = JSON.parse(hidden.value || '{}') || {};
        } catch (e) {}

        function sync() {
            if (first && last && full) {
                const combined = (first.value.trim() + ' ' + last.value.trim()).trim();
                if (combined) full.value = combined;
            }
            form.querySelectorAll('.edit-applicant-field').forEach(function (el) {
                const key = el.getAttribute('data-key');
                if (key) baseData[key] = el.value.trim();
            });
            hidden.value = JSON.stringify(baseData);
        }

        form.querySelectorAll('.edit-applicant-field').forEach(function (el) {
            el.addEventListener('input', sync);
        });
        form.addEventListener('submit', sync);
    })();
</script>
@endpush
