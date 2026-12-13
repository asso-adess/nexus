<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Exception\InvalidValueException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Account\AccountStatus;
use App\Domain\ValueObject\Account\PasswordHash;
use App\Domain\ValueObject\Account\RecoveryCodes;
use App\Domain\ValueObject\Account\TotpSecret;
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
    /** Concurrency token: the persistence layer increments it on each write and refuses a write made on a stale copy (ADR 0024). */
    private int $version = 1;

    private ?\DateTimeImmutable $reviewedAt = null;

    /**
     * Changes each time the open sessions are revoked: a session opened under a former
     * generation is refused at its next request.
     */
    private int $sessionGeneration = 0;

    /** The secret of the active second factor (time-based one-time password), if any. */
    private ?TotpSecret $totpSecret = null;

    /** A secret proposed for activation, until the person confirms it with a valid code. */
    private ?TotpSecret $pendingTotpSecret = null;

    private ?RecoveryCodes $recoveryCodes = null;

    /** The last time step accepted, so that a one-time password is never used twice. */
    private int $lastTotpStep = 0;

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

    /**
     * Proposes a second factor: it is active only once confirmed with a valid code.
     */
    public function proposeSecondFactor(TotpSecret $secret): void
    {
        $this->pendingTotpSecret = $secret;
    }

    /**
     * Activates the proposed second factor, confirmed with the code of time step $step.
     *
     * @throws InvalidValueException when no second factor was proposed
     */
    public function activateSecondFactor(int $step, RecoveryCodes $recoveryCodes): void
    {
        if (null === $this->pendingTotpSecret) {
            throw new InvalidValueException('No second factor was proposed.');
        }
        $this->totpSecret = $this->pendingTotpSecret;
        $this->pendingTotpSecret = null;
        $this->recoveryCodes = $recoveryCodes;
        $this->lastTotpStep = $step;
    }

    public function removeSecondFactor(): void
    {
        $this->totpSecret = null;
        $this->pendingTotpSecret = null;
        $this->recoveryCodes = null;
        $this->lastTotpStep = 0;
    }

    /**
     * Accepts the one-time password of time step $step once: an older or reused step is refused.
     */
    public function acceptTotpStep(int $step): bool
    {
        if ($step <= $this->lastTotpStep) {
            return false;
        }
        $this->lastTotpStep = $step;

        return true;
    }

    /**
     * Uses a recovery code: true when it was valid, and it can no longer be used.
     */
    public function useRecoveryCode(string $code): bool
    {
        $left = $this->recoveryCodes?->without($code);
        if (null === $left) {
            return false;
        }
        $this->recoveryCodes = $left;

        return true;
    }

    public function hasSecondFactor(): bool
    {
        return null !== $this->totpSecret;
    }

    public function totpSecret(): ?TotpSecret
    {
        return $this->totpSecret;
    }

    public function pendingTotpSecret(): ?TotpSecret
    {
        return $this->pendingTotpSecret;
    }

    public function recoveryCodesLeft(): int
    {
        return null === $this->recoveryCodes ? 0 : \count($this->recoveryCodes);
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
