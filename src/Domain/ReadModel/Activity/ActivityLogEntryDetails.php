<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Activity;

use App\Domain\Entity\ActivityLogEntry;

final readonly class ActivityLogEntryDetails
{
    public function __construct(
        public string $id,
        public string $day,
        public string $title,
        public ?int $minutes,
        public string $source,
        public bool $validated,
    ) {}

    public static function of(ActivityLogEntry $entry): self
    {
        return new self($entry->id()->value(), $entry->day()->value(), $entry->title()->value(), $entry->duration()?->minutes(), $entry->source()->value, $entry->isValidated());
    }
}
