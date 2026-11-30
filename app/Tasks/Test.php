<?php

declare(strict_types=1);

namespace App\Tasks;

class Test extends Assessment
{
    public function getPassingScore(): int
    {
        return 50;
    }
}
