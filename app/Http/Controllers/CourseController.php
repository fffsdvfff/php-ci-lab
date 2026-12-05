<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Group;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Course::class);

        $courses = Course::with(['teacher.user', 'groups'])
            ->orderBy('id', 'desc')
            ->paginate(15);

        return view('courses.index', compact('courses'));
    }

    public function create(): View
    {
        $this->authorize('create', Course::class);

        $groups = Group::orderBy('name')->get();

        return view('courses.create', compact('groups'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Course::class);

        $validated = $request->validate([
            'title' => ['required', 'string', 'min:2', 'max:255'],
            'description' => ['nullable', 'string'],
            'semester' => ['required', 'integer', 'min:1', 'max:8'],
            'groups' => ['required', 'array'],
            'groups.*' => ['integer', 'exists:groups,id'],
        ]);

        $validated['teacher_id'] = $request->user()->teacher->id;

        $groups = $validated['groups'];
        unset($validated['groups']);

        $course = Course::create($validated);
        $course->groups()->sync($groups);

        return redirect()->route('courses.index')
            ->with('success', 'Курс успішно створено!');
    }

    public function show(string $id): View
    {
        $course = Course::with([
            'teacher.user', 'groups', 'assignments',
        ])->findOrFail((int) $id);

        $this->authorize('view', $course);

        return view('courses.show', compact('course'));
    }

    public function edit(string $id): View
    {
        $course = Course::with('groups')
            ->findOrFail((int) $id);

        $this->authorize('update', $course);

        $groups = Group::orderBy('name')->get();

        return view('courses.edit', compact(
            'course', 'groups'
        ));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $course = Course::findOrFail((int) $id);

        $this->authorize('update', $course);

        $validated = $request->validate([
            'title' => ['required', 'string', 'min:2', 'max:255'],
            'description' => ['nullable', 'string'],
            'semester' => ['required', 'integer', 'min:1', 'max:8'],
            'groups' => ['required', 'array'],
            'groups.*' => ['integer', 'exists:groups,id'],
        ]);

        $groups = $validated['groups'];
        unset($validated['groups']);

        $course->update($validated);
        $course->groups()->sync($groups);

        return redirect()->route('courses.index')
            ->with('success', 'Курс успішно оновлено!');
    }

    public function destroy(string $id): RedirectResponse
    {
        $course = Course::findOrFail((int) $id);

        $this->authorize('delete', $course);

        if ($course->assignments()->exists()) {
            return redirect()->route('courses.index')
                ->withErrors([
                    'delete' => 'Неможливо видалити курс, який містить завдання.',
                ]);
        }

        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', 'Курс успішно видалено!');
    }
}
