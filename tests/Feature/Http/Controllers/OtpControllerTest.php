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
    public function store_verifies_pin_and_authenticates_user(): void
    {
        $user = User::factory()->create();
        $otp = LoginOtp::create([
            'user_id' => $user->id,
            'code_hash' => Hash::make('123456'),
            'expires_at' => now()->addMinutes(10),
            'attempts' => 0,
        ]);

        $response = $this->withSession(['otp_user_id' => $user->id])
            ->post(route('otps.store'), ['code' => '123456']);

        $response->assertRedirect(route('application-requests.index'));
        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($otp->fresh()->consumed_at);
    }
}
