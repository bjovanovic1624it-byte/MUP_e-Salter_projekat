<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginStoreRequest;
use App\Models\LoginOtp;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Fixed demo qualified electronic certificates accepted by the eID simulator.
     *
     * @var array<string, array{jmbg: string, full_name: string, email: string, phone: string}>
     */
    private const DEMO_CERTIFICATES = [
        'CERT-RS-MUP-2026-0045' => [
            'jmbg' => '2003998710045',
            'full_name' => 'Gavrilo Đorđević',
            'email' => 'gavrilo.djordjevic@example.com',
            'phone' => '+381652223344',
        ],
        'CERT-RS-MUP-2026-0011' => [
            'jmbg' => '0101990710011',
            'full_name' => 'Dejan Žarković',
            'email' => 'dejan.zarkovic@example.com',
            'phone' => '+381641234567',
        ],
    ];

    public function create(Request $request): View
    {
        return view('auth.login');
    }

    public function store(LoginStoreRequest $request): RedirectResponse
    {
        $credentials = $request->validated();

        $user = User::query()
            ->where('email', $credentials['email'])
            ->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors([
                    'email' => __('Neispravna email adresa ili lozinka.'),
                ]);
        }

        if ($user->email_verified_at === null) {
            $verificationUrl = URL::temporarySignedRoute(
                'registrations.verify',
                now()->addHours(24),
                ['user' => $user->id]
            );

            return back()
                ->withInput($request->only('email', 'remember'))
                ->with('warning', __('Vaš korisnički nalog još nije aktiviran putem email poruke.'))
                ->with('verification_url', $verificationUrl);
        }

        $pinCode = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        LoginOtp::create([
            'user_id' => $user->id,
            'code_hash' => Hash::make($pinCode),
            'expires_at' => now()->addMinutes(10),
            'attempts' => 0,
        ]);

        $phone = $user->phone ?: '+381600000000';
        $maskedPhone = strlen($phone) > 4
            ? str_repeat('*', max(strlen($phone) - 4, 2)).substr($phone, -4)
            : $phone;

        Log::info('SMS jednokratni PIN poslat korisniku.', [
            'user_id' => $user->id,
            'phone' => $phone,
            'pin' => $pinCode,
        ]);

        $request->session()->put('otp_user_id', $user->id);
        $request->session()->put('masked_phone', $maskedPhone);
        $request->session()->put('login_remember', $request->boolean('remember'));
        $request->session()->put('identity_method', 'password_otp');

        return redirect()
            ->route('otps.create')
            ->with('status', "Jednokratni PIN je poslat putem SMS poruke (demo PIN: {$pinCode}).");
    }

    public function certificateForm(Request $request): View
    {
        return view('auth.certificate');
    }

    public function certificateStore(Request $request): RedirectResponse
    {
        $serial = trim((string) $request->input('certificate_serial', ''));

        if ($serial === '' || $serial === 'NO_CERTIFICATE' || $request->boolean('no_certificate')) {
            return redirect()
                ->route('logins.create')
                ->with('warning', 'Nemate kvalifikovani elektronski sertifikat. Za prijavu koristite svoju email adresu, lozinku i jednokratni SMS PIN kod (ili registrujte novi nalog).');
        }

        $validated = $request->validate([
            'certificate_serial' => ['required', 'string', 'max:100'],
            'pin_confirmed' => ['accepted'],
            'jmbg' => ['nullable', 'digits:13'],
            'full_name' => ['nullable', 'string', 'max:255'],
        ], [
            'certificate_serial.required' => 'Izaberite ili unesite serijski broj kvalifikovanog elektronskog sertifikata.',
            'pin_confirmed.accepted' => 'Morate potvrditi elektronsku identifikaciju unosom PIN-a na čitaču lične karte.',
            'jmbg.digits' => 'JMBG na sertifikatu mora sadržati tačno 13 cifara.',
        ]);

        if (
            str_contains(strtolower($validated['certificate_serial']), 'invalid')
            || $request->boolean('simulate_invalid_cert')
            || ! array_key_exists($validated['certificate_serial'], self::DEMO_CERTIFICATES)
        ) {
            return back()
                ->withInput()
                ->with('certificate_error', 'Kvalifikovani elektronski sertifikat nije validan ili je istekao. Proverite ličnu kartu, čitač kartice ili se prijavite bez sertifikata putem email adrese i SMS PIN-a.');
        }

        $demoCert = self::DEMO_CERTIFICATES[$validated['certificate_serial']];

        if (! empty($validated['jmbg']) && $validated['jmbg'] !== $demoCert['jmbg']) {
            return back()
                ->withInput()
                ->with('certificate_error', 'Uneti JMBG se ne poklapa sa izabranim kvalifikovanim elektronskim sertifikatom.');
        }

        $jmbg = $demoCert['jmbg'];
        $fullName = $validated['full_name'] ?? $demoCert['full_name'];
        $fallbackEmail = $demoCert['email'];

        $user = User::query()
            ->where('jmbg', $jmbg)
            ->orWhere('email', $fallbackEmail)
            ->first();

        if (! $user) {
            $user = User::create([
                'name' => $fullName,
                'email' => $fallbackEmail,
                'jmbg' => $jmbg,
                'phone' => $demoCert['phone'],
                'role' => 'citizen',
                'locale' => $request->session()->get('locale', 'sr'),
                'password' => 'cert-login-'.$jmbg,
                'email_verified_at' => now(),
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->put('identity_method', 'certificate');
        $request->session()->put('certificate_serial', $validated['certificate_serial']);

        return redirect()
            ->route('application-requests.index')
            ->with('success', 'Uspešna elektronska identifikacija kvalifikovanim elektronskim sertifikatom ('.$user->name.').');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')
            ->with('status', 'Uspešno ste se odjavili sa naloga.');
    }
}
