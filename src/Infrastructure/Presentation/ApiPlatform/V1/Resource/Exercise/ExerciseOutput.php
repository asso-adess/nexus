<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Exercise;

use App\Domain\ReadModel\Exercise\ExerciseDetails;
use App\Domain\ReadModel\Exercise\ExerciseParticipantView;
use App\Domain\ReadModel\Exercise\InjectView;
use App\Domain\ReadModel\Exercise\TimelineEntry;

final readonly class ExerciseOutput
{
    /**
     * @param list<array{accountId: string, displayName: string, registeredAt: string}>                                  $participants
     * @param list<array{id: string, title: string, message: string, offsetMinutes: int, offset: string, releasedAt: ?string}> $injects
     * @param list<array{at: string, event: string, label: string}>                                                          $timeline
     * @param list<string>                                                                                                     $transitions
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
        public array $injects,
        public array $timeline,
        public array $transitions,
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
            array_map(static fn (InjectView $inject): array => ['id' => $inject->id, 'title' => $inject->title, 'message' => $inject->message, 'offsetMinutes' => $inject->offsetMinutes, 'offset' => $inject->offsetLabel, 'releasedAt' => $inject->releasedAt?->format(\DATE_ATOM)], $exercise->injects),
            array_map(static fn (TimelineEntry $entry): array => ['at' => $entry->at->format(\DATE_ATOM), 'event' => $entry->event, 'label' => $entry->label], $exercise->timeline),
            $exercise->transitions,
        );
    }
}
