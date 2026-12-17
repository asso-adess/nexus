<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Preference;

/**
 * Outcome of a scheduled run (digests sent, reminders created...).
 */
final readonly class RunReport
{
    public function __construct(
        public int $processed,
    ) {}
}
