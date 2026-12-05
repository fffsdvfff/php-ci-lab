<?php

declare(strict_types=1);

namespace App\Services;

use App\Jobs\SendAssignmentCreatedNotificationJob;
use App\Models\Assignment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class AssignmentService
{
    public function getPaginatedList(
        int $perPage = 15
    ): LengthAwarePaginator {
        return Assignment::with([
            'course.teacher', 'group', 'type',
        ])->orderByDesc('id')->paginate($perPage);
    }

    public function createAssignment(array $data): Assignment
    {
        $assignment = DB::transaction(function () use ($data): Assignment {
            return Assignment::create($data)
                ->load(['course', 'group', 'type']);
        });

        SendAssignmentCreatedNotificationJob::dispatch($assignment)
            ->afterCommit();

        return $assignment;
    }

    public function updateAssignment(
        Assignment $assignment,
        array $data
    ): Assignment {
        return DB::transaction(function () use ($assignment, $data): Assignment {
            $assignment->update($data);

            return $assignment->load(['course', 'group', 'type']);
        });
    }

    public function deleteAssignment(Assignment $assignment): bool
    {
        return DB::transaction(function () use ($assignment): bool {
            if ($assignment->submissions()->exists()) {
                return false;
            }

            return (bool) $assignment->delete();
        });
    }
}
