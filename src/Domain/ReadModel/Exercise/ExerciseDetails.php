<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Exercise;

final readonly class ExerciseDetails
{
    /**
     * @param list<ExerciseParticipantView> $participants
     * @param list<InjectView>              $injects     all of them for coordinators, the released ones for players
     * @param list<TimelineEntry>           $timeline    chronological
     * @param list<string>                  $transitions conduct steps the reader may take
     * @param list<LessonView>                $lessons     after-action review (RETEX)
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
        public bool $canManage,
        public array $injects = [],
        public array $timeline = [],
        public array $transitions = [],
        public array $lessons = [],
    ) {}
}
