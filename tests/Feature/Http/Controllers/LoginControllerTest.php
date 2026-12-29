<?php

namespace Tests\Feature\Http\Controllers;

use App\Http\Middleware\SetLocale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class LoginControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function create_displays_view(): void
    {
        $this->get(route('logins.create'))
            ->assertOk()
            ->assertViewIs('auth.login');
    }

    #[Test]
    public function store_redirects_to_otp_when_credentials_are_valid(): void
    {
        $user = User::factory()->create(['password' => 'secret123']);

        $response = $this->post(route('logins.store'), [
            'email' => $user->email,
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('otps.create'));
        $this->assertDatabaseHas('login_otps', ['user_id' => $user->id]);
    }

    #[Test]
    public function certificate_login_and_locale_switch_work_for_uc02_and_uc03(): void
    {
        $this->get(route('locale.switch', 'hu'))
            ->assertRedirect();

        $this->get('/')
            ->assertOk()
            ->assertSee('Bejelentkezés');

        $this->get(route('logins.certificate'))
            ->assertOk()
            ->assertViewIs('auth.certificate');

        $this->post(route('logins.certificate.store'), [
            'certificate_serial' => 'CERT-RS-MUP-2026-0045',
            'pin_confirmed' => '1',
        ])->assertRedirect(route('application-requests.index'));

        $this->assertAuthenticated();
        $this->assertSame('certificate', session('identity_method'));
    }

    #[Test]
    public function arbitrary_certificate_serial_or_mismatched_jmbg_is_rejected(): void
    {
        $victim = User::factory()->create(['jmbg' => '9999999999999']);

        $this->post(route('logins.certificate.store'), [
            'certificate_serial' => 'CERT-ARBITRARY-9999',
            'jmbg' => $victim->jmbg,
            'pin_confirmed' => '1',
        ])->assertSessionHas('certificate_error');

        $this->assertGuest();

        $this->post(route('logins.certificate.store'), [
            'certificate_serial' => 'CERT-RS-MUP-2026-0045',
            'jmbg' => $victim->jmbg,
            'pin_confirmed' => '1',
        ])->assertSessionHas('certificate_error');

        $this->assertGuest();
    }

    #[Test]
    public function all_18_languages_and_no_certificate_fallback_work(): void
    {
        $response = $this->get('/');
        $response->assertOk();
        $response->assertSee('Kako funkcioniše podnošenje zahteva?');
        $response->assertSee('Korak 1');
        $response->assertSee('Српски (ћирилица)');
        $response->assertSee('Ruski (Русский)');

        foreach (array_keys(SetLocale::SUPPORTED_LOCALES) as $locale) {
            $this->get(route('locale.switch', $locale))->assertRedirect();
            $this->assertSame($locale, session('locale'));
        }

        $this->post(route('logins.certificate.store'), [
            'certificate_serial' => 'NO_CERTIFICATE',
        ])->assertRedirect(route('logins.create'));
    }
}
