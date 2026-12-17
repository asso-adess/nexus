<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Habilitation\HabilitationId;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * The role of an account inside one structure: one habilitation per account
 * and structure. Data of a structure is only reachable through it
 * (partitioning between legally autonomous associations).
 */
final class Habilitation
{
    public function __construct(
        private HabilitationId $id,
        private AccountId $accountId,
        private StructureId $structureId,
        private HabilitationRole $role,
        private AccountId $grantedBy,
        private \DateTimeImmutable $grantedAt,
    ) {}

    public function changeRole(HabilitationRole $role, AccountId $grantedBy, \DateTimeImmutable $now): void
    {
        $this->role = $role;
        $this->grantedBy = $grantedBy;
        $this->grantedAt = $now;
    }

    public function id(): HabilitationId
    {
        return $this->id;
    }

    public function accountId(): AccountId
    {
        return $this->accountId;
    }

    public function structureId(): StructureId
    {
        return $this->structureId;
    }

    public function role(): HabilitationRole
    {
        return $this->role;
    }

    public function grantedBy(): AccountId
    {
        return $this->grantedBy;
    }

    public function grantedAt(): \DateTimeImmutable
    {
        return $this->grantedAt;
    }
}
