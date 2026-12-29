<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', __('MUP eUprava') . ' — ' . __('Podnošenje zahteva za izdavanje ličnih dokumenata'))</title>

    {{-- Bootstrap 5.3 CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    {{-- Bootstrap Icons CDN --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    {{-- Flatpickr CDN (dd/mm/yyyy kalendari) --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <style>
        :root {
            --mup-navy: #0d2c54;
            --mup-blue: #1a4b8c;
            --mup-accent: #c8102e;
            --mup-bg: #f4f6f9;
        }
        body {
            background-color: var(--mup-bg);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .mup-topbar {
            background-color: var(--mup-navy);
            color: #fff;
            font-size: 0.82rem;
        }
        .mup-navbar {
            background-color: #ffffff;
            border-bottom: 3px solid var(--mup-navy);
        }
        .mup-brand-badge {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--mup-navy), var(--mup-blue));
            color: #fff;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }
        .btn-mup {
            background-color: var(--mup-navy);
            border-color: var(--mup-navy);
            color: #fff;
        }
        .btn-mup:hover, .btn-mup:focus {
            background-color: var(--mup-blue);
            border-color: var(--mup-blue);
            color: #fff;
        }
        .btn-outline-mup {
            color: var(--mup-navy);
            border-color: var(--mup-navy);
        }
        .btn-outline-mup:hover {
            background-color: var(--mup-navy);
            color: #fff;
        }
        .stepper-item {
            position: relative;
            flex: 1;
            text-align: center;
        }
        .stepper-circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            margin-bottom: 0.35rem;
        }
        .card-hover {
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 .5rem 1rem rgba(13, 44, 84, .12) !important;
        }
        main {
            flex: 1;
        }
        footer {
            background-color: var(--mup-navy);
            color: rgba(255, 255, 255, 0.85);
        }
        @media print {
            .no-print { display: none !important; }
            body { background: #fff; }
        }
    </style>

    @stack('styles')
</head>
<body>
    @php
        $currentLocale = app()->getLocale();
        $supportedLocales = \App\Http\Middleware\SetLocale::SUPPORTED_LOCALES;
    @endphp

    {{-- Gornja traka --}}
    <div class="mup-topbar py-1 no-print">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <i class="bi bi-shield-check me-1"></i>
                {{ __('Ministarstvo unutrašnjih poslova — Portal za elektronske usluge građanima') }}
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="d-none d-md-inline">
                    <i class="bi bi-telephone me-1"></i> {{ __('Podrška') }}: 011/306-2000
                </span>
                <span class="badge bg-light text-dark">
                    <i class="bi bi-translate me-1"></i>{{ $supportedLocales[$currentLocale] ?? $currentLocale }}
                </span>
            </div>
        </div>
    </div>

    {{-- Glavna navigacija --}}
    <nav class="navbar navbar-expand-lg mup-navbar shadow-sm no-print">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-dark" href="{{ url('/') }}">
                <span class="mup-brand-badge">
                    <i class="bi bi-passport fs-5"></i>
                </span>
                <span>
                    {{ __('MUP eUprava') }}
                    <small class="d-block fw-normal text-muted" style="font-size: 0.72rem;">{{ __('Lična dokumenta i termini') }}</small>
                </span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active fw-semibold text-primary' : '' }}" href="{{ url('/') }}">
                            <i class="bi bi-house-door me-1"></i>{{ __('Početna') }}
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('document-types.*') ? 'active fw-semibold text-primary' : '' }}"
                           href="{{ route('document-types.index') }}"
                           role="button"
                           data-bs-toggle="dropdown"
                           aria-expanded="false">
                            <i class="bi bi-card-checklist me-1"></i>{{ __('Vrste dokumenata') }}
                        </a>
                        @php
                            $menuDocTypes = ($navDocumentTypes ?? collect())->isNotEmpty()
                                ? $navDocumentTypes
                                : collect(\App\Models\DocumentType::defaultDefinitions())->map(
                                    fn (array $item, int $idx) => (object) array_merge($item, ['id' => $idx + 1])
                                );
                        @endphp
                        <ul class="dropdown-menu shadow-sm">
                            @foreach ($menuDocTypes as $navDoc)
                                @php
                                    $navDocLabel = method_exists($navDoc, 'localizedName')
                                        ? $navDoc->localizedName($currentLocale)
                                        : ($navDoc->translations[$currentLocale]['name'] ?? __($navDoc->name));
                                @endphp
                                <li>
                                    <a class="dropdown-item d-flex justify-content-between align-items-center gap-3"
                                       href="{{ route('application-requests.create', ['document_type_id' => $navDoc->id]) }}">
                                        <span>{{ $navDocLabel }}</span>
                                        <span class="badge bg-light text-dark border">
                                            {{ number_format((float) $navDoc->fee, 0, ',', '.') }} RSD
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item fw-semibold text-primary" href="{{ route('document-types.index') }}">
                                    <i class="bi bi-grid me-1"></i>{{ __('Sve vrste dokumenata') }}
                                </a>
                            </li>
                        </ul>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('application-requests.*') ? 'active fw-semibold text-primary' : '' }}" href="{{ route('application-requests.index') }}">
                                <i class="bi bi-folder2-open me-1"></i>{{ __('Moji zahtevi') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('appointments.*') ? 'active fw-semibold text-primary' : '' }}" href="{{ route('appointments.index') }}">
                                <i class="bi bi-calendar-check me-1"></i>{{ __('Zakazani termini') }}
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle {{ request()->routeIs('police-stations.*', 'required-documents.*', 'uploaded-documents.*', 'payments.*') ? 'active fw-semibold text-primary' : '' }}"
                               href="#"
                               role="button"
                               data-bs-toggle="dropdown"
                               aria-expanded="false">
                                <i class="bi bi-gear me-1"></i>{{ auth()->user()->isAdmin() ? __('Administracija') : __('Pregled i prilozi') }}
                            </a>
                            <ul class="dropdown-menu shadow-sm">
                                <li>
                                    <a class="dropdown-item" href="{{ route('document-types.index') }}">
                                        <i class="bi bi-card-list me-2"></i>{{ __('Vrste dokumenata') }}
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('required-documents.index') }}">
                                        <i class="bi bi-file-earmark-check me-2"></i>{{ __('Potrebna dokumenta') }}
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('police-stations.index') }}">
                                        <i class="bi bi-building me-2"></i>{{ __('Policijske stanice') }}
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('uploaded-documents.index') }}">
                                        <i class="bi bi-cloud-upload me-2"></i>{{ __('Otpremljeni dokumenti') }}
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('payments.index') }}">
                                        <i class="bi bi-credit-card me-2"></i>{{ __('Uplate') }}
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endauth
                </ul>

                <div class="d-flex flex-wrap align-items-center gap-2">
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" id="languageDropdownBtn" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-translate me-1"></i>{{ $supportedLocales[$currentLocale] ?? strtoupper($currentLocale) }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="languageDropdownBtn" style="max-height: 360px; overflow-y: auto;">
                            <li><h6 class="dropdown-header">{{ __('Jezik') }}</h6></li>
                            @foreach ($supportedLocales as $localeCode => $localeLabel)
                                <li>
                                    <a class="dropdown-item {{ $currentLocale === $localeCode ? 'active' : '' }}"
                                       href="{{ route('locale.switch', $localeCode) }}">
                                        {{ $localeLabel }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <a href="{{ route('document-types.index') }}" class="btn btn-mup btn-sm">
                        <i class="bi bi-plus-circle me-1"></i>{{ __('Novi zahtev') }}
                    </a>

                    @auth
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}
                                @if (session('identity_method') === 'certificate')
                                    <span class="badge bg-info-subtle text-info ms-1">eID</span>
                                @endif
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('application-requests.index') }}">
                                        <i class="bi bi-list-ul me-2"></i>{{ __('Moji zahtevi') }}
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('appointments.index') }}">
                                        <i class="bi bi-calendar-event me-2"></i>{{ __('Zakazani termini') }}
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('uploaded-documents.index') }}">
                                        <i class="bi bi-file-earmark-arrow-up me-2"></i>{{ __('Otpremljeni dokumenti') }}
                                    </a>
                                </li>
                                @if (Route::has('logout'))
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-danger">
                                                <i class="bi bi-box-arrow-right me-2"></i>{{ __('Odjava') }}
                                            </button>
                                        </form>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('logins.create') }}" class="btn btn-outline-mup btn-sm">
                            <i class="bi bi-box-arrow-in-right me-1"></i>{{ __('Prijava') }}
                        </a>
                        <a href="{{ route('logins.certificate') }}" class="btn btn-outline-primary btn-sm" title="{{ __('Kvalifikovani elektronski sertifikat') }}">
                            <i class="bi bi-credit-card-2-front me-1"></i>eID
                        </a>
                        <a href="{{ route('registrations.create') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-person-plus me-1"></i>{{ __('Registracija') }}
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- Glavni sadržaj --}}
    <main class="py-4">
        <div class="container">
            @include('partials.alerts')
            @yield('content')
        </div>
    </main>

    {{-- Podnožje --}}
    <footer class="py-4 mt-auto no-print">
        <div class="container">
            <div class="row align-items-center gy-2">
                <div class="col-md-7 small">
                    <strong>{{ __('MUP eUprava') }}</strong> — {{ __('Podnošenje zahteva za izdavanje ličnih dokumenata') }}.
                </div>
                <div class="col-md-5 text-md-end small text-white-50">
                    &copy; {{ date('Y') }} {{ __('MUP eUprava') }}
                </div>
            </div>
        </div>
    </footer>

    {{-- Bootstrap 5.3 JS Bundle CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    {{-- Flatpickr JS CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof flatpickr === 'undefined') return;

            document.querySelectorAll('.date-picker-dmy').forEach(function (el) {
                const opts = {
                    dateFormat: 'd/m/Y',
                    allowInput: true,
                    disableMobile: true
                };
                if (el.dataset.minDate) {
                    opts.minDate = el.dataset.minDate;
                }
                flatpickr(el, opts);
            });

            document.querySelectorAll('.datetime-picker-dmy').forEach(function (el) {
                const opts = {
                    enableTime: true,
                    time_24hr: true,
                    dateFormat: 'd/m/Y H:i',
                    allowInput: true,
                    disableMobile: true
                };
                if (el.dataset.minDate) {
                    opts.minDate = el.dataset.minDate;
                }
                flatpickr(el, opts);
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
