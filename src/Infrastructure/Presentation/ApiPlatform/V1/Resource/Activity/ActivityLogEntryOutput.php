<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Activity;

use App\Domain\ReadModel\Activity\ActivityLogEntryDetails;

final readonly class ActivityLogEntryOutput
{
    public function __construct(
        public string $id,
        public string $day,
        public string $title,
        public ?int $minutes,
        public string $source,
        public bool $validated,
    ) {}

    public static function fromReadModel(ActivityLogEntryDetails $entry): self
    {
        return new self($entry->id, $entry->day, $entry->title, $entry->minutes, $entry->source, $entry->validated);
    }
}
