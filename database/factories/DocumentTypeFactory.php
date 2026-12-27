<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class DocumentTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'slug' => fake()->slug(),
            'description' => fake()->text(),
            'translations' => '{}',
            'fee' => fake()->randomFloat(2, 0, 99999999.99),
            'is_active' => fake()->boolean(),
        ];
    }
}
