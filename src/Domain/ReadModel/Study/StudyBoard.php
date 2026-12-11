<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Study;

final readonly class StudyBoard
{
    /**
     * @param list<StudySummary> $studies
     */
    public function __construct(
        public string $structureId,
        public bool $canOpen,
        public array $studies,
    ) {}
}
