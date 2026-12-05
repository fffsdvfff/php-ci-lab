<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Course;
use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_page_displays_courses(): void
    {
        $teacher = User::factory()->create([
            'role' => 'teacher',
        ]);

        $teacherProfile = TeacherProfile::factory()->create([
            'user_id' => $teacher->id,
        ]);

        Course::factory()->create([
            'title' => 'Machine Learning',
            'teacher_id' => $teacherProfile->id,
        ]);

        $response = $this->actingAs($teacher)
            ->get('/courses');

        $response->assertStatus(200)
            ->assertViewIs('courses.index')
            ->assertSee('Machine Learning')
            ->assertSee('Додати курс');
    }

    public function test_create_form_is_displayed(): void
    {
        $teacher = User::factory()->create([
            'role' => 'teacher',
        ]);

        TeacherProfile::factory()->create([
            'user_id' => $teacher->id,
        ]);

        $response = $this->actingAs($teacher)
            ->get('/courses/create');

        $response->assertStatus(200)
            ->assertViewIs('courses.create')
            ->assertSee('Створення нового курсу');
    }

    public function test_create_form_validates_input(): void
    {
        $teacher = User::factory()->create([
            'role' => 'teacher',
        ]);

        TeacherProfile::factory()->create([
            'user_id' => $teacher->id,
        ]);

        $response = $this->actingAs($teacher)
            ->from('/courses/create')
            ->post('/courses', [
                'title' => '',
                'semester' => 10,
            ]);

        $response->assertRedirect('/courses/create')
            ->assertSessionHasErrors([
                'title',
                'semester',
                'groups',
            ]);
    }
}
