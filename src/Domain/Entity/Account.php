<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Account\AccountStatus;
use App\Domain\ValueObject\Account\PasswordHash;
use App\Domain\ValueObject\Shared\EmailAddress;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\LanguageCode;

/**
 * The digital identity of a person in the ecosystem. A self-registered account
 * is pending until a human validates it; only an active account can sign in.
 * A platform administrator (ADESS International) administers the whole network.
 */
final class Account
{
    private ?\DateTimeImmutable $reviewedAt = null;

    /**
     * Changes each time the open sessions are revoked: a session opened under a former
     * generation is refused at its next request.
     */
    private int $sessionGeneration = 0;

    private function __construct(
        private AccountId $id,
        private EmailAddress $email,
        private Label $displayName,
        private PasswordHash $passwordHash,
        private AccountStatus $status,
        private bool $platformAdmin,
        private LanguageCode $preferredLanguage,
        private \DateTimeImmutable $createdAt,
    ) {}

    public static function register(AccountId $id, EmailAddress $email, Label $displayName, PasswordHash $passwordHash, LanguageCode $preferredLanguage, \DateTimeImmutable $now): self
    {
        return new self($id, $email, $displayName, $passwordHash, AccountStatus::Pending, false, $preferredLanguage, $now);
    }

    /**
     * The first administrators are created from the command line: they are trusted and active at once.
     */
    public static function platformAdministrator(AccountId $id, EmailAddress $email, Label $displayName, PasswordHash $passwordHash, LanguageCode $preferredLanguage, \DateTimeImmutable $now): self
    {
        $account = new self($id, $email, $displayName, $passwordHash, AccountStatus::Active, true, $preferredLanguage, $now);
        $account->reviewedAt = $now;

        return $account;
    }

    /**
     * Closes every open session of the account (remote sign-out): they are refused at their next request.
     */
    public function revokeSessions(): void
    {
        ++$this->sessionGeneration;
    }

    public function sessionGeneration(): int
    {
        return $this->sessionGeneration;
    }

    public function isActive(): bool
    {
        return AccountStatus::Active === $this->status;
    }

    public function id(): AccountId
    {
        return $this->id;
    }

    public function email(): EmailAddress
    {
        return $this->email;
    }

    public function displayName(): Label
    {
        return $this->displayName;
    }

    public function passwordHash(): PasswordHash
    {
        return $this->passwordHash;
    }

    /**
     * Read by the workflow engine (marking store).
     */
    public function getStatus(): AccountStatus
    {
        return $this->status;
    }

    /**
     * Written by the workflow engine only: use cases go through WorkflowEngineInterface.
     *
     * @param array<mixed> $context
     */
    public function setStatus(AccountStatus $status, array $context = []): void
    {
        $this->status = $status;
    }

    public function markReviewed(\DateTimeImmutable $now): void
    {
        $this->reviewedAt = $now;
    }

    public function status(): AccountStatus
    {
        return $this->status;
    }

    public function isPlatformAdmin(): bool
    {
        return $this->platformAdmin;
    }

    public function preferredLanguage(): LanguageCode
    {
        return $this->preferredLanguage;
    }

    public function createdAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function reviewedAt(): ?\DateTimeImmutable
    {
        return $this->reviewedAt;
    }
}
