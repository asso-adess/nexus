<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Exercise;

/**
 * One moment of the conduct of an exercise: "started", "inject" (with its title) or "finished".
 */
final readonly class TimelineEntry
{
    public function __construct(
        public \DateTimeImmutable $at,
        public string $event,
        public string $label = '',
    ) {}
}
