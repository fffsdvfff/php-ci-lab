<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(): JsonResponse
    {
        $courses = Course::with(['teacher.user', 'groups'])
            ->paginate(15);

        return response()->json([
            'status' => 'success',
            'data' => $courses,
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'min:2', 'max:255'],
            'description' => ['nullable', 'string'],
            'teacher_id' => ['required', 'integer', 'exists:teachers,id'],
            'semester' => ['required', 'integer', 'min:1', 'max:8'],
            'groups' => ['required', 'array'],
            'groups.*' => ['integer', 'exists:groups,id'],
        ]);

        $groups = $validated['groups'];
        unset($validated['groups']);

        $course = Course::create($validated);
        $course->groups()->sync($groups);

        $course->load(['teacher.user', 'groups']);

        return response()->json([
            'status' => 'created',
            'data' => $course,
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $course = Course::with([
            'teacher.user', 'groups', 'assignments',
        ])->findOrFail((int) $id);

        return response()->json([
            'status' => 'success',
            'data' => $course,
        ], 200);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $course = Course::findOrFail((int) $id);

        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'min:2', 'max:255'],
            'description' => ['nullable', 'string'],
            'teacher_id' => ['sometimes', 'required', 'integer', 'exists:teachers,id'],
            'semester' => ['sometimes', 'required', 'integer', 'min:1', 'max:8'],
            'groups' => ['sometimes', 'array'],
            'groups.*' => ['integer', 'exists:groups,id'],
        ]);

        if (isset($validated['groups'])) {
            $course->groups()->sync($validated['groups']);
            unset($validated['groups']);
        }

        $course->update($validated);
        $course->load(['teacher.user', 'groups']);

        return response()->json([
            'status' => 'updated',
            'data' => $course,
        ], 200);
    }

    public function destroy(string $id): JsonResponse
    {
        $course = Course::findOrFail((int) $id);
        $course->delete();

        return response()->json([
            'status' => 'deleted',
        ], 200);
    }
}
