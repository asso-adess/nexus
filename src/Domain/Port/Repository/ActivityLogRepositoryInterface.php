<?php

declare(strict_types=1);

namespace App\Domain\Port\Repository;

use App\Domain\Entity\ActivityLogEntry;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Contribution\ContributionId;

interface ActivityLogRepositoryInterface
{
    public function save(ActivityLogEntry $entry): void;

    public function hasContribution(ContributionId $contributionId): bool;

    /**
     * Most recent first.
     *
     * @return list<ActivityLogEntry>
     */
    public function ofAccount(AccountId $accountId): array;
}
