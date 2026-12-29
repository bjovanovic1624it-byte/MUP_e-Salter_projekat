<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\LoginOtp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class OtpControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function create_displays_view(): void
    {
        $this->get(route('otps.create'))
            ->assertOk()
            ->assertViewIs('auth.verify-otp');
    }

    #[Test]
    public function store_verifies_pin_from_session_only_and_authenticates_user(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $otp = LoginOtp::create([
            'user_id' => $user->id,
            'code_hash' => Hash::make('123456'),
            'expires_at' => now()->addMinutes(10),
            'attempts' => 0,
        ]);

        // Even if attacker passes user_id in form payload, only session otp_user_id is used
        $response = $this->withSession(['otp_user_id' => $user->id])
            ->post(route('otps.store'), [
                'user_id' => $otherUser->id,
                'code' => '123456',
            ]);

        $response->assertRedirect(route('application-requests.index'));
        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($otp->fresh()->consumed_at);
    }

    #[Test]
    public function store_invalidates_otp_after_five_failed_attempts_and_enforces_rate_limit(): void
    {
        $user = User::factory()->create();

        $otp = LoginOtp::create([
            'user_id' => $user->id,
            'code_hash' => Hash::make('123456'),
            'expires_at' => now()->addMinutes(10),
            'attempts' => 0,
        ]);

        for ($attempt = 1; $attempt <= 4; $attempt++) {
            $this->withSession(['otp_user_id' => $user->id])
                ->post(route('otps.store'), ['code' => '000000'])
                ->assertSessionHasErrors('code');
        }

        // 5th invalid attempt invalidates OTP and clears session
        $this->withSession(['otp_user_id' => $user->id])
            ->post(route('otps.store'), ['code' => '000000'])
            ->assertRedirect(route('logins.create'));

        $this->assertSame(5, $otp->fresh()->attempts);
        $this->assertGuest();

        // 6th request within 1 minute hits throttle:5,1
        $this->withSession(['otp_user_id' => $user->id])
            ->post(route('otps.store'), ['code' => '123456'])
            ->assertStatus(429);
    }
}
