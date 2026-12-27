<?php

namespace Database\Factories;

use App\Models\ApplicationRequest;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'application_request_id' => ApplicationRequest::factory(),
            'reference_number' => fake()->regexify('[A-Za-z0-9]{60}'),
            'amount' => fake()->randomFloat(2, 0, 99999999.99),
            'method' => fake()->regexify('[A-Za-z0-9]{30}'),
            'status' => fake()->regexify('[A-Za-z0-9]{30}'),
            'provider_reference' => fake()->regexify('[A-Za-z0-9]{150}'),
            'paid_at' => fake()->dateTime(),
        ];
    }
}
