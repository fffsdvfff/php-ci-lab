<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SubmissionController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Submission::class);

        $user = auth()->user();

        $query = Submission::with([
            'assignment.course.teacher',
            'student.user',
            'grade',
        ]);

        if ($user->role === 'student') {
            $query->where('student_id', $user->student->id);
        } elseif ($user->role === 'teacher') {
            $query->whereHas('assignment.course', function ($query) use ($user) {
                $query->where('teacher_id', $user->teacher->id);
            });
        }

        $submissions = $query->orderBy('id', 'desc')->paginate(15);

        return view('submissions.index', compact('submissions'));
    }

    public function create(): View
    {
        $this->authorize('create', Submission::class);

        $student = auth()->user()->student;

        $assignments = Assignment::where('group_id', $student->group_id)
            ->orderBy('title')
            ->get();

        return view('submissions.create', compact('assignments'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Submission::class);

        $validated = $request->validate([
            'assignment_id' => ['required', 'integer', 'exists:assignments,id'],
            'result' => ['required', 'string'],
        ]);

        $student = $request->user()->student;
        $assignment = Assignment::findOrFail($validated['assignment_id']);

        abort_unless(
            $assignment->group_id === $student->group_id,
            403
        );

        $validated['student_id'] = $student->id;
        $validated['status'] = 'submitted';
        $validated['submitted_at'] = now();

        Submission::create($validated);

        return redirect()->route('submissions.index')
            ->with('success', 'Роботу успішно подано!');
    }

    public function show(string $id): View
    {
        $submission = Submission::with([
            'assignment.course.teacher',
            'student.user',
            'grade',
        ])->findOrFail((int) $id);

        $this->authorize('view', $submission);

        return view('submissions.show', compact('submission'));
    }

    public function edit(string $id): View
    {
        $submission = Submission::with([
            'assignment',
            'student.user',
        ])->findOrFail((int) $id);

        $this->authorize('update', $submission);

        return view('submissions.edit', compact('submission'));
    }

    public function resubmit(Request $request, string $id): RedirectResponse
    {
        $submission = Submission::findOrFail((int) $id);

        $this->authorize('update', $submission);

        $validated = $request->validate([
            'result' => ['required', 'string'],
        ]);

        $submission->update([
            'result' => $validated['result'],
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        return redirect()->route('submissions.index')
            ->with('success', 'Роботу успішно оновлено!');
    }

    public function grade(Request $request, string $id): RedirectResponse
    {
        $submission = Submission::findOrFail((int) $id);

        $this->authorize('grade', $submission);

        $validated = $request->validate([
            'score' => ['required', 'integer', 'min:0', 'max:100'],
            'comment' => ['nullable', 'string'],
        ]);

        $teacher = $request->user()->teacher;

        abort_unless($teacher, 403);

        $validated['teacher_id'] = $teacher->id;
        $validated['graded_at'] = now();

        DB::transaction(function () use ($submission, $validated) {
            $submission->grade()->updateOrCreate([], $validated);
            $submission->update(['status' => 'graded']);
        });

        return redirect()->route('submissions.show', $submission->id)
            ->with('success', 'Оцінку успішно збережено!');
    }

    public function returnForRevision(string $id): RedirectResponse
    {
        $submission = Submission::findOrFail((int) $id);

        $this->authorize('returnForRevision', $submission);

        $submission->update([
            'status' => 'revision',
        ]);

        return redirect()->route('submissions.show', $submission->id)
            ->with('success', 'Роботу повернено на доопрацювання!');
    }

    public function destroy(string $id): RedirectResponse
    {
        $submission = Submission::findOrFail((int) $id);

        $this->authorize('delete', $submission);

        DB::transaction(function () use ($submission) {
            $submission->grade()->delete();
            $submission->delete();
        });

        return redirect()->route('submissions.index')
            ->with('success', 'Роботу успішно видалено!');
    }
}
