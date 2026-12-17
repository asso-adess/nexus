<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Mission;

/**
 * A member taking part in, or suggested for, a mission.
 */
final readonly class Volunteer
{
    public function __construct(
        public string $accountId,
        public string $name,
        public ?string $status,
    ) {}
}
