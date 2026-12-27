<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class RegistrationControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function create_displays_view(): void
    {
        $this->get(route('registrations.create'))
            ->assertOk()
            ->assertViewIs('auth.register');
    }

    #[Test]
    public function store_saves_and_redirects(): void
    {
        $response = $this->post(route('registrations.store'), [
            'name' => 'Dejan Žarković',
            'email' => 'dejan.zarkovic@example.com',
            'jmbg' => '0101990710011',
            'phone' => '+381641234567',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('logins.create'));

        $this->assertDatabaseHas('users', [
            'email' => 'dejan.zarkovic@example.com',
            'jmbg' => '0101990710011',
            'phone' => '+381641234567',
            'email_verified_at' => null,
        ]);
    }

    #[Test]
    public function verify_activates_user_account(): void
    {
        $user = User::factory()->unverified()->create();

        $url = URL::temporarySignedRoute('registrations.verify', now()->addHour(), ['user' => $user->id]);

        $this->get($url)->assertRedirect(route('logins.create'));
        $this->assertNotNull($user->fresh()->email_verified_at);
    }
}
