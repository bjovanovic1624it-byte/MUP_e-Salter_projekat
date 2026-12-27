@extends('layouts.app')

@section('title', __('Zakazivanje termina u policijskoj stanici') . ' — ' . __('MUP eUprava'))

@section('content')
    @include('partials.stepper', ['step' => 3])

    @php
        $stations = $policeStations ?? collect();
        $requests = $applicationRequests ?? collect();
        $selectedRequestId = old('application_request_id', request('application_request_id'));
        $selectedStationId = old('police_station_id', optional($stations->first())->id);
        $defaultDateDmy = old('appointment_date', now()->addDays(2)->format('d/m/Y'));
        $minDateDmy = now()->format('d/m/Y');
    @endphp

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">{{ __('Zakazivanje termina u policijskoj stanici') }}</h1>
            <p class="text-muted mb-0">
                Izaberite najbližu policijsku stanicu i odgovarajući slobodan termin (uključujući jutarnje termine). Ako nema slobodnih termina, izaberite drugu policijsku stanicu.
            </p>
        </div>
        <a href="{{ route('appointments.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-calendar-check me-1"></i>{{ __('Zakazani termini') }}
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 border-bottom">
                    <h2 class="h5 fw-bold mb-0">
                        <i class="bi bi-building text-primary me-2"></i>Izbor policijske stanice i termina
                    </h2>
                </div>

                <div class="card-body p-4">
                    <form id="appointmentForm" method="POST" action="{{ route('appointments.store') }}" novalidate>
                        @csrf

                        <div class="mb-4">
                            <label for="application_request_id" class="form-label fw-semibold">
                                Zahtev za dokument <span class="text-danger">*</span>
                            </label>
                            @if ($requests->isNotEmpty())
                                <select
                                    class="form-select @error('application_request_id') is-invalid @enderror"
                                    id="application_request_id"
                                    name="application_request_id"
                                    required
                                >
                                    <option value="">-- Izaberite zahtev --</option>
                                    @foreach ($requests as $req)
                                        <option value="{{ $req->id }}" {{ (string) $selectedRequestId === (string) $req->id ? 'selected' : '' }}>
                                            {{ $req->request_number }} — {{ optional($req->documentType)->name ?? 'Dokument' }}
                                        </option>
                                    @endforeach
                                </select>
                            @else
                                <input
                                    type="number"
                                    class="form-control @error('application_request_id') is-invalid @enderror"
                                    id="application_request_id"
                                    name="application_request_id"
                                    value="{{ $selectedRequestId }}"
                                    placeholder="ID zahteva (npr. 1)"
                                    min="1"
                                    required
                                >
                            @endif
                            @error('application_request_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="police_station_id" class="form-label fw-semibold">
                                {{ __('Policijska stanica') }} <span class="text-danger">*</span>
                            </label>
                            @if ($stations->isNotEmpty())
                                <select
                                    class="form-select @error('police_station_id') is-invalid @enderror"
                                    id="police_station_id"
                                    name="police_station_id"
                                    required
                                >
                                    <option value="">-- Izaberite policijsku stanicu --</option>
                                    @foreach ($stations as $station)
                                        <option
                                            value="{{ $station->id }}"
                                            data-name="{{ $station->name }}"
                                            data-address="{{ $station->address }}"
                                            data-city="{{ $station->city }}"
                                            {{ (string) $selectedStationId === (string) $station->id ? 'selected' : '' }}
                                        >
                                            {{ $station->name }} — {{ $station->address }}, {{ $station->city }}
                                        </option>
                                    @endforeach
                                </select>
                            @endif
                            @error('police_station_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-5">
                                <label for="appointment_date" class="form-label fw-semibold">
                                    {{ __('Datum termina') }} (dd/mm/yyyy) <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="text"
                                    class="form-control font-monospace date-picker-dmy"
                                    id="appointment_date"
                                    value="{{ $defaultDateDmy }}"
                                    data-min-date="{{ $minDateDmy }}"
                                    placeholder="dd/mm/yyyy"
                                    required
                                >
                            </div>
                            <div class="col-md-7">
                                <label for="appointment_at" class="form-label fw-semibold">
                                    Izabrani datum i vreme (dd/mm/yyyy HH:mm) <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="text"
                                    class="form-control font-monospace @error('appointment_at') is-invalid @enderror"
                                    id="appointment_at"
                                    name="appointment_at"
                                    value="{{ old('appointment_at', $defaultDateDmy . ' 09:00') }}"
                                    placeholder="dd/mm/yyyy HH:mm"
                                    required
                                >
                                @error('appointment_at')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold d-block">
                                Slobodni termini (jutarnji i popodnevni):
                            </label>
                            <div id="slotContainer" class="d-flex flex-wrap gap-2"></div>
                            <div id="stationPreview" class="small text-muted mt-2"></div>
                        </div>

                        <div class="d-flex flex-wrap justify-content-between gap-2">
                            <a href="{{ route('application-requests.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i>{{ __('Odustani') }}
                            </a>
                            <button type="submit" class="btn btn-mup btn-lg">
                                <i class="bi bi-calendar-check me-2"></i>{{ __('Potvrdi termin') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h2 class="h6 fw-bold mb-0">
                        <i class="bi bi-info-circle text-primary me-2"></i>Napomene za termin
                    </h2>
                </div>
                <div class="card-body small text-muted d-grid gap-2">
                    <p class="mb-0">• Na termin je potrebno doći najkasnije 10 minuta pre zakazanog vremena.</p>
                    <p class="mb-0">• Ako u izabranoj policijskoj stanici nema slobodnih termina, izaberite drugu stanicu iz liste.</p>
                    <p class="mb-0">• Format prikaza svih datuma je <strong>dan/mesec/godina (dd/mm/yyyy)</strong>.</p>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const stationSelect = document.getElementById('police_station_id');
        const dateInput = document.getElementById('appointment_date');
        const appointmentAtInput = document.getElementById('appointment_at');
        const slotContainer = document.getElementById('slotContainer');
        const stationPreview = document.getElementById('stationPreview');

        if (!stationSelect || !dateInput || !appointmentAtInput || !slotContainer) return;

        const slotsByStation = {
            '1': ['08:00', '08:30', '09:00', '10:30', '11:30', '13:00', '14:30'],
            '2': ['08:15', '09:15', '10:00', '11:00', '12:30', '13:30', '15:00'],
            '3': ['08:45', '09:30', '10:15', '11:45', '12:15', '14:00'],
            '4': ['08:00', '09:00', '10:00', '11:00', '12:00', '13:00', '14:00'],
        };
        const defaultSlots = ['08:00', '08:30', '09:00', '09:30', '10:30', '11:30', '13:00', '14:00'];

        let activeTime = '09:00';
        const initialVal = appointmentAtInput.value || '';
        const match = initialVal.match(/\d{2}:\d{2}/);
        if (match) activeTime = match[0];

        function formatTodayDmy() {
            const d = new Date();
            const dd = String(d.getDate()).padStart(2, '0');
            const mm = String(d.getMonth() + 1).padStart(2, '0');
            return `${dd}/${mm}/${d.getFullYear()}`;
        }

        function updateAppointmentAt(timeStr) {
            activeTime = timeStr;
            const dateVal = dateInput.value || formatTodayDmy();
            appointmentAtInput.value = dateVal + ' ' + timeStr;
        }

        function renderSlots() {
            const stationId = stationSelect.value || '1';
            const slots = slotsByStation[stationId] || defaultSlots;
            if (!slots.includes(activeTime)) {
                activeTime = slots[0];
                updateAppointmentAt(activeTime);
            }

            slotContainer.innerHTML = '';
            slots.forEach(function (timeStr) {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'btn btn-sm ' + (timeStr === activeTime ? 'btn-primary' : 'btn-outline-primary');
                btn.innerHTML = '<i class="bi bi-clock me-1"></i>' + timeStr;
                btn.addEventListener('click', function () {
                    updateAppointmentAt(timeStr);
                    renderSlots();
                });
                slotContainer.appendChild(btn);
            });

            const opt = stationSelect.options[stationSelect.selectedIndex];
            if (opt && opt.value) {
                const name = opt.getAttribute('data-name') || opt.text;
                const addr = opt.getAttribute('data-address') || '';
                const city = opt.getAttribute('data-city') || '';
                stationPreview.textContent = addr ? `Izabrana stanica: ${name} (${addr}${city ? ', ' + city : ''})` : '';
            } else {
                stationPreview.textContent = '';
            }
        }

        stationSelect.addEventListener('change', renderSlots);
        dateInput.addEventListener('change', function () { updateAppointmentAt(activeTime); });
        renderSlots();
    })();
</script>
@endpush
