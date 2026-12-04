<?php

namespace Database\Factories;

use App\Models\Assignment;
use App\Models\StudentProfile;
use App\Models\Submission;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Submission>
 */
class SubmissionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'assignment_id' => Assignment::factory(),
            'student_id' => StudentProfile::factory(),
            'result' => fake()->paragraph(),
            'status' => 'submitted',
            'submitted_at' => fake()->dateTimeBetween('-1 month', 'now'),
        ];
    }
}
