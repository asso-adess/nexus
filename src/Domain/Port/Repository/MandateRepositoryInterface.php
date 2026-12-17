<?php

declare(strict_types=1);

namespace App\Domain\Port\Repository;

use App\Domain\Entity\Delegation;
use App\Domain\Entity\Mandate;
use App\Domain\Exception\Mandate\DelegationNotFoundException;
use App\Domain\Exception\Mandate\MandateNotFoundException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Mandate\DelegationId;
use App\Domain\ValueObject\Mandate\MandateId;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * Mandates and functions held in the structures, and the delegations given from them (LOT 01, step 3).
 */
interface MandateRepositoryInterface
{
    public function save(Mandate $mandate): void;

    /**
     * @throws MandateNotFoundException
     */
    public function get(MandateId $id): Mandate;

    /**
     * @return list<Mandate> from the most recent
     */
    public function ofStructure(StructureId $structureId): array;

    /**
     * @return list<Mandate>
     */
    public function ofAccount(AccountId $accountId): array;

    public function saveDelegation(Delegation $delegation): void;

    /**
     * @throws DelegationNotFoundException
     */
    public function getDelegation(DelegationId $id): Delegation;

    /**
     * @return list<Delegation> from the most recent
     */
    public function delegationsOfStructure(StructureId $structureId): array;

    /**
     * @return list<Delegation>
     */
    public function delegationsTo(AccountId $delegateId): array;
}
