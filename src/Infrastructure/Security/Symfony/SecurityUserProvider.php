<?php

declare(strict_types=1);

namespace App\Infrastructure\Security\Symfony;

use App\Domain\Exception\InvalidValueException;
use App\Domain\Port\Repository\AccountRepositoryInterface;
use App\Domain\ValueObject\Shared\EmailAddress;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\Exception\UserNotFoundException;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\UserProviderInterface;

/**
 * @implements UserProviderInterface<SecurityUser>
 */
final readonly class SecurityUserProvider implements UserProviderInterface
{
    public function __construct(
        private AccountRepositoryInterface $accounts,
    ) {}

    public function loadUserByIdentifier(string $identifier): SecurityUser
    {
        try {
            $account = $this->accounts->findByEmail(new EmailAddress($identifier));
        } catch (InvalidValueException) {
            $account = null;
        }

        return null === $account ? throw new UserNotFoundException() : SecurityUser::fromAccount($account);
    }

    public function refreshUser(UserInterface $user): SecurityUser
    {
        if (!$user instanceof SecurityUser) {
            throw new UnsupportedUserException();
        }

        $refreshed = $this->loadUserByIdentifier($user->getUserIdentifier());
        // Remote sign-out: a session opened before the sessions of the account were revoked ends here.
        if ($refreshed->sessionGeneration() !== $user->sessionGeneration()) {
            throw new UserNotFoundException();
        }

        return $refreshed;
    }

    public function supportsClass(string $class): bool
    {
        return SecurityUser::class === $class;
    }
}
