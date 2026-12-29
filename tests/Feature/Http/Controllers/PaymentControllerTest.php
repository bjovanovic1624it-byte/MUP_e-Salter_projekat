<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\ApplicationRequest;
use App\Models\Appointment;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class PaymentControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function index_and_create_display_views(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('payments.index'))
            ->assertOk()
            ->assertViewIs('payments.index');

        $this->actingAs($user)
            ->get(route('payments.create'))
            ->assertOk()
            ->assertViewIs('payments.create');
    }

    #[Test]
    public function store_uses_authoritative_fee_amount_marks_request_paid_and_redirects(): void
    {
        $user = User::factory()->create();
        $applicationRequest = ApplicationRequest::factory()->create([
            'user_id' => $user->id,
            'fee_amount' => 3600.00,
        ]);
        Appointment::factory()->create(['application_request_id' => $applicationRequest->id]);

        // Even if client submits 1.00 RSD, server charges authoritative fee_amount (3600.00)
        $response = $this->actingAs($user)->post(route('payments.store'), [
            'application_request_id' => $applicationRequest->id,
            'reference_number' => '97-261220-00001',
            'amount' => 1.00,
            'method' => 'card',
        ]);

        $this->assertDatabaseHas('payments', [
            'application_request_id' => $applicationRequest->id,
            'amount' => '3600.00',
            'status' => 'paid',
        ]);
        $this->assertSame('paid', $applicationRequest->fresh()->status);
        $response->assertRedirect(route('application-requests.show', $applicationRequest->id));
    }

    #[Test]
    public function citizen_cannot_access_or_pay_another_users_request_and_only_admin_updates_payments(): void
    {
        $owner = User::factory()->create(['role' => 'citizen']);
        $otherUser = User::factory()->create(['role' => 'citizen']);
        $admin = User::factory()->create(['role' => 'admin']);

        $ownerRequest = ApplicationRequest::factory()->create(['user_id' => $owner->id]);
        $payment = Payment::factory()->create([
            'application_request_id' => $ownerRequest->id,
            'status' => 'pending',
            'method' => 'slip',
        ]);

        $this->actingAs($otherUser)->get(route('payments.show', $payment))->assertForbidden();
        $this->actingAs($owner)->get(route('payments.edit', $payment))->assertForbidden();
        $this->actingAs($owner)->put(route('payments.update', $payment), [
            'method' => 'card',
            'status' => 'paid',
        ])->assertForbidden();

        $this->actingAs($admin)->get(route('payments.show', $payment))
            ->assertOk()
            ->assertViewIs('payments.show');

        $this->actingAs($admin)->get(route('payments.edit', $payment))
            ->assertOk()
            ->assertViewIs('payments.edit');

        $this->actingAs($admin)->put(route('payments.update', $payment), [
            'method' => 'card',
            'status' => 'paid',
            'provider_reference' => 'PAY-12345',
        ])->assertRedirect(route('payments.show', $payment));

        $this->assertSame('paid', $payment->fresh()->status);

        $this->actingAs($admin)->delete(route('payments.destroy', $payment))
            ->assertRedirect(route('payments.index'));

        $this->assertModelMissing($payment);
    }
}
