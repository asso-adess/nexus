<?php

declare(strict_types=1);

namespace App\Domain\Port\Repository;

use App\Domain\Entity\AiBudget;
use App\Domain\Entity\AiUsage;
use App\Domain\ValueObject\Structure\StructureId;

interface AiUsageRepositoryInterface
{
    public function saveBudget(AiBudget $budget): void;

    public function findBudget(StructureId $structureId): ?AiBudget;

    public function log(AiUsage $usage): void;

    /**
     * Units consumed by the structure in [$from, $to[.
     */
    public function unitsUsed(StructureId $structureId, \DateTimeImmutable $from, \DateTimeImmutable $to): int;

    /**
     * The usage log of a structure, the most recent first.
     *
     * @return list<AiUsage>
     */
    public function logOf(StructureId $structureId, int $limit = 100): array;
}
