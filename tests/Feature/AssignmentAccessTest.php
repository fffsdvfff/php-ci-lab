<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

class AssignmentAccessTest extends TestCase
{
    public function test_request_without_role_header_is_blocked_by_middleware(): void
    {
        $response = $this->postJson('/assignments', [
            'title' => 'Лабораторна робота №5',
            'courseId' => 1,
            'groupId' => 42,
            'typeId' => 1,
        ]);

        $response->assertStatus(403)
            ->assertJson([
                'status' => 'access_denied',
            ]);
    }

    public function test_request_with_valid_role_passes_middleware(): void
    {
        $response = $this->withHeaders([
            'X-User-Role' => 'teacher',
        ])->postJson('/assignments', [
            'title' => 'Лабораторна робота №5',
            'courseId' => 1,
            'groupId' => 42,
            'typeId' => 1,
        ]);

        $response->assertStatus(201);

        $response->assertHeader('X-Security-Policy', 'Enforced');
    }
}
