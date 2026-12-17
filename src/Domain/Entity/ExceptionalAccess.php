<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Exception\ExceptionalAccess\InvalidExceptionalAccessException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\ExceptionalAccess\ExceptionalAccessId;
use App\Domain\ValueObject\ExceptionalAccess\ExceptionalAccessStatus;
use App\Domain\ValueObject\Habilitation\HabilitationRole;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Shared\Text;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * A time-limited access to the content of one structure, for a platform administrator who holds no
 * habilitation there (ADESS arbitrations of 8–9 and 14 December 2026): asked with a justification,
 * approved beforehand by the competent authority of that structure (its president, or a person
 * they expressly delegated this to), never by the person who asked nor by another technical
 * administrator through their role alone. It is limited to one structure and one role, at most
 * 24 hours, withdrawn by itself at its end, revocable earlier, and every use is traced. Renewing it
 * means asking again. The title under which it was decided is kept.
 */
class ExceptionalAccess
{
    /** Concurrency token: the persistence layer increments it on each write and refuses a write made on a stale copy (ADR 0024). */
    private int $version = 1;

    public const int MAXIMUM_HOURS = 24;
    private const int MINIMAL_JUSTIFICATION = 20;
    /** Uses closer than this are traced once. */
    private const int TRACE_INTERVAL_SECONDS = 60;

    private ExceptionalAccessStatus $status = ExceptionalAccessStatus::Requested;
    private ?AccountId $decidedBy = null;
    private ?\DateTimeImmutable $decidedAt = null;
    private ?Label $decidedAs = null;
    private ?\DateTimeImmutable $endsAt = null;
    private ?AccountId $revokedBy = null;
    private ?\DateTimeImmutable $revokedAt = null;
    private ?\DateTimeImmutable $lastUsedAt = null;

    private function __construct(
        private ExceptionalAccessId $id,
        private AccountId $beneficiaryId,
        private StructureId $structureId,
        private HabilitationRole $role,
        private Text $justification,
        private int $hours,
        private \DateTimeImmutable $requestedAt,
    ) {}

    /**
     * @throws InvalidExceptionalAccessException
     */
    public static function request(ExceptionalAccessId $id, AccountId $beneficiaryId, StructureId $structureId, HabilitationRole $role, Text $justification, int $hours, \DateTimeImmutable $now): self
    {
        if ($hours < 1 || $hours > self::MAXIMUM_HOURS) {
            throw InvalidExceptionalAccessException::duration(self::MAXIMUM_HOURS);
        }
        if (HabilitationRole::Admin === $role) {
            throw InvalidExceptionalAccessException::role();
        }
        if (mb_strlen($justification->value()) < self::MINIMAL_JUSTIFICATION) {
            throw InvalidExceptionalAccessException::justification();
        }

        return new self($id, $beneficiaryId, $structureId, $role, $justification, $hours, $now);
    }

    /**
     * The access starts at the approval and ends $hours later. $title tells under which mandate or
     * delegation the approver decides.
     *
     * @throws ActionNotAllowedException       when the approver is the beneficiary
     * @throws InvalidExceptionalAccessException when it was already decided
     */
    public function approve(AccountId $approver, Label $title, \DateTimeImmutable $now): void
    {
        $this->decide($approver, $title, $now);
        $this->status = ExceptionalAccessStatus::Approved;
        $this->endsAt = $now->modify(\sprintf('+%d hours', $this->hours));
    }

    /**
     * @throws ActionNotAllowedException
     * @throws InvalidExceptionalAccessException
     */
    public function reject(AccountId $approver, Label $title, \DateTimeImmutable $now): void
    {
        $this->decide($approver, $title, $now);
        $this->status = ExceptionalAccessStatus::Rejected;
    }

    /**
     * Ends the access before its end time.
     *
     * @throws InvalidExceptionalAccessException when it is not in force
     */
    public function revoke(AccountId $by, \DateTimeImmutable $now): void
    {
        if (!$this->isActiveAt($now)) {
            throw InvalidExceptionalAccessException::notActive();
        }
        $this->status = ExceptionalAccessStatus::Revoked;
        $this->revokedBy = $by;
        $this->revokedAt = $now;
    }

    public function isActiveAt(\DateTimeImmutable $now): bool
    {
        return ExceptionalAccessStatus::Approved === $this->status && null !== $this->endsAt && $now < $this->endsAt;
    }

    /**
     * The status as people read it: an approved access past its end time has expired.
     */
    public function statusAt(\DateTimeImmutable $now): string
    {
        return ExceptionalAccessStatus::Approved === $this->status && !$this->isActiveAt($now) ? 'expired' : $this->status->value;
    }

    /**
     * Notes a use of the access; true when it must be added to the trace (uses less than a
     * minute apart are traced once, a page reading the structure several times being one use).
     */
    public function recordUse(\DateTimeImmutable $now): bool
    {
        if (null !== $this->lastUsedAt && $now->getTimestamp() - $this->lastUsedAt->getTimestamp() < self::TRACE_INTERVAL_SECONDS) {
            return false;
        }
        $this->lastUsedAt = $now;

        return true;
    }

    public function id(): ExceptionalAccessId
    {
        return $this->id;
    }

    public function beneficiaryId(): AccountId
    {
        return $this->beneficiaryId;
    }

    public function structureId(): StructureId
    {
        return $this->structureId;
    }

    public function role(): HabilitationRole
    {
        return $this->role;
    }

    public function justification(): Text
    {
        return $this->justification;
    }

    public function hours(): int
    {
        return $this->hours;
    }

    public function requestedAt(): \DateTimeImmutable
    {
        return $this->requestedAt;
    }

    public function decidedBy(): ?AccountId
    {
        return $this->decidedBy;
    }

    public function decidedAt(): ?\DateTimeImmutable
    {
        return $this->decidedAt;
    }

    /**
     * The title under which the decision was taken: "mandate:<function>" or "delegation:<id>".
     */
    public function decidedAs(): ?Label
    {
        return $this->decidedAs;
    }

    public function endsAt(): ?\DateTimeImmutable
    {
        return $this->endsAt;
    }

    public function revokedBy(): ?AccountId
    {
        return $this->revokedBy;
    }

    public function revokedAt(): ?\DateTimeImmutable
    {
        return $this->revokedAt;
    }

    /**
     * @throws ActionNotAllowedException
     * @throws InvalidExceptionalAccessException
     */
    private function decide(AccountId $approver, Label $title, \DateTimeImmutable $now): void
    {
        if ($approver->equals($this->beneficiaryId)) {
            throw ActionNotAllowedException::ownExceptionalAccess();
        }
        if (ExceptionalAccessStatus::Requested !== $this->status) {
            throw InvalidExceptionalAccessException::notPending();
        }
        $this->decidedBy = $approver;
        $this->decidedAt = $now;
        $this->decidedAs = $title;
    }
}
