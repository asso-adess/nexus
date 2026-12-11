<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Exercise;

use App\Domain\Entity\Exercise;

final readonly class ExerciseSummary
{
    public function __construct(
        public string $id,
        public string $structureId,
        public string $title,
        public string $scheduledOn,
        public string $status,
        public int $participantCount,
    ) {}

    public static function of(Exercise $exercise, int $participantCount): self
    {
        return new self($exercise->id()->value(), $exercise->structureId()->value(), $exercise->title()->value(), $exercise->scheduledOn()->value(), $exercise->status()->value, $participantCount);
    }
}
