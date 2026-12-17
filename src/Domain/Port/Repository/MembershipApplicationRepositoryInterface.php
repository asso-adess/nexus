<?php

declare(strict_types=1);

namespace App\Domain\Port\Repository;

use App\Domain\Entity\MembershipApplication;
use App\Domain\Exception\Membership\MembershipApplicationNotFoundException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Membership\ApplicationStatus;
use App\Domain\ValueObject\Membership\MembershipApplicationId;
use App\Domain\ValueObject\Structure\StructureId;

interface MembershipApplicationRepositoryInterface
{
    public function save(MembershipApplication $application): void;

    /**
     * @throws MembershipApplicationNotFoundException
     */
    public function get(MembershipApplicationId $id): MembershipApplication;

    public function findPending(AccountId $accountId, StructureId $structureId): ?MembershipApplication;

    /**
     * @return list<MembershipApplication>
     */
    public function ofStructure(StructureId $structureId, ?ApplicationStatus $status = null): array;
}
