<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Group;
use App\Models\TeacherProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(): View
    {
        $courses = Course::with(['teacher.user', 'groups'])
            ->orderBy('id', 'desc')
            ->paginate(15);

        return view('courses.index', compact('courses'));
    }

    public function create(): View
    {
        $teachers = TeacherProfile::with('user')->get();
        $groups = Group::orderBy('name')->get();

        return view('courses.create', compact('teachers', 'groups'));
    }

    public function store(Request $request): RedirectResponse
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

        return redirect()->route('courses.index')
            ->with('success', 'Курс успішно створено!');
    }

    public function show(string $id): View
    {
        $course = Course::with([
            'teacher.user', 'groups', 'assignments',
        ])->findOrFail((int) $id);

        return view('courses.show', compact('course'));
    }

    public function edit(string $id): View
    {
        $course = Course::with('groups')
            ->findOrFail((int) $id);

        $teachers = TeacherProfile::with('user')->get();
        $groups = Group::orderBy('name')->get();

        return view('courses.edit', compact(
            'course', 'teachers', 'groups'
        ));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $course = Course::findOrFail((int) $id);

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

        $course->update($validated);
        $course->groups()->sync($groups);

        return redirect()->route('courses.index')
            ->with('success', 'Курс успішно оновлено!');
    }

    public function destroy(string $id): RedirectResponse
    {
        $course = Course::findOrFail((int) $id);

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
