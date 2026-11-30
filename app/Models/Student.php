<?php

declare(strict_types=1);

namespace App\Models;

use App\Interfaces\ExportableInterface;
use App\Traits\JsonExportTrait;

class Student extends AbstractEntity implements ExportableInterface
{
    use JsonExportTrait;

    public function __construct(
        string $id,
        string $createdAt,
        private string $name
    ) {
        parent::__construct($id, $createdAt);
    }

    public function getDetails(): string
    {
        return "Студент: {$this->name}, ID: {$this->id}, дата створення: {$this->createdAt}";
    }
}
