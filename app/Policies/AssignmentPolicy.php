<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Assignment;
use App\Models\User;

class AssignmentPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Assignment $assignment): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->role === 'teacher'
            && $user->teacher()->exists();
    }

    public function update(User $user, Assignment $assignment): bool
    {
        return $user->role === 'teacher'
            && $user->id === $assignment->course?->teacher?->user_id;
    }

    public function delete(User $user, Assignment $assignment): bool
    {
        return $this->update($user, $assignment);
    }
}
