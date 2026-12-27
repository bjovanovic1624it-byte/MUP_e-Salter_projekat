@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Zatvori"></button>
    </div>
@endif

@if (session('status'))
    <div class="alert alert-info alert-dismissible fade show shadow-sm" role="alert">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
            <div>
                <i class="bi bi-info-circle-fill me-2"></i>
                {{ session('status') }}
            </div>
            @if (session('verification_url'))
                <a href="{{ session('verification_url') }}" class="btn btn-sm btn-primary text-nowrap">
                    <i class="bi bi-envelope-check me-1"></i>Aktiviraj nalog
                </a>
            @endif
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Zatvori"></button>
    </div>
@endif

@if (session('warning'))
    <div class="alert alert-warning alert-dismissible fade show shadow-sm" role="alert">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
            <div>
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                {{ session('warning') }}
            </div>
            @if (session('verification_url'))
                <a href="{{ session('verification_url') }}" class="btn btn-sm btn-warning text-dark fw-semibold text-nowrap">
                    <i class="bi bi-envelope-check me-1"></i>Potvrdi registraciju
                </a>
            @endif
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Zatvori"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-x-octagon-fill me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Zatvori"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
        <div class="d-flex align-items-start">
            <i class="bi bi-exclamation-circle-fill me-2 mt-1"></i>
            <div>
                <strong>Proverite unete podatke:</strong>
                <ul class="mb-0 mt-1 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Zatvori"></button>
    </div>
@endif
