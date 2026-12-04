<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Group;
use App\Models\TeacherProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_fetch_courses_with_relations(): void
    {
        $group = Group::factory()->create([
            'name' => 'KN-42',
        ]);

        $course = Course::factory()->create([
            'title' => 'Web Programming',
        ]);

        $course->groups()->attach($group->id);

        $response = $this->getJson('/courses');

        $response->assertStatus(200)
            ->assertJsonFragment(['title' => 'Web Programming'])
            ->assertJsonFragment(['name' => 'KN-42']);
    }

    public function test_can_create_course_with_groups_in_database(): void
    {
        $teacher = TeacherProfile::factory()->create();
        $groups = Group::factory()->count(2)->create();

        $payload = [
            'title' => 'PHP and Laravel',
            'description' => 'Web development',
            'teacher_id' => $teacher->id,
            'semester' => 7,
            'groups' => $groups->pluck('id')->toArray(),
        ];

        $response = $this->withHeaders([
            'X-User-Role' => 'teacher',
        ])->postJson('/courses', $payload);

        $response->assertStatus(201);

        $this->assertDatabaseHas('courses', [
            'title' => 'PHP and Laravel',
            'teacher_id' => $teacher->id,
        ]);

        $courseId = $response->json('data.id');

        foreach ($groups as $group) {
            $this->assertDatabaseHas('course_group', [
                'course_id' => $courseId,
                'group_id' => $group->id,
            ]);
        }
    }
}
