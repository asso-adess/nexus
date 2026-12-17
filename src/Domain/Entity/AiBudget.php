<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Ai\UsageUnits;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * The monthly AI budget of a structure, in usage units, set by a platform administrator.
 * A structure without a budget has none (0): AI costs are opted in.
 * AI processing also needs an express activation for the structure (AI-03): a budget alone
 * does not open it, and a deactivation stops it whatever the budget left.
 */
final class AiBudget
{
    /** Concurrency token: the persistence layer increments it on each write and refuses a write made on a stale copy (ADR 0024). */
    private int $version = 1;

    private bool $enabled = false;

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
     * A platform administrator activates or deactivates AI processing for the structure.
     */
    public function switch(bool $enabled, AccountId $by, \DateTimeImmutable $now): void
    {
        $this->enabled = $enabled;
        $this->setBy = $by;
        $this->setAt = $now;
    }

    public function isEnabled(): bool
    {
        return $this->enabled;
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
