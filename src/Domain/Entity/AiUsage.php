<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Ai\AiUsageId;
use App\Domain\ValueObject\Ai\UsageUnits;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\Slug;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * An entry of the AI usage log: who used AI for which structure, for what, and at which cost.
 */
final class AiUsage
{
    public function __construct(
        private AiUsageId $id,
        private StructureId $structureId,
        private AccountId $accountId,
        private Slug $purpose,
        private Label $provider,
        private UsageUnits $units,
        private \DateTimeImmutable $createdAt,
    ) {}

    public function id(): AiUsageId
    {
        return $this->id;
    }

    public function structureId(): StructureId
    {
        return $this->structureId;
    }

    public function accountId(): AccountId
    {
        return $this->accountId;
    }

    public function purpose(): Slug
    {
        return $this->purpose;
    }

    public function provider(): Label
    {
        return $this->provider;
    }

    public function units(): UsageUnits
    {
        return $this->units;
    }

    public function createdAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }
}
