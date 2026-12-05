<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function registerStudent(array $data): User
    {
        return DB::transaction(function () use ($data): User {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => 'student',
            ]);

            $user->student()->create([
                'group_id' => $data['group_id'],
                'student_number' => 'ST-'.$user->id,
                'enrollment_date' => now()->toDateString(),
                'study_status' => 'active',
            ]);

            return $user;
        });
    }

    public function authenticate(array $credentials): ?User
    {
        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check(
            $credentials['password'],
            $user->password
        )) {
            return null;
        }

        return $user;
    }
}
