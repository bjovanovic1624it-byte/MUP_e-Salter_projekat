<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\LoginOtp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class LoginOtpControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function create_store_and_show_work(): void
    {
        $user = User::factory()->create();

        $this->get(route('login-otps.create'))
            ->assertOk()
            ->assertViewIs('login-otp.create');

        $response = $this->post(route('login-otps.store'), [
            'user_id' => $user->id,
            'code_hash' => 'hash-test-123',
            'expires_at' => now()->addMinutes(10)->format('Y-m-d H:i:s'),
        ]);

        $otp = LoginOtp::where('user_id', $user->id)->firstOrFail();
        $response->assertRedirect(route('login-otps.show', $otp));

        $this->get(route('login-otps.show', $otp))
            ->assertOk()
            ->assertViewIs('login-otp.show');
    }
}
