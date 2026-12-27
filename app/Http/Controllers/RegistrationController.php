<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistrationStoreRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function create(Request $request): View
    {
        return view('auth.register');
    }

    public function store(RegistrationStoreRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'jmbg' => $validated['jmbg'],
            'phone' => $validated['phone'],
            'password' => $validated['password'],
            'email_verified_at' => null,
        ]);

        $verificationUrl = URL::temporarySignedRoute(
            'registrations.verify',
            now()->addHours(24),
            ['user' => $user->id]
        );

        Log::info('Email za potvrdu registracije poslat korisniku.', [
            'email' => $user->email,
            'verification_url' => $verificationUrl,
        ]);

        return redirect()
            ->route('logins.create')
            ->with('status', 'Registracija je uspešno evidentirana! Poslali smo link za aktivaciju naloga na vašu email adresu.')
            ->with('verification_url', $verificationUrl);
    }

    public function verify(Request $request, User $user): RedirectResponse
    {
        if (! $request->hasValidSignature()) {
            return redirect()
                ->route('registrations.create')
                ->with('error', 'Link za aktivaciju naloga je nevažeći ili je istekao.');
        }

        if ($user->email_verified_at === null) {
            $user->forceFill([
                'email_verified_at' => now(),
            ])->save();
        }

        return redirect()
            ->route('logins.create')
            ->with('success', 'Uspešno ste aktivirali korisnički nalog! Sada se možete prijaviti.');
    }
}
