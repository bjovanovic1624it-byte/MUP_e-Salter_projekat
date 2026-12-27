<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class LoginOtpFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'code_hash' => fake()->regexify('[A-Za-z0-9]{255}'),
            'expires_at' => fake()->dateTime(),
            'consumed_at' => fake()->dateTime(),
            'attempts' => fake()->numberBetween(-10000, 10000),
        ];
    }
}
