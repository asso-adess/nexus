<?php

declare(strict_types=1);

namespace App\Application\Service\Security;

use App\Domain\Entity\Account;
use App\Domain\Exception\Account\AccountNotFoundException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\ValueObject\Account\AccountId;

/**
 * Who is acting, and may they? Shared by the use cases (ADR 0012): the
 * presentation adapters pass the signed-in account id as "actorId".
 */
final readonly class AccessControl
{
    public function __construct(
        private AccountRepositoryInterface $accounts,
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
}
