<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Exception\Mandate\InvalidMandateException;
use App\Domain\Exception\Security\ActionNotAllowedException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Mandate\DelegationId;
use App\Domain\ValueObject\Mandate\MandateId;
use App\Domain\ValueObject\Mandate\Power;
use App\Domain\ValueObject\Shared\Day;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * The express delegation of one power by the holder of a mandate to another person (LOT 01,
 * step 3): for a stated object, from a proof whose reference is kept, for a limited time, and
 * revocable. It is always given from a mandate, so a delegate cannot delegate in turn; it lapses
 * with the mandate it comes from.
 */
class Delegation
{
    /** Concurrency token: the persistence layer increments it on each write and refuses a write made on a stale copy (ADR 0024). */
    private int $version = 1;

    private ?\DateTimeImmutable $revokedAt = null;
    private ?AccountId $revokedBy = null;

    private function __construct(
        private DelegationId $id,
        private StructureId $structureId,
        private MandateId $mandateId,
        private AccountId $delegatorId,
        private AccountId $delegateId,
        private Power $power,
        private Label $object,
        private Label $reference,
        private Day $startsOn,
        private Day $endsOn,
        private \DateTimeImmutable $grantedAt,
    ) {}

    /**
     * @throws ActionNotAllowedException when the holder of the mandate delegates to themselves
     * @throws InvalidMandateException   when the mandate does not hold the power, or the period is not valid
     */
    public static function grant(DelegationId $id, Mandate $mandate, AccountId $delegateId, Power $power, Label $object, Label $reference, Day $startsOn, Day $endsOn, \DateTimeImmutable $now): self
    {
        if (!$mandate->confers($power, $now)) {
            throw InvalidMandateException::powerNotHeld();
        }
        if ($delegateId->equals($mandate->accountId())) {
            throw ActionNotAllowedException::selfDelegation();
        }
        if ($endsOn->isBefore($startsOn) || $endsOn->isBefore(Day::of($now))) {
            throw InvalidMandateException::period();
        }
        $term = $mandate->endsOn();
        if (null !== $term && $term->isBefore($endsOn)) {
            throw InvalidMandateException::beyondTheMandate();
        }

        return new self($id, $mandate->structureId(), $mandate->id(), $mandate->accountId(), $delegateId, $power, $object, $reference, $startsOn, $endsOn, $now);
    }

    /**
     * @throws InvalidMandateException when it is already revoked
     */
    public function revoke(AccountId $by, \DateTimeImmutable $now): void
    {
        if (null !== $this->revokedAt) {
            throw InvalidMandateException::delegationAlreadyRevoked();
        }
        $this->revokedAt = $now;
        $this->revokedBy = $by;
    }

    /**
     * In its period and not revoked. The mandate it comes from must also still give the power.
     */
    public function isInForceAt(\DateTimeImmutable $now): bool
    {
        $today = Day::of($now);

        return null === $this->revokedAt && !$today->isBefore($this->startsOn) && !$this->endsOn->isBefore($today);
    }

    /**
     * revoked, expired, upcoming or in_force (without looking at the mandate it comes from).
     */
    public function statusAt(\DateTimeImmutable $now): string
    {
        if (null !== $this->revokedAt) {
            return 'revoked';
        }
        $today = Day::of($now);
        if ($this->endsOn->isBefore($today)) {
            return 'expired';
        }

        return $today->isBefore($this->startsOn) ? 'upcoming' : 'in_force';
    }

    public function id(): DelegationId
    {
        return $this->id;
    }

    public function structureId(): StructureId
    {
        return $this->structureId;
    }

    public function mandateId(): MandateId
    {
        return $this->mandateId;
    }

    public function delegatorId(): AccountId
    {
        return $this->delegatorId;
    }

    public function delegateId(): AccountId
    {
        return $this->delegateId;
    }

    public function power(): Power
    {
        return $this->power;
    }

    public function object(): Label
    {
        return $this->object;
    }

    public function reference(): Label
    {
        return $this->reference;
    }

    public function startsOn(): Day
    {
        return $this->startsOn;
    }

    public function endsOn(): Day
    {
        return $this->endsOn;
    }

    public function grantedAt(): \DateTimeImmutable
    {
        return $this->grantedAt;
    }

    public function revokedAt(): ?\DateTimeImmutable
    {
        return $this->revokedAt;
    }

    public function revokedBy(): ?AccountId
    {
        return $this->revokedBy;
    }
}
