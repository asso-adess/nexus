<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Ai;

final readonly class UsageEntry
{
    public function __construct(
        public \DateTimeImmutable $at,
        public string $memberName,
        public string $purpose,
        public string $provider,
        public int $units,
    ) {}
}
