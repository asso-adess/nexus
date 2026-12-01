<?php

declare(strict_types=1);

namespace App\Domain\Port\Repository;

use App\Domain\Entity\Habilitation;
use App\Domain\Exception\Habilitation\HabilitationNotFoundException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Habilitation\HabilitationId;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Structure\StructureId;

interface HabilitationRepositoryInterface
{
    public function save(Habilitation $habilitation): void;

    public function remove(Habilitation $habilitation): void;

    /**
     * @throws HabilitationNotFoundException
     */
    public function get(HabilitationId $id): Habilitation;

    public function find(AccountId $accountId, StructureId $structureId): ?Habilitation;

    /**
     * @return list<Habilitation>
     */
    public function ofStructure(StructureId $structureId): array;

    /**
     * @return list<Habilitation>
     */
    public function ofAccount(AccountId $accountId): array;

    /**
     * Accounts holding at least $role in the structure.
     *
     * @return list<AccountId>
     */
    public function accountsWithRole(StructureId $structureId, HabilitationRole $role): array;
}
