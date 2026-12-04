<?php

namespace Database\Factories;

use App\Models\Grade;
use App\Models\Submission;
use App\Models\TeacherProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Grade>
 */
class GradeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'submission_id' => Submission::factory(),
            'teacher_id' => TeacherProfile::factory(),
            'score' => fake()->numberBetween(0, 100),
            'comment' => fake()->sentence(),
            'graded_at' => now(),
        ];
    }
}
