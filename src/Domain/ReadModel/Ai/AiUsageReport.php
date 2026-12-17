<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Ai;

final readonly class AiUsageReport
{
    /**
     * @param list<UsageEntry> $log the most recent first
     */
    public function __construct(
        public string $structureId,
        public int $monthlyUnits,
        public int $usedThisMonth,
        public int $remaining,
        public array $log,
        public bool $canSetBudget,
        public bool $enabled = false,
    ) {}
}
