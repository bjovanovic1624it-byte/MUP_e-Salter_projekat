<?php

namespace Database\Factories;

use App\Models\DocumentType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ApplicationRequestFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'document_type_id' => DocumentType::factory(),
            'request_number' => 'MUP-' . now()->format('Y') . '-' . strtoupper(Str::random(8)),
            'identity_method' => 'password_otp',
            'locale' => 'sr',
            'status' => 'submitted',
            'applicant_data' => [],
            'fee_amount' => fake()->randomFloat(2, 400, 5000),
            'submitted_at' => now(),
            'physical_visit_required' => false,
        ];
    }
}
