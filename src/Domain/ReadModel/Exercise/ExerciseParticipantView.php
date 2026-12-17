<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Exercise;

final readonly class ExerciseParticipantView
{
    public function __construct(
        public string $accountId,
        public string $displayName,
        public \DateTimeImmutable $registeredAt,
    ) {}
}
