<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AssignmentApiSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_cannot_create_assignment(): void
    {
        $response = $this->postJson('/api/v1/assignments', [
            'title' => 'Test Assignment',
        ]);

        $response->assertStatus(401);
    }

    public function test_user_cannot_delete_another_users_assignment(): void
    {
        $owner = User::factory()->create([
            'role' => 'teacher',
        ]);

        $intruder = User::factory()->create([
            'role' => 'teacher',
        ]);

        $ownerProfile = TeacherProfile::factory()->create([
            'user_id' => $owner->id,
        ]);

        TeacherProfile::factory()->create([
            'user_id' => $intruder->id,
        ]);

        $course = Course::factory()->create([
            'teacher_id' => $ownerProfile->id,
        ]);

        $assignment = Assignment::factory()->create([
            'course_id' => $course->id,
        ]);

        Sanctum::actingAs($intruder);

        $response = $this->deleteJson(
            "/api/v1/assignments/{$assignment->id}"
        );

        $response->assertStatus(403);

        $this->assertDatabaseHas('assignments', [
            'id' => $assignment->id,
        ]);
    }

    public function test_guest_is_redirected_to_login_when_accessing_create_page(): void
    {
        $response = $this->get('/assignments/create');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_cannot_edit_another_users_assignment_via_web(): void
    {
        $owner = User::factory()->create([
            'role' => 'teacher',
        ]);

        $intruder = User::factory()->create([
            'role' => 'teacher',
        ]);

        $ownerProfile = TeacherProfile::factory()->create([
            'user_id' => $owner->id,
        ]);

        TeacherProfile::factory()->create([
            'user_id' => $intruder->id,
        ]);

        $course = Course::factory()->create([
            'teacher_id' => $ownerProfile->id,
        ]);

        $assignment = Assignment::factory()->create([
            'course_id' => $course->id,
        ]);

        $response = $this->actingAs($intruder)
            ->get("/assignments/{$assignment->id}/edit");

        $response->assertStatus(403);
    }
}
