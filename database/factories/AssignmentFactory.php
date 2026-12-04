<?php

namespace Database\Factories;

use App\Models\Assignment;
use App\Models\AssignmentType;
use App\Models\Course;
use App\Models\Group;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Assignment>
 */
class AssignmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'group_id' => Group::factory(),
            'type_id' => AssignmentType::factory(),
            'title' => fake()->words(3, true),
            'description' => fake()->paragraph(),
            'deadline' => fake()->dateTimeBetween('now', '+1 month'),
        ];
    }
}
