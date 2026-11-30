<?php

declare(strict_types=1);

namespace App\Tasks;

class Group
{
    public function __construct(
        private int $group_id,
        private string $name,
        private array $students = []
    ) {}

    public function addStudent(Student $student): void
    {
        $this->students[$student->id] = $student;
    }

    public function removeStudent(int $id): void
    {
        unset($this->students[$id]);
    }

    public function searchStudent(string $name): array
    {
        return array_filter(
            $this->students,
            function (Student $student) use ($name): bool {
                return $student->name === $name;
            }
        );
    }
}
