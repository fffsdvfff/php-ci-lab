<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\SubmissionService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class SubmissionServiceTest extends TestCase
{
    private SubmissionService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new SubmissionService;
    }

    public function test_calculates_average_score_correctly(): void
    {
        $result = $this->service->calculateAverageScore([
            80, 90, 100,
        ]);

        $this->assertSame(90.0, $result);
    }

    public function test_returns_zero_for_empty_scores(): void
    {
        $this->assertSame(
            0.0,
            $this->service->calculateAverageScore([])
        );
    }

    public function test_accepts_boundary_scores(): void
    {
        $this->assertSame(
            50.0,
            $this->service->calculateAverageScore([0, 100])
        );
    }

    public function test_throws_exception_for_score_above_100(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->service->calculateAverageScore([80, 120]);
    }

    public function test_throws_exception_for_negative_score(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->service->calculateAverageScore([-10, 80]);
    }
}
