<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Course;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class CourseService
{
    public function getPaginatedList(
        int $perPage = 15
    ): LengthAwarePaginator {
        return Course::with(['teacher.user', 'groups'])
            ->orderByDesc('id')
            ->paginate($perPage);
    }

    public function createCourse(array $data, User $author): Course
    {
        return DB::transaction(function () use ($data, $author): Course {
            $groups = $data['groups'];
            unset($data['groups']);

            $data['teacher_id'] = $author->teacher->id;

            $course = Course::create($data);
            $course->groups()->sync($groups);

            return $course->load('groups');
        });
    }

    public function updateCourse(Course $course, array $data): Course
    {
        return DB::transaction(function () use ($course, $data): Course {
            $groups = $data['groups'];
            unset($data['groups']);

            $course->update($data);
            $course->groups()->sync($groups);

            return $course->load('groups');
        });
    }

    public function deleteCourse(Course $course): bool
    {
        return DB::transaction(function () use ($course): bool {
            if ($course->assignments()->exists()) {
                return false;
            }

            $course->groups()->detach();

            return (bool) $course->delete();
        });
    }
}
