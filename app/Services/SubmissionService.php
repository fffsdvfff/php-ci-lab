<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Submission;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class SubmissionService
{
    public function getPaginatedList(
        User $user,
        int $perPage = 15
    ): LengthAwarePaginator {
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

        return $query->orderByDesc('id')->paginate($perPage);
    }

    public function createSubmission(array $data, User $user): Submission
    {
        $data['student_id'] = $user->student->id;
        $data['status'] = 'submitted';
        $data['submitted_at'] = now();

        return Submission::create($data);
    }

    public function resubmit(Submission $submission, array $data): Submission
    {
        $submission->update([
            'result' => $data['result'],
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        return $submission;
    }

    public function gradeSubmission(
        Submission $submission,
        array $data,
        User $teacher
    ): void {
        DB::transaction(function () use ($submission, $data, $teacher): void {
            $data['teacher_id'] = $teacher->teacher->id;
            $data['graded_at'] = now();

            $submission->grade()->updateOrCreate([], $data);
            $submission->update(['status' => 'graded']);
        });
    }

    public function returnForRevision(Submission $submission): void
    {
        $submission->update(['status' => 'revision']);
    }

    public function deleteSubmission(Submission $submission): void
    {
        DB::transaction(function () use ($submission): void {
            $submission->grade()->delete();
            $submission->delete();
        });
    }

    public function calculateAverageScore(array $scores): float
    {
        if (empty($scores)) {
            return 0.0;
        }

        foreach ($scores as $score) {
            if (! is_numeric($score) || $score < 0 || $score > 100) {
                throw new InvalidArgumentException(
                    'Оцінка має бути числом від 0 до 100.'
                );
            }
        }

        return round(array_sum($scores) / count($scores), 2);
    }
}
