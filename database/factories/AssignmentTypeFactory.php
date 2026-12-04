<?php

namespace Database\Factories;

use App\Models\AssignmentType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AssignmentType>
 */
class AssignmentTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(2, true),
            'description' => fake()->sentence(),
            'active' => true,
            'sort_order' => fake()->numberBetween(1, 10),
        ];
    }
}
