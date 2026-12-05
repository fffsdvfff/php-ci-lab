<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\AssignmentType;
use App\Models\Course;
use App\Models\Group;
use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssignmentAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->post('/assignments', [
            'title' => 'Test assignment',
        ]);

        $response->assertRedirect(route('login'));
    }

    public function test_student_is_blocked_by_middleware(): void
    {
        $student = User::factory()->create([
            'role' => 'student',
        ]);

        $response = $this->actingAs($student)
            ->post('/assignments', [
                'title' => 'Test assignment',
            ]);

        $response->assertStatus(403);
    }

    public function test_teacher_can_create_assignment(): void
    {
        $teacher = User::factory()->create([
            'role' => 'teacher',
        ]);

        $teacherProfile = TeacherProfile::factory()->create([
            'user_id' => $teacher->id,
        ]);

        $course = Course::factory()->create([
            'teacher_id' => $teacherProfile->id,
        ]);

        $group = Group::factory()->create();
        $type = AssignmentType::factory()->create();

        $course->groups()->attach($group->id);

        $response = $this->actingAs($teacher)
            ->post('/assignments', [
                'title' => 'Test assignment',
                'course_id' => $course->id,
                'group_id' => $group->id,
                'type_id' => $type->id,
                'description' => 'Test description',
                'deadline' => '2027-01-15 12:00:00',
            ]);

        $response->assertRedirect(route('assignments.index'));

        $response->assertSessionHas(
            'success',
            'Завдання успішно створено!'
        );

        $response->assertHeader('X-Security-Policy', 'Enforced');

        $this->assertDatabaseHas('assignments', [
            'title' => 'Test assignment',
            'course_id' => $course->id,
            'group_id' => $group->id,
        ]);
    }
}
