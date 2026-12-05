<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Submission;
use App\Models\User;

class SubmissionPolicy
{
    public function viewAny(User $user): bool
    {
        return ($user->role === 'student' && $user->student()->exists())
            || ($user->role === 'teacher' && $user->teacher()->exists());
    }

    public function view(User $user, Submission $submission): bool
    {
        if ($user->role === 'student') {
            return $user->id === $submission->student?->user_id;
        }

        return $this->grade($user, $submission);
    }

    public function create(User $user): bool
    {
        return $user->role === 'student'
            && $user->student()->exists();
    }

    public function update(User $user, Submission $submission): bool
    {
        return $user->role === 'student'
            && $user->id === $submission->student?->user_id
            && $submission->status === 'revision';
    }

    public function grade(User $user, Submission $submission): bool
    {
        return $user->role === 'teacher'
            && $user->id === $submission->assignment?->course?->teacher?->user_id;
    }

    public function returnForRevision(User $user, Submission $submission): bool
    {
        return $this->grade($user, $submission);
    }

    public function delete(User $user, Submission $submission): bool
    {
        return $this->grade($user, $submission);
    }
}
