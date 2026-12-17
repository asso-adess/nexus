<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Exercise;

use App\Domain\ReadModel\Exercise\ExerciseSummary;

final readonly class ExerciseSummaryOutput
{
    public function __construct(
        public string $id,
        public string $title,
        public string $scheduledOn,
        public string $status,
        public int $participantCount,
    ) {}

    public static function fromReadModel(ExerciseSummary $exercise): self
    {
        return new self($exercise->id, $exercise->title, $exercise->scheduledOn, $exercise->status, $exercise->participantCount);
    }
}
