<?php

use App\Http\Controllers\ApplicationRequestController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DocumentTypeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LoginOtpController;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PoliceStationController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\RequiredDocumentController;
use App\Http\Controllers\UploadedDocumentController;
use App\Http\Middleware\SetLocale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/locale/{locale}', function (Request $request, string $locale): RedirectResponse {
    $supported = SetLocale::SUPPORTED_LOCALES;

    if (! array_key_exists($locale, $supported)) {
        return back()->with('warning', 'Izabrani jezik trenutno nije podržan.');
    }

    $request->session()->put('locale', $locale);

    if (auth()->check()) {
        auth()->user()->update(['locale' => $locale]);
    }

    return back()->with('status', 'Jezik aplikacije je promenjen na: ' . $supported[$locale] . '.');
})->name('locale.switch');

Route::resource('registrations', RegistrationController::class)->only('create', 'store');
Route::get('/registrations/verify/{user}', [RegistrationController::class, 'verify'])
    ->name('registrations.verify')
    ->middleware('signed');

Route::get('/logins/certificate', [LoginController::class, 'certificateForm'])->name('logins.certificate');
Route::post('/logins/certificate', [LoginController::class, 'certificateStore'])->name('logins.certificate.store');
Route::resource('logins', LoginController::class)->only('create', 'store');
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

Route::resource('otps', OtpController::class)->only('create', 'store');

Route::resource('document-types', DocumentTypeController::class);
Route::resource('required-documents', RequiredDocumentController::class);
Route::resource('police-stations', PoliceStationController::class);
Route::resource('application-requests', ApplicationRequestController::class);
Route::resource('appointments', AppointmentController::class);
Route::resource('payments', PaymentController::class);
Route::resource('uploaded-documents', UploadedDocumentController::class);
Route::resource('login-otps', LoginOtpController::class)->only('create', 'store', 'show');
