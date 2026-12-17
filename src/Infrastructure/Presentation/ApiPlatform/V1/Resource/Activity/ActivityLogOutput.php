<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Activity;

use App\Domain\ReadModel\Activity\ActivityLog;

final readonly class ActivityLogOutput
{
    /**
     * @param list<ActivityLogEntryOutput> $entries
     */
    public function __construct(
        public int $validatedMinutes,
        public array $entries,
    ) {}

    public static function fromReadModel(ActivityLog $log): self
    {
        return new self($log->validatedMinutes, array_map(ActivityLogEntryOutput::fromReadModel(...), $log->entries));
    }
}
