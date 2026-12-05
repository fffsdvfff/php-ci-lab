<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Assignment\StoreAssignmentRequest;
use App\Http\Requests\Assignment\UpdateAssignmentRequest;
use App\Models\Assignment;
use App\Models\AssignmentType;
use App\Models\Course;
use App\Models\Group;
use App\Services\AssignmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AssignmentController extends Controller
{
    public function __construct(
        private readonly AssignmentService $assignmentService
    ) {}

    public function index(): View
    {
        $this->authorize('viewAny', Assignment::class);

        $assignments = $this->assignmentService->getPaginatedList();

        return view('assignments.index', compact('assignments'));
    }

    public function create(): View
    {
        $this->authorize('create', Assignment::class);

        $courses = Course::where('teacher_id', auth()->user()->teacher->id)
            ->orderBy('title')->get();

        $groups = Group::orderBy('name')->get();
        $types = AssignmentType::orderBy('name')->get();

        return view('assignments.create', compact(
            'courses', 'groups', 'types'
        ));
    }

    public function store(StoreAssignmentRequest $request): RedirectResponse
    {
        $this->authorize('create', Assignment::class);

        $data = $request->validated();

        $course = Course::findOrFail($data['course_id']);

        $this->authorize('update', $course);

        $this->assignmentService->createAssignment($data);

        return redirect()->route('assignments.index')
            ->with('success', 'Завдання успішно створено!');
    }

    public function show(Assignment $assignment): View
    {
        $this->authorize('view', $assignment);

        $assignment->load(['course.teacher', 'group', 'type']);

        return view('assignments.show', compact('assignment'));
    }

    public function edit(Assignment $assignment): View
    {
        $this->authorize('update', $assignment);

        $courses = Course::where('teacher_id', auth()->user()->teacher->id)
            ->orderBy('title')->get();

        $groups = Group::orderBy('name')->get();
        $types = AssignmentType::orderBy('name')->get();

        return view('assignments.edit', compact(
            'assignment', 'courses', 'groups', 'types'
        ));
    }

    public function update(
        UpdateAssignmentRequest $request,
        Assignment $assignment
    ): RedirectResponse {
        $this->authorize('update', $assignment);

        $data = $request->validated();

        $course = Course::findOrFail($data['course_id']);

        $this->authorize('update', $course);

        $this->assignmentService->updateAssignment($assignment, $data);

        return redirect()->route('assignments.index')
            ->with('success', 'Завдання успішно оновлено!');
    }

    public function destroy(Assignment $assignment): RedirectResponse
    {
        $this->authorize('delete', $assignment);

        if (! $this->assignmentService->deleteAssignment($assignment)) {
            return redirect()->route('assignments.index')
                ->withErrors([
                    'delete' => 'Неможливо видалити завдання, до якого вже подано роботи студентів.',
                ]);
        }

        return redirect()->route('assignments.index')
            ->with('success', 'Завдання успішно видалено!');
    }
}
