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
    public function create(Request $request): View
    {
        return view('auth.verify-otp');
    }

    public function store(OtpStoreRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $userId = $validated['user_id'] ?? $request->session()->get('otp_user_id');

        if (! $userId) {
            return redirect()
                ->route('logins.create')
                ->with('error', 'Sesija za proveru PIN koda je istekla. Prijavite se ponovo.');
        }

        $user = User::find($userId);
        if (! $user) {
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

        if (! $otp || ! Hash::check($validated['code'], $otp->code_hash)) {
            if ($otp) {
                $otp->increment('attempts');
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
