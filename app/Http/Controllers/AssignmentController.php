<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Assignment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $assignments = Assignment::query()
            ->with(['course', 'group', 'type'])
            ->paginate(15);

        return response()->json([
            'status' => 'success',
            'data' => $assignments,
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'min:2', 'max:255'],
            'course_id' => ['required', 'integer', 'exists:courses,id'],
            'group_id' => ['required', 'integer', 'exists:groups,id'],
            'type_id' => ['required', 'integer', 'exists:assignment_types,id'],
            'description' => ['required', 'string'],
            'deadline' => ['required', 'date'],
        ]);

        $assignment = Assignment::create($validated);

        $assignment->load(['course', 'group', 'type']);

        return response()->json([
            'status' => 'created',
            'data' => $assignment,
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $assignment = Assignment::with([
            'course', 'group', 'type',
        ])->findOrFail((int) $id);

        return response()->json([
            'status' => 'success',
            'data' => $assignment,
        ], 200);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $assignment = Assignment::findOrFail((int) $id);

        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'min:2', 'max:255'],
            'course_id' => ['sometimes', 'required', 'integer', 'exists:courses,id'],
            'group_id' => ['sometimes', 'required', 'integer', 'exists:groups,id'],
            'type_id' => ['sometimes', 'required', 'integer', 'exists:assignment_types,id'],
            'description' => ['sometimes', 'required', 'string'],
            'deadline' => ['sometimes', 'required', 'date'],
        ]);

        $assignment->update($validated);
        $assignment->load(['course', 'group', 'type']);

        return response()->json([
            'status' => 'updated',
            'data' => $assignment,
        ], 200);
    }

    public function destroy(string $id): JsonResponse
    {
        $assignment = Assignment::findOrFail((int) $id);
        $assignment->delete();

        return response()->json([
            'status' => 'deleted',
        ], 200);
    }
}
