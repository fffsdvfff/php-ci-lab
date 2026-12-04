<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    private array $assignments = [
        [
            'id' => 1,
            'title' => 'Лабораторна робота №1',
            'courseId' => 1,
            'groupId' => 42,
            'typeId' => 1,
        ],
        [
            'id' => 2,
            'title' => 'Практична робота №2',
            'courseId' => 2,
            'groupId' => 42,
            'typeId' => 2,
        ],
        [
            'id' => 3,
            'title' => 'Контрольна робота №1',
            'courseId' => 3,
            'groupId' => 43,
            'typeId' => 3,
        ],
    ];

    public function index(Request $request): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $this->assignments,
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'min:2', 'max:255'],
            'courseId' => ['required', 'integer', 'min:1'],
            'groupId' => ['required', 'integer', 'min:1'],
            'typeId' => ['required', 'integer', 'min:1'],
        ]);

        $newAssignment = [
            'id' => count($this->assignments) + 1,
            'title' => $validated['title'],
            'courseId' => (int) $validated['courseId'],
            'groupId' => (int) $validated['groupId'],
            'typeId' => (int) $validated['typeId'],
        ];

        $this->assignments[] = $newAssignment;

        return response()->json([
            'status' => 'created',
            'data' => $newAssignment,
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $assignmentId = (int) $id;

        foreach ($this->assignments as $assignment) {
            if ($assignment['id'] === $assignmentId) {
                return response()->json([
                    'status' => 'success',
                    'data' => $assignment,
                ], 200);
            }
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Навчальне завдання не знайдено.',
        ], 404);
    }
}
