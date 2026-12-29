<?php

namespace App\Http\Controllers;

use App\Http\Requests\OtpStoreRequest;
use App\Models\LoginOtp;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class OtpController extends Controller
{
    private const MAX_ATTEMPTS = 5;

    public function create(Request $request): View
    {
        return view('auth.verify-otp');
    }

    public function store(OtpStoreRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $userId = $request->session()->get('otp_user_id');

        if (! $userId) {
            return redirect()
                ->route('logins.create')
                ->with('error', 'Sesija za proveru PIN koda je istekla. Prijavite se ponovo.');
        }

        $user = User::find($userId);
        if (! $user) {
            $request->session()->forget(['otp_user_id', 'masked_phone', 'login_remember']);

            return redirect()
                ->route('logins.create')
                ->with('error', 'Korisnički nalog nije pronađen.');
        }

        $otp = LoginOtp::query()
            ->where('user_id', $user->id)
            ->whereNull('consumed_at')
            ->where('expires_at', '>', now())
            ->latest('id')
            ->first();

        if (! $otp || $otp->attempts >= self::MAX_ATTEMPTS) {
            $request->session()->forget(['otp_user_id', 'masked_phone', 'login_remember']);

            return redirect()
                ->route('logins.create')
                ->with('error', 'Prekoračen je maksimalan broj pokušaja ili je PIN kod istekao. Prijavite se ponovo.');
        }

        if (! Hash::check($validated['code'], $otp->code_hash)) {
            $otp->increment('attempts');

            if ($otp->attempts >= self::MAX_ATTEMPTS) {
                $otp->forceFill(['expires_at' => now()->subSecond()])->save();
                $request->session()->forget(['otp_user_id', 'masked_phone', 'login_remember']);

                return redirect()
                    ->route('logins.create')
                    ->with('error', 'Prekoračili ste maksimalan broj neuspešnih pokušaja unosa PIN koda. Prijavite se ponovo.');
            }

            return back()
                ->with('otp_error', 'Uneti jednokratni PIN kod nije ispravan ili je istekao. Pokušajte ponovo.')
                ->withErrors(['code' => 'Neispravan PIN kod.']);
        }

        $otp->forceFill([
            'consumed_at' => now(),
        ])->save();

        $remember = (bool) $request->session()->pull('login_remember', false);
        $request->session()->forget(['otp_user_id', 'masked_phone']);

        Auth::login($user, $remember);
        $request->session()->regenerate();

        return redirect()
            ->route('application-requests.index')
            ->with('success', 'Uspešno ste se prijavili na vaš korisnički nalog.');
    }
}
