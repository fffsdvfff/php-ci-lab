<?php

namespace Database\Factories;

use App\Models\Group;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Group>
 */
class GroupFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->bothify('KN-##'),
            'study_year' => fake()->numberBetween(1, 4),
            'specialty' => 'Computer Science',
            'admission_year' => fake()->numberBetween(2023, 2026),
        ];
    }
}
