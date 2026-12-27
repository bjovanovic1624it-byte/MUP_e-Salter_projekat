@extends('layouts.app')

@section('title', __('Početna') . ' — ' . __('MUP eUprava'))

@section('content')
    {{-- Hero sekcija (UC01 koraci 1-2) --}}
    <div class="card border-0 shadow-sm overflow-hidden mb-4">
        <div class="row g-0 align-items-center">
            <div class="col-lg-7 p-4 p-lg-5">
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle mb-3">
                    <i class="bi bi-shield-lock me-1"></i>{{ __('Elektronske usluge MUP-a') }}
                </span>
                <h1 class="display-6 fw-bold text-dark mb-3">
                    {{ __('Podnošenje zahteva za izdavanje pasoša i ličnih dokumenata') }}
                </h1>
                <p class="lead text-muted mb-4">
                    Registrujte korisnički nalog, potvrdite identitet putem SMS PIN koda ili kvalifikovanog elektronskog sertifikata, zakažite termin u najbližoj policijskoj stanici i platite administrativnu taksu online — sve na jednom mestu.
                </p>

                <div class="d-flex flex-wrap gap-2">
                    @auth
                        <a href="{{ route('document-types.index') }}" class="btn btn-mup btn-lg">
                            <i class="bi bi-plus-circle me-2"></i>{{ __('+ Novi zahtev') }}
                        </a>
                        <a href="{{ route('application-requests.index') }}" class="btn btn-outline-mup btn-lg">
                            <i class="bi bi-folder2-open me-2"></i>{{ __('Moji zahtevi') }}
                        </a>
                    @else
                        <a href="{{ route('logins.create') }}" class="btn btn-mup btn-lg px-4">
                            <i class="bi bi-box-arrow-in-right me-2"></i>{{ __('Prijava') }}
                        </a>
                        <a href="{{ route('logins.certificate') }}" class="btn btn-outline-primary btn-lg px-3">
                            <i class="bi bi-credit-card-2-front me-2"></i>{{ __('Prijava sertifikatom') }}
                        </a>
                        <a href="{{ route('registrations.create') }}" class="btn btn-outline-mup btn-lg px-4">
                            <i class="bi bi-person-plus me-2"></i>{{ __('Registracija') }}
                        </a>
                    @endauth
                </div>
            </div>

            <div class="col-lg-5 bg-light p-4 p-lg-5 border-start">
                <h2 class="h5 fw-bold mb-3">
                    <i class="bi bi-list-check text-primary me-2"></i>Šta vam je potrebno?
                </h2>
                <ul class="list-group list-group-flush bg-transparent">
                    <li class="list-group-item bg-transparent px-0 d-flex align-items-start gap-2">
                        <i class="bi bi-check-circle-fill text-success mt-1"></i>
                        <span>Važeći lični podaci (ime, prezime i JMBG)</span>
                    </li>
                    <li class="list-group-item bg-transparent px-0 d-flex align-items-start gap-2">
                        <i class="bi bi-check-circle-fill text-success mt-1"></i>
                        <span>Aktivna email adresa za potvrdu registracije</span>
                    </li>
                    <li class="list-group-item bg-transparent px-0 d-flex align-items-start gap-2">
                        <i class="bi bi-check-circle-fill text-success mt-1"></i>
                        <span>Mobilni telefon za prijem jednokratnog SMS PIN-a</span>
                    </li>
                    <li class="list-group-item bg-transparent px-0 d-flex align-items-start gap-2">
                        <i class="bi bi-check-circle-fill text-success mt-1"></i>
                        <span>Platna kartica za online plaćanje ili preuzimanje uplatnice</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Koraci procesa (vraćeno iz stare verzije) --}}
    <div class="mb-4">
        <h2 class="h4 fw-bold mb-3">{{ __('Kako funkcioniše podnošenje zahteva?') }}</h2>
        <div class="row g-3">
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm card-hover">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="badge rounded-pill text-bg-primary">{{ __('Korak 1') }}</span>
                            <i class="bi bi-person-plus fs-4 text-primary"></i>
                        </div>
                        <h3 class="h6 fw-bold">{{ __('Registracija i aktivacija') }}</h3>
                        <p class="small text-muted mb-0">
                            Kreirajte nalog unosom imena, JMBG-a, telefona i email adrese, a zatim potvrdite registraciju klikom na link iz email poruke.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm card-hover">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="badge rounded-pill text-bg-primary">{{ __('Korak 2') }}</span>
                            <i class="bi bi-phone fs-4 text-primary"></i>
                        </div>
                        <h3 class="h6 fw-bold">{{ __('Prijava i SMS PIN') }}</h3>
                        <p class="small text-muted mb-0">
                            Prijavite se email adresom i lozinkom i potvrdite identitet unosom jednokratnog PIN koda poslatog SMS porukom.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm card-hover">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="badge rounded-pill text-bg-primary">{{ __('Korak 3') }}</span>
                            <i class="bi bi-calendar2-week fs-4 text-primary"></i>
                        </div>
                        <h3 class="h6 fw-bold">{{ __('Zahtev i termin') }}</h3>
                        <p class="small text-muted mb-0">
                            Izaberite kategoriju dokumenta, proverite lične podatke sa bazom MUP-a i rezervišite slobodan termin u željenoj policijskoj stanici.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm card-hover">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="badge rounded-pill text-bg-primary">{{ __('Korak 4') }}</span>
                            <i class="bi bi-credit-card fs-4 text-primary"></i>
                        </div>
                        <h3 class="h6 fw-bold">{{ __('Uplata takse i potvrda') }}</h3>
                        <p class="small text-muted mb-0">
                            Preuzmite uplatnicu ili platite taksu online karticom i preuzmite potvrdu sa spiskom potrebne dokumentacije.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Brzi pristup --}}
    <div class="card border-0 shadow-sm bg-white">
        <div class="card-body d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <h2 class="h6 fw-bold mb-1">{{ __('Dostupne vrste zahteva za dokumenta') }}</h2>
                <p class="small text-muted mb-0">Pregledajte takse i potrebnu dokumentaciju za izdavanje pasoša, državljanstva i drugih ličnih dokumenata.</p>
            </div>
            <a href="{{ route('document-types.index') }}" class="btn btn-outline-mup">
                <i class="bi bi-arrow-right-circle me-1"></i>{{ __('Pogledaj vrste dokumenata') }}
            </a>
        </div>
    </div>
@endsection
