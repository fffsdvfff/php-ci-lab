<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Submission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SubmissionController extends Controller
{
    public function index(): JsonResponse
    {
        $submissions = Submission::with([
            'assignment', 'student.user', 'grade',
        ])->paginate(15);

        return response()->json([
            'status' => 'success',
            'data' => $submissions,
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'assignment_id' => ['required', 'integer', 'exists:assignments,id'],
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'result' => ['required', 'string'],
        ]);

        $validated['status'] = 'submitted';
        $validated['submitted_at'] = now();

        $submission = Submission::create($validated);

        $submission->load(['assignment', 'student.user']);

        return response()->json([
            'status' => 'created',
            'data' => $submission,
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $submission = Submission::with([
            'assignment', 'student.user', 'grade',
        ])->findOrFail((int) $id);

        return response()->json([
            'status' => 'success',
            'data' => $submission,
        ], 200);
    }

    public function resubmit(Request $request, string $id): JsonResponse
    {
        $submission = Submission::findOrFail((int) $id);

        $validated = $request->validate([
            'result' => ['required', 'string'],
        ]);

        $submission->update([
            'result' => $validated['result'],
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        return response()->json([
            'status' => 'updated',
            'data' => $submission,
        ], 200);
    }

    public function grade(Request $request, string $id): JsonResponse
    {
        $submission = Submission::findOrFail((int) $id);

        $validated = $request->validate([
            'teacher_id' => ['required', 'integer', 'exists:teachers,id'],
            'score' => ['required', 'integer', 'min:0', 'max:100'],
            'comment' => ['nullable', 'string'],
        ]);

        $validated['graded_at'] = now();

        $submission->grade()->updateOrCreate([], $validated);
        $submission->update(['status' => 'graded']);

        return response()->json([
            'status' => 'graded',
            'data' => $submission->load('grade'),
        ], 200);
    }

    public function returnForRevision(string $id): JsonResponse
    {
        $submission = Submission::findOrFail((int) $id);

        $submission->update([
            'status' => 'revision',
        ]);

        return response()->json([
            'status' => 'revision',
            'data' => $submission,
        ], 200);
    }
}
