<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Exercise;

final readonly class ExerciseBoard
{
    /**
     * @param list<ExerciseSummary> $exercises
     */
    public function __construct(
        public string $structureId,
        public bool $canManage,
        public array $exercises,
    ) {}
}
