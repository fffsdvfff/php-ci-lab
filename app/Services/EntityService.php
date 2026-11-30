<?php

declare(strict_types=1);

namespace {
    function updateGrade(int $score, string $comment): bool
    {
        return $score >= 0 && $score <= 100 && trim($comment) !== '';
    }

    function applyDiscount(float $price, float $discount): float
    {
        if ($discount < 0 || $discount > 100) {
            throw new Exception('Неприпустиме значення знижки!');
        }

        return $price - ($price * $discount / 100);
    }
}

namespace App\Services {
    use App\Interfaces\LoggerInterface;
    use App\Models\AbstractEntity;

    class EntityService
    {
        public function __construct(
            private LoggerInterface $logger
        ) {}

        public function processEntity(AbstractEntity $entity): void
        {
            $this->logger->log($entity->getDetails());
        }
    }
}
