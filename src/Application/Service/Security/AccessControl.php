<?php

declare(strict_types=1);

namespace App\Application\Service\Security;

use App\Domain\Entity\Account;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\Port\Repository\HabilitationRepositoryInterface;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * Who is acting, and may they? Shared by the use cases (ADR 0012): the
 * presentation adapters pass the signed-in account id as "actorId".
 *
 * Partitioning: inside a structure, rights come from the actor's habilitation
 * (member < coordinator < admin). A platform administrator (ADESS International)
 * has the administrator rights everywhere.
 */
final readonly class AccessControl
{
    public function __construct(
        private AccountRepositoryInterface $accounts,
        private HabilitationRepositoryInterface $habilitations,
    ) {}

    /**
     * @throws ActionNotAllowedException when the actor is unknown or inactive
     */
    public function actor(string $actorId): Account
    {
        try {
            $actor = $this->accounts->get(AccountId::make($actorId));
        } catch (AccountNotFoundException|InvalidValueException) {
            throw ActionNotAllowedException::inactiveAccount();
        }
        if (!$actor->isActive()) {
            throw ActionNotAllowedException::inactiveAccount();
        }

        return $actor;
    }

    /**
     * The reader of a public resource: an active account, or null for an anonymous visitor.
     *
     * @throws ActionNotAllowedException
     */
    public function visitor(?string $actorId): ?Account
    {
        return null === $actorId ? null : $this->actor($actorId);
    }

    /**
     * @throws ActionNotAllowedException
     */
    public function platformAdmin(string $actorId): Account
    {
        $actor = $this->actor($actorId);
        if (!$actor->isPlatformAdmin()) {
            throw ActionNotAllowedException::platformAdministratorsOnly();
        }

        return $actor;
    }

    /**
     * The actor's role in the structure, null when they have none.
     */
    public function roleIn(Account $actor, StructureId $structureId): ?HabilitationRole
    {
        if ($actor->isPlatformAdmin()) {
            return HabilitationRole::Admin;
        }

        return $this->habilitations->find($actor->id(), $structureId)?->role();
    }

    public function has(Account $actor, StructureId $structureId, HabilitationRole $role): bool
    {
        return true === $this->roleIn($actor, $structureId)?->includes($role);
    }

    /**
     * @throws ActionNotAllowedException
     */
    public function require(Account $actor, StructureId $structureId, HabilitationRole $role): void
    {
        if (!$this->has($actor, $structureId, $role)) {
            throw ActionNotAllowedException::missingRole($role->value);
        }
    }

    /**
     * Whether the actor coordinates a structure the member belongs to (or administers the platform).
     */
    public function supervises(Account $actor, AccountId $member): bool
    {
        if ($actor->isPlatformAdmin()) {
            return true;
        }
        foreach ($this->habilitations->ofAccount($member) as $habilitation) {
            if ($this->has($actor, $habilitation->structureId(), HabilitationRole::Coordinator)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Structures whose internal data the actor may read; null means all of them.
     *
     * @return list<StructureId>|null
     */
    public function readableStructures(Account $actor): ?array
    {
        if ($actor->isPlatformAdmin()) {
            return null;
        }

        return array_map(static fn ($habilitation): StructureId => $habilitation->structureId(), $this->habilitations->ofAccount($actor->id()));
    }
}
