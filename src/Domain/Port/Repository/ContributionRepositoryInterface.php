<?php

declare(strict_types=1);

namespace App\Domain\Port\Repository;

use App\Domain\Entity\Contribution;
use App\Domain\Exception\Contribution\ContributionNotFoundException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Contribution\ContributionId;
use App\Domain\ValueObject\Contribution\ContributionStatus;
use App\Domain\ValueObject\Structure\StructureId;

interface ContributionRepositoryInterface
{
    public function save(Contribution $contribution): void;

    /**
     * @throws ContributionNotFoundException
     */
    public function get(ContributionId $id): Contribution;

    /**
     * @return list<Contribution>
     */
    public function ofAccount(AccountId $accountId, ?ContributionStatus $status = null): array;

    /**
     * @return list<Contribution>
     */
    public function ofStructure(StructureId $structureId, ContributionStatus $status): array;
}
