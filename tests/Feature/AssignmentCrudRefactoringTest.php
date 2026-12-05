<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Jobs\SendAssignmentCreatedNotificationJob;
use App\Models\Assignment;
use App\Models\AssignmentType;
use App\Models\Course;
use App\Models\Group;
use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AssignmentCrudRefactoringTest extends TestCase
{
    use RefreshDatabase;

    public function test_web_and_api_create_assignments_with_identical_data(): void
    {
        Queue::fake();

        $user = User::factory()->create([
            'role' => 'teacher',
        ]);

        $teacher = TeacherProfile::factory()->create([
            'user_id' => $user->id,
        ]);

        $course = Course::factory()->create([
            'teacher_id' => $teacher->id,
        ]);

        $group = Group::factory()->create();
        $type = AssignmentType::factory()->create();

        $course->groups()->attach($group->id);

        $payload = [
            'title' => 'Laravel Architecture',
            'description' => 'Service Layer and DRY',
            'course_id' => $course->id,
            'group_id' => $group->id,
            'type_id' => $type->id,
            'deadline' => '2027-01-15 12:00:00',
        ];

        // Створення через Web
        $this->actingAs($user)
            ->post('/assignments', $payload)
            ->assertRedirect(route('assignments.index'));

        $webAssignment = Assignment::firstOrFail();

        // Створення через REST API
        Sanctum::actingAs($user);

        $this->postJson('/api/v1/assignments', $payload)
            ->assertStatus(201)
            ->assertJsonPath('data.title', $payload['title']);

        $apiAssignment = Assignment::latest('id')->firstOrFail();

        $this->assertDatabaseCount('assignments', 2);

        foreach (array_keys($payload) as $field) {
            $this->assertSame(
                $webAssignment->getRawOriginal($field),
                $apiAssignment->getRawOriginal($field)
            );
        }

        Queue::assertPushed(
            SendAssignmentCreatedNotificationJob::class,
            2
        );
    }

    public function test_course_is_created_with_group_relationships(): void
    {
        $user = User::factory()->create([
            'role' => 'teacher',
        ]);

        $teacher = TeacherProfile::factory()->create([
            'user_id' => $user->id,
        ]);

        $groups = Group::factory()->count(2)->create();

        $this->actingAs($user)
            ->post('/courses', [
                'title' => 'Clean Architecture',
                'description' => 'Laravel Service Layer',
                'semester' => 7,
                'groups' => $groups->pluck('id')->toArray(),
            ])
            ->assertRedirect(route('courses.index'));

        $course = Course::where(
            'title',
            'Clean Architecture'
        )->firstOrFail();

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'teacher_id' => $teacher->id,
        ]);

        $this->assertDatabaseCount('course_group', 2);

        foreach ($groups as $group) {
            $this->assertDatabaseHas('course_group', [
                'course_id' => $course->id,
                'group_id' => $group->id,
            ]);
        }
    }
}
