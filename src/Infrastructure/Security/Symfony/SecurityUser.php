<?php

declare(strict_types=1);

namespace App\Infrastructure\Security\Symfony;

use App\Domain\Entity\Account;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * The signed-in account, as seen by Symfony Security. Built from the Domain
 * Account: the Domain entity itself never implements a framework interface.
 */
final readonly class SecurityUser implements UserInterface, PasswordAuthenticatedUserInterface
{
    /**
     * @param list<string> $roles
     */
    public function __construct(
        private string $id,
        private string $email,
        private string $displayName,
        private ?string $passwordHash,
        private bool $active,
        private array $roles,
        private int $sessionGeneration = 0,
        private bool $secondFactor = false,
    ) {}

    public static function fromAccount(Account $account): self
    {
        return new self(
            $account->id()->value(),
            $account->email()->value(),
            $account->displayName()->value(),
            $account->passwordHash()->value(),
            $account->isActive(),
            // An inactive account has no role: if it gets suspended, its session ends at the next request.
            match (true) {
                !$account->isActive() => [],
                $account->isPlatformAdmin() => ['ROLE_USER', 'ROLE_PLATFORM_ADMIN'],
                default => ['ROLE_USER'],
            },
            $account->sessionGeneration(),
            $account->hasSecondFactor(),
        );
    }

    public function id(): string
    {
        return $this->id;
    }

    public function displayName(): string
    {
        return $this->displayName;
    }

    /**
     * The session generation of the account when this session was opened (remote sign-out).
     */
    public function sessionGeneration(): int
    {
        return $this->sessionGeneration;
    }

    /**
     * Whether the account signs in with a second factor after its password.
     */
    public function hasSecondFactor(): bool
    {
        return $this->secondFactor;
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public function getRoles(): array
    {
        return $this->roles;
    }

    public function getPassword(): ?string
    {
        return $this->passwordHash;
    }

    public function getUserIdentifier(): string
    {
        \assert('' !== $this->email);

        return $this->email;
    }

    /**
     * Only a checksum of the hash is kept in the session (Symfony compares it on refresh).
     *
     * @return array<string, mixed>
     */
    public function __serialize(): array
    {
        return ['id' => $this->id, 'email' => $this->email, 'displayName' => $this->displayName, 'passwordHash' => null === $this->passwordHash ? null : hash('crc32c', $this->passwordHash), 'active' => $this->active, 'roles' => $this->roles, 'sessionGeneration' => $this->sessionGeneration, 'secondFactor' => $this->secondFactor];
    }
}
