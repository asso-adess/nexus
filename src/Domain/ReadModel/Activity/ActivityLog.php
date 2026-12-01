<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Activity;

final readonly class ActivityLog
{
    /**
     * @param list<ActivityLogEntryDetails> $entries
     */
    public function __construct(
        public array $entries,
        public int $validatedMinutes,
    ) {}
}
