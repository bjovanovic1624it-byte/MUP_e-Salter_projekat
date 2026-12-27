<?php

namespace Database\Factories;

use App\Models\DocumentType;
use Illuminate\Database\Eloquent\Factories\Factory;

class RequiredDocumentFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'document_type_id' => DocumentType::factory(),
            'name' => fake()->name(),
            'description' => fake()->text(),
            'is_required' => fake()->boolean(),
        ];
    }
}
