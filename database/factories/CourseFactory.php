<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\TeacherProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'teacher_id' => TeacherProfile::factory(),
            'title' => fake()->words(3, true),
            'description' => fake()->sentence(),
            'semester' => fake()->numberBetween(1, 8),
        ];
    }
}
