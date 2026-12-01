<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Ai\UsageUnits;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * The monthly AI budget of a structure, in usage units, set by a platform administrator.
 * A structure without a budget has none (0): AI costs are opted in.
 */
final class AiBudget
{
    public function __construct(
        private StructureId $structureId,
        private UsageUnits $monthlyUnits,
        private AccountId $setBy,
        private \DateTimeImmutable $setAt,
    ) {}

    public function change(UsageUnits $monthlyUnits, AccountId $by, \DateTimeImmutable $now): void
    {
        $this->monthlyUnits = $monthlyUnits;
        $this->setBy = $by;
        $this->setAt = $now;
    }

    /**
     * Units left this month once $used have been consumed.
     */
    public function remaining(int $used): int
    {
        return max(0, $this->monthlyUnits->value() - $used);
    }

    public function structureId(): StructureId
    {
        return $this->structureId;
    }

    public function monthlyUnits(): UsageUnits
    {
        return $this->monthlyUnits;
    }

    public function setBy(): AccountId
    {
        return $this->setBy;
    }

    public function setAt(): \DateTimeImmutable
    {
        return $this->setAt;
    }
}
