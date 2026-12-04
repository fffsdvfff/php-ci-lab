<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\AssignmentType;
use App\Models\Course;
use App\Models\Group;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssignmentAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_request_without_role_header_is_blocked_by_middleware(): void
    {
        $response = $this->postJson('/assignments', [
            'title' => 'Test assignment',
        ]);

        $response->assertStatus(403);
    }

    public function test_request_with_valid_role_passes_middleware(): void
    {
        $course = Course::factory()->create();
        $group = Group::factory()->create();
        $type = AssignmentType::factory()->create();

        $course->groups()->attach($group->id);

        $response = $this->withHeaders([
            'X-User-Role' => 'teacher',
        ])->postJson('/assignments', [
            'title' => 'Test assignment',
            'course_id' => $course->id,
            'group_id' => $group->id,
            'type_id' => $type->id,
            'description' => 'Test description',
            'deadline' => '2027-01-15 12:00:00',
        ]);

        $response->assertStatus(201);

        $response->assertHeader('X-Security-Policy', 'Enforced');
    }
}
