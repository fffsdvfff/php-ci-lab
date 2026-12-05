<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Course;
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

        Course::factory()->create([
            'title' => 'Machine Learning',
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

        $response = $this->actingAs($teacher)
            ->from('/courses/create')
            ->post('/courses', [
                'title' => '',
                'semester' => 10,
                'teacher_id' => '',
            ]);

        $response->assertRedirect('/courses/create')
            ->assertSessionHasErrors([
                'title',
                'semester',
                'teacher_id',
                'groups',
            ]);
    }
}
