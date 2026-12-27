<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\ApplicationRequest;
use App\Models\Appointment;
use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class PaymentControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function index_and_create_display_views(): void
    {
        $this->get(route('payments.index'))
            ->assertOk()
            ->assertViewIs('payments.index');

        $this->get(route('payments.create'))
            ->assertOk()
            ->assertViewIs('payments.create');
    }

    #[Test]
    public function store_marks_request_paid_and_redirects(): void
    {
        $applicationRequest = ApplicationRequest::factory()->create(['fee_amount' => 3600.00]);
        Appointment::factory()->create(['application_request_id' => $applicationRequest->id]);

        $response = $this->post(route('payments.store'), [
            'application_request_id' => $applicationRequest->id,
            'reference_number' => '97-261220-00001',
            'amount' => 3600.00,
            'method' => 'card',
        ]);

        $this->assertDatabaseHas('payments', [
            'application_request_id' => $applicationRequest->id,
            'status' => 'paid',
        ]);
        $this->assertSame('paid', $applicationRequest->fresh()->status);
        $response->assertRedirect(route('application-requests.show', $applicationRequest->id));
    }

    #[Test]
    public function show_edit_update_and_destroy_work(): void
    {
        $payment = Payment::factory()->create(['status' => 'pending', 'method' => 'slip']);

        $this->get(route('payments.show', $payment))
            ->assertOk()
            ->assertViewIs('payments.show');

        $this->get(route('payments.edit', $payment))
            ->assertOk()
            ->assertViewIs('payments.edit');

        $this->put(route('payments.update', $payment), [
            'method' => 'card',
            'status' => 'paid',
            'provider_reference' => 'PAY-12345',
        ])->assertRedirect(route('payments.show', $payment));

        $this->assertSame('paid', $payment->fresh()->status);

        $this->delete(route('payments.destroy', $payment))
            ->assertRedirect(route('payments.index'));

        $this->assertModelMissing($payment);
    }
}
