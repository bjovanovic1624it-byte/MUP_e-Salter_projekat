<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public const SUPPORTED_LOCALES = [
        'sr_Cyrl' => 'Српски (ћирилица)',
        'sr' => 'Srpski (latinica)',
        'hu' => 'Mađarski (Magyar)',
        'ro' => 'Rumunski (Română)',
        'sk' => 'Slovački (Slovenčina)',
        'sl' => 'Slovenački (Slovenščina)',
        'it' => 'Italijanski (Italiano)',
        'el' => 'Grčki (Ελληνικά)',
        'mk' => 'Makedonski (Македонски)',
        'sq' => 'Albanski (Shqip)',
        'bg' => 'Bugarski (Български)',
        'rom' => 'Romski (Romani)',
        'de' => 'Nemački (Deutsch)',
        'cs' => 'Češki (Čeština)',
        'pl' => 'Poljski (Polski)',
        'fr' => 'Francuski (Français)',
        'en' => 'Engleski (English)',
        'ru' => 'Ruski (Русский)',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $supported = array_keys(self::SUPPORTED_LOCALES);
        $locale = $request->session()->get('locale');

        if (! $locale && auth()->check() && in_array(auth()->user()->locale, $supported, true)) {
            $locale = auth()->user()->locale;
        }

        if (! in_array($locale, $supported, true)) {
            $locale = 'sr';
        }

        App::setLocale($locale);

        return $next($request);
    }
}
