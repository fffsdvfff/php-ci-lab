<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AssignmentType;
use App\Models\Course;
use App\Models\Group;
use App\Models\Submission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AssignmentController extends Controller
{
    public function index(Request $request): View
    {
        $assignments = Assignment::query()
            ->with(['course', 'group', 'type'])
            ->orderBy('id', 'desc')
            ->paginate(15);

        return view('assignments.index', compact('assignments'));
    }

    public function create(): View
    {
        $courses = Course::orderBy('title')->get();
        $groups = Group::orderBy('name')->get();
        $types = AssignmentType::orderBy('name')->get();

        return view('assignments.create', compact(
            'courses', 'groups', 'types'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'min:2', 'max:255'],
            'course_id' => ['required', 'integer', 'exists:courses,id'],
            'group_id' => ['required', 'integer', 'exists:groups,id'],
            'type_id' => ['required', 'integer', 'exists:assignment_types,id'],
            'description' => ['required', 'string'],
            'deadline' => ['required', 'date'],
        ]);

        Assignment::create($validated);

        return redirect()->route('assignments.index')
            ->with('success', 'Завдання успішно створено!');
    }

    public function show(string $id): View
    {
        $assignment = Assignment::with([
            'course', 'group', 'type',
        ])->findOrFail((int) $id);

        return view('assignments.show', compact('assignment'));
    }

    public function edit(string $id): View
    {
        $assignment = Assignment::findOrFail((int) $id);

        $courses = Course::orderBy('title')->get();
        $groups = Group::orderBy('name')->get();
        $types = AssignmentType::orderBy('name')->get();

        return view('assignments.edit', compact(
            'assignment', 'courses', 'groups', 'types'
        ));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $assignment = Assignment::findOrFail((int) $id);

        $validated = $request->validate([
            'title' => ['required', 'string', 'min:2', 'max:255'],
            'course_id' => ['required', 'integer', 'exists:courses,id'],
            'group_id' => ['required', 'integer', 'exists:groups,id'],
            'type_id' => ['required', 'integer', 'exists:assignment_types,id'],
            'description' => ['required', 'string'],
            'deadline' => ['required', 'date'],
        ]);

        $assignment->update($validated);

        return redirect()->route('assignments.index')
            ->with('success', 'Завдання успішно оновлено!');
    }

    public function destroy(string $id): RedirectResponse
    {
        $assignment = Assignment::findOrFail((int) $id);

        if (Submission::where('assignment_id', $assignment->id)->exists()) {
            return redirect()->route('assignments.index')
                ->withErrors([
                    'delete' => 'Неможливо видалити завдання, до якого вже подано роботи студентів.',
                ]);
        }

        $assignment->delete();

        return redirect()->route('assignments.index')
            ->with('success', 'Завдання успішно видалено!');
    }
}
