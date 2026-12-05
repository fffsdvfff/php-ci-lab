<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Group;
use App\Models\TeacherProfile;
use App\Models\User;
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

        $response = $this->get('/courses');

        $response->assertStatus(200)
            ->assertViewIs('courses.index')
            ->assertSee('Web Programming')
            ->assertSee('KN-42');
    }

    public function test_can_create_course_with_groups_in_database(): void
    {
        $user = User::factory()->create([
            'role' => 'teacher',
        ]);

        $teacher = TeacherProfile::factory()->create([
            'user_id' => $user->id,
        ]);

        $groups = Group::factory()->count(2)->create();

        $payload = [
            'title' => 'PHP and Laravel',
            'description' => 'Web development',
            'semester' => 7,
            'groups' => $groups->pluck('id')->toArray(),
        ];

        $response = $this->actingAs($user)
            ->post('/courses', $payload);

        $response->assertRedirect(route('courses.index'));

        $response->assertSessionHas(
            'success',
            'Курс успішно створено!'
        );

        $this->assertDatabaseHas('courses', [
            'title' => 'PHP and Laravel',
            'teacher_id' => $teacher->id,
        ]);

        $course = Course::where('title', 'PHP and Laravel')
            ->firstOrFail();

        foreach ($groups as $group) {
            $this->assertDatabaseHas('course_group', [
                'course_id' => $course->id,
                'group_id' => $group->id,
            ]);
        }
    }
}
