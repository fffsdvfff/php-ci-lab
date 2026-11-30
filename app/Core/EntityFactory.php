<?php

declare(strict_types=1);

namespace App\Core;

use App\Models\AbstractEntity;
use App\Models\Student;
use App\Models\Teacher;
use InvalidArgumentException;

class EntityFactory
{
    public static function createEntity(
        string $type,
        array $data
    ): AbstractEntity {
        return match ($type) {
            'student' => new Student(
                $data['id'],
                $data['createdAt'],
                $data['name']
            ),
            'teacher' => new Teacher(
                $data['id'],
                $data['createdAt'],
                $data['name']
            ),
            default => throw new InvalidArgumentException(
                'Невідомий тип об’єкта'
            ),
        };
    }
}
