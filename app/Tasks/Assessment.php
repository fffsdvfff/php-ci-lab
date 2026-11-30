<?php

declare(strict_types=1);

namespace App\Tasks;

abstract class Assessment
{
    abstract public function getPassingScore(): int;
}
