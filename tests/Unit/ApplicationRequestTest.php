<?php

namespace Tests\Unit;

use App\Models\ApplicationRequest;
use App\Models\DocumentType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class ApplicationRequestTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_generates_unique_request_number_for_each_new_application_request(): void
    {
        $user = User::factory()->create();
        $documentType = DocumentType::factory()->create();

        $first = ApplicationRequest::create([
            'user_id' => $user->id,
            'document_type_id' => $documentType->id,
            'identity_method' => 'password_otp',
            'locale' => 'sr',
            'status' => 'draft',
            'applicant_data' => ['full_name' => 'Dejan Žarković'],
            'fee_amount' => $documentType->fee,
        ]);

        $second = ApplicationRequest::create([
            'user_id' => $user->id,
            'document_type_id' => $documentType->id,
            'identity_method' => 'password_otp',
            'locale' => 'sr',
            'status' => 'draft',
            'applicant_data' => ['full_name' => 'Dejan Žarković'],
            'fee_amount' => $documentType->fee,
        ]);

        $this->assertNotEmpty($first->request_number);
        $this->assertNotEmpty($second->request_number);
        $this->assertMatchesRegularExpression('/^MUP-\d{4}-[A-Z0-9]{6}$/', $first->request_number);
        $this->assertMatchesRegularExpression('/^MUP-\d{4}-[A-Z0-9]{6}$/', $second->request_number);
        $this->assertNotSame($first->request_number, $second->request_number);
    }

    #[Test]
    public function it_allows_only_valid_status_transitions(): void
    {
        $draftRequest = ApplicationRequest::factory()->make(['status' => 'draft']);
        $submittedRequest = ApplicationRequest::factory()->make(['status' => 'submitted']);
        $scheduledRequest = ApplicationRequest::factory()->make(['status' => 'scheduled']);
        $completedRequest = ApplicationRequest::factory()->make(['status' => 'completed']);

        $this->assertTrue($draftRequest->canTransitionTo('submitted'));
        $this->assertTrue($submittedRequest->canTransitionTo('scheduled'));
        $this->assertTrue($submittedRequest->canTransitionTo('paid'));
        $this->assertTrue($scheduledRequest->canTransitionTo('paid'));

        $this->assertFalse($draftRequest->canTransitionTo('paid'));
        $this->assertFalse($draftRequest->canTransitionTo('scheduled'));
        $this->assertFalse($completedRequest->canTransitionTo('draft'));

        $persisted = ApplicationRequest::factory()->create([
            'status' => 'draft',
            'submitted_at' => null,
        ]);

        $this->expectException(InvalidArgumentException::class);
        try {
            $persisted->transitionTo('paid');
        } finally {
            $this->assertSame('draft', $persisted->fresh()->status);
        }
    }
}
