<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Ai;

use App\Domain\ReadModel\Ai\AiUsageReport;
use App\Domain\ReadModel\Ai\UsageEntry;

final readonly class AiUsageOutput
{
    /**
     * @param list<array{at: string, member: string, purpose: string, provider: string, units: int}> $log
     */
    public function __construct(
        public string $structureId,
        public int $monthlyUnits,
        public int $usedThisMonth,
        public int $remaining,
        public array $log,
        public bool $enabled = false,
    ) {}

    public static function fromReadModel(AiUsageReport $report): self
    {
        return new self($report->structureId, $report->monthlyUnits, $report->usedThisMonth, $report->remaining, array_map(
            static fn (UsageEntry $entry): array => ['at' => $entry->at->format(\DATE_ATOM), 'member' => $entry->memberName, 'purpose' => $entry->purpose, 'provider' => $entry->provider, 'units' => $entry->units],
            $report->log,
        ), $report->enabled);
    }
}
