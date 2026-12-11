<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Mission;

use App\Domain\Entity\Mission;
use App\Domain\Entity\Participation;

/**
 * A mission, with the participation of the reader if any.
 */
final readonly class MissionDetails
{
    public function __construct(
        public string $id,
        public string $projectId,
        public string $structureId,
        public string $title,
        public string $description,
        public string $dueOn,
        public ?string $requiredSkill,
        public ?string $myParticipation,
    ) {}

    public static function of(Mission $mission, ?Participation $mine = null): self
    {
        return new self(
            $mission->id()->value(),
            $mission->projectId()->value(),
            $mission->structureId()->value(),
            $mission->title()->value(),
            $mission->description()->value(),
            $mission->dueOn()->value(),
            $mission->requiredSkill()?->value(),
            $mine?->status()->value,
        );
    }
}
