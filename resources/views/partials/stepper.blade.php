@php
    $currentStep = $step ?? 1;
    $steps = [
        1 => ['label' => 'Vrsta zahteva', 'icon' => 'bi-passport'],
        2 => ['label' => 'Provera podataka', 'icon' => 'bi-person-vcard'],
        3 => ['label' => 'Zakazivanje termina', 'icon' => 'bi-calendar2-check'],
        4 => ['label' => 'Dokumentacija i taksa', 'icon' => 'bi-credit-card'],
    ];
@endphp

<div class="card border-0 shadow-sm mb-4 no-print">
    <div class="card-body py-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-stretch gap-2">
            @foreach ($steps as $num => $info)
                @php
                    $isDone = $num < $currentStep;
                    $isActive = $num === $currentStep;
                @endphp
                <div class="stepper-item d-flex flex-md-column align-items-center gap-2 gap-md-1">
                    <span class="stepper-circle {{ $isDone ? 'bg-success text-white' : ($isActive ? 'bg-primary text-white' : 'bg-light text-muted border') }}">
                        @if ($isDone)
                            <i class="bi bi-check-lg"></i>
                        @else
                            {{ $num }}
                        @endif
                    </span>
                    <div class="text-start text-md-center">
                        <div class="small {{ $isActive ? 'fw-bold text-primary' : ($isDone ? 'fw-semibold text-success' : 'text-muted') }}">
                            <i class="bi {{ $info['icon'] }} me-1 d-none d-lg-inline"></i>{{ $info['label'] }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
