<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Submission\GradeSubmissionRequest;
use App\Http\Requests\Submission\ResubmitSubmissionRequest;
use App\Http\Requests\Submission\StoreSubmissionRequest;
use App\Models\Assignment;
use App\Models\Submission;
use App\Services\SubmissionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SubmissionController extends Controller
{
    public function __construct(
        private readonly SubmissionService $submissionService
    ) {}

    public function index(): View
    {
        $this->authorize('viewAny', Submission::class);

        $submissions = $this->submissionService
            ->getPaginatedList(auth()->user());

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

    public function store(StoreSubmissionRequest $request): RedirectResponse
    {
        $this->authorize('create', Submission::class);

        $data = $request->validated();

        $student = $request->user()->student;
        $assignment = Assignment::findOrFail($data['assignment_id']);

        abort_unless(
            $assignment->group_id === $student->group_id,
            403
        );

        $this->submissionService->createSubmission(
            $data,
            $request->user()
        );

        return redirect()->route('submissions.index')
            ->with('success', 'Роботу успішно подано!');
    }

    public function show(Submission $submission): View
    {
        $this->authorize('view', $submission);

        $submission->load([
            'assignment.course.teacher',
            'student.user',
            'grade',
        ]);

        return view('submissions.show', compact('submission'));
    }

    public function edit(Submission $submission): View
    {
        $this->authorize('update', $submission);

        $submission->load([
            'assignment',
            'student.user',
        ]);

        return view('submissions.edit', compact('submission'));
    }

    public function resubmit(
        ResubmitSubmissionRequest $request,
        Submission $submission
    ): RedirectResponse {
        $this->authorize('update', $submission);

        $this->submissionService->resubmit(
            $submission,
            $request->validated()
        );

        return redirect()->route('submissions.index')
            ->with('success', 'Роботу успішно оновлено!');
    }

    public function grade(
        GradeSubmissionRequest $request,
        Submission $submission
    ): RedirectResponse {
        $this->authorize('grade', $submission);

        abort_unless($request->user()->teacher, 403);

        $this->submissionService->gradeSubmission(
            $submission,
            $request->validated(),
            $request->user()
        );

        return redirect()->route('submissions.show', $submission)
            ->with('success', 'Оцінку успішно збережено!');
    }

    public function returnForRevision(
        Submission $submission
    ): RedirectResponse {
        $this->authorize('returnForRevision', $submission);

        $this->submissionService->returnForRevision($submission);

        return redirect()->route('submissions.show', $submission)
            ->with('success', 'Роботу повернено на доопрацювання!');
    }

    public function destroy(Submission $submission): RedirectResponse
    {
        $this->authorize('delete', $submission);

        $this->submissionService->deleteSubmission($submission);

        return redirect()->route('submissions.index')
            ->with('success', 'Роботу успішно видалено!');
    }
}
