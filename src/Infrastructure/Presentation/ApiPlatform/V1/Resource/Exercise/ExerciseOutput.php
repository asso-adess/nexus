<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Exercise;

use App\Domain\ReadModel\Exercise\ExerciseDetails;
use App\Domain\ReadModel\Exercise\ExerciseParticipantView;

final readonly class ExerciseOutput
{
    /**
     * @param list<array{accountId: string, displayName: string, registeredAt: string}> $participants
     */
    public function __construct(
        public string $id,
        public string $structureId,
        public string $title,
        public string $scenario,
        public string $scheduledOn,
        public string $status,
        public array $participants,
        public bool $registered,
    ) {}

    public static function fromReadModel(ExerciseDetails $exercise): self
    {
        return new self(
            $exercise->id,
            $exercise->structureId,
            $exercise->title,
            $exercise->scenario,
            $exercise->scheduledOn,
            $exercise->status,
            array_map(static fn (ExerciseParticipantView $participant): array => ['accountId' => $participant->accountId, 'displayName' => $participant->displayName, 'registeredAt' => $participant->registeredAt->format(\DATE_ATOM)], $exercise->participants),
            $exercise->registered,
        );
    }
}
