<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\StudentProfile;
use App\Models\Submission;
use App\Models\TeacherProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SubmissionController extends Controller
{
    public function index(): View
    {
        $submissions = Submission::with([
            'assignment', 'student.user', 'grade',
        ])->orderBy('id', 'desc')->paginate(15);

        return view('submissions.index', compact('submissions'));
    }

    public function create(): View
    {
        $assignments = Assignment::orderBy('title')->get();
        $students = StudentProfile::with('user')->get();

        return view('submissions.create', compact(
            'assignments', 'students'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'assignment_id' => ['required', 'integer', 'exists:assignments,id'],
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'result' => ['required', 'string'],
        ]);

        $validated['status'] = 'submitted';
        $validated['submitted_at'] = now();

        Submission::create($validated);

        return redirect()->route('submissions.index')
            ->with('success', 'Роботу успішно подано!');
    }

    public function show(string $id): View
    {
        $submission = Submission::with([
            'assignment', 'student.user', 'grade',
        ])->findOrFail((int) $id);

        $teachers = TeacherProfile::with('user')->get();

        return view('submissions.show', compact(
            'submission', 'teachers'
        ));
    }

    public function edit(string $id): View
    {
        $submission = Submission::with([
            'assignment', 'student.user',
        ])->findOrFail((int) $id);

        return view('submissions.edit', compact('submission'));
    }

    public function resubmit(Request $request, string $id): RedirectResponse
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

        return redirect()->route('submissions.index')
            ->with('success', 'Роботу успішно оновлено!');
    }

    public function grade(Request $request, string $id): RedirectResponse
    {
        $submission = Submission::findOrFail((int) $id);

        $validated = $request->validate([
            'score' => ['required', 'integer', 'min:0', 'max:100'],
            'comment' => ['nullable', 'string'],
        ]);

        $teacher = $request->user()->teacher;

        abort_unless($teacher, 403);

        $validated['teacher_id'] = $teacher->id;
        $validated['graded_at'] = now();

        $submission->grade()->updateOrCreate([], $validated);
        $submission->update(['status' => 'graded']);

        return redirect()->route('submissions.show', $submission->id)
            ->with('success', 'Оцінку успішно збережено!');
    }

    public function returnForRevision(string $id): RedirectResponse
    {
        $submission = Submission::findOrFail((int) $id);

        $submission->update([
            'status' => 'revision',
        ]);

        return redirect()->route('submissions.show', $submission->id)
            ->with('success', 'Роботу повернено на доопрацювання!');
    }

    public function destroy(string $id): RedirectResponse
    {
        $submission = Submission::findOrFail((int) $id);

        DB::transaction(function () use ($submission) {
            $submission->grade()->delete();
            $submission->delete();
        });

        return redirect()->route('submissions.index')
            ->with('success', 'Роботу успішно видалено!');
    }
}
