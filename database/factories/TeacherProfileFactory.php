<?php

namespace Database\Factories;

use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TeacherProfile>
 */
class TeacherProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state(['role' => 'teacher']),
            'teacher_number' => fake()->unique()->bothify('T-####'),
            'department' => 'Computer Science',
            'office' => fake()->bothify('Room ###'),
            'employment_date' => fake()->date(),
            'active' => true,
        ];
    }
}
