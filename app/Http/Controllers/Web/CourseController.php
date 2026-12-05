<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Course\StoreCourseRequest;
use App\Http\Requests\Course\UpdateCourseRequest;
use App\Models\Course;
use App\Models\Group;
use App\Services\CourseService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function __construct(
        private readonly CourseService $courseService
    ) {}

    public function index(): View
    {
        $this->authorize('viewAny', Course::class);

        $courses = $this->courseService->getPaginatedList();

        return view('courses.index', compact('courses'));
    }

    public function create(): View
    {
        $this->authorize('create', Course::class);

        $groups = Group::orderBy('name')->get();

        return view('courses.create', compact('groups'));
    }

    public function store(StoreCourseRequest $request): RedirectResponse
    {
        $this->authorize('create', Course::class);

        $this->courseService->createCourse(
            $request->validated(),
            $request->user()
        );

        return redirect()->route('courses.index')
            ->with('success', 'Курс успішно створено!');
    }

    public function show(Course $course): View
    {
        $this->authorize('view', $course);

        $course->load([
            'teacher.user', 'groups', 'assignments',
        ]);

        return view('courses.show', compact('course'));
    }

    public function edit(Course $course): View
    {
        $this->authorize('update', $course);

        $course->load('groups');

        $groups = Group::orderBy('name')->get();

        return view('courses.edit', compact('course', 'groups'));
    }

    public function update(
        UpdateCourseRequest $request,
        Course $course
    ): RedirectResponse {
        $this->authorize('update', $course);

        $this->courseService->updateCourse(
            $course,
            $request->validated()
        );

        return redirect()->route('courses.index')
            ->with('success', 'Курс успішно оновлено!');
    }

    public function destroy(Course $course): RedirectResponse
    {
        $this->authorize('delete', $course);

        if (! $this->courseService->deleteCourse($course)) {
            return redirect()->route('courses.index')
                ->withErrors([
                    'delete' => 'Неможливо видалити курс, який містить завдання.',
                ]);
        }

        return redirect()->route('courses.index')
            ->with('success', 'Курс успішно видалено!');
    }
}
