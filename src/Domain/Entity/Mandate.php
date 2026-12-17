<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Exception\Mandate\InvalidMandateException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Mandate\MandateBasis;
use App\Domain\ValueObject\Mandate\MandateFunction;
use App\Domain\ValueObject\Mandate\MandateId;
use App\Domain\ValueObject\Mandate\Power;
use App\Domain\ValueObject\Shared\Day;
use App\Domain\ValueObject\Shared\Label;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * A function held by a person in a structure (LOT 01, step 3): a statutory mandate (president,
 * treasurer, board member...) or a responsibility entrusted to them. It is recorded from a proof of
 * designation, which the platform keeps the reference of and never invents. It is distinct from the
 * membership, from the habilitation and from the account: suspending an account or an access does
 * not end a mandate, only a recorded decision does.
 */
class Mandate
{
    /** Concurrency token: the persistence layer increments it on each write and refuses a write made on a stale copy (ADR 0024). */
    private int $version = 1;

    private ?\DateTimeImmutable $endedAt = null;
    private ?AccountId $endedBy = null;
    private ?Label $endReference = null;

    private function __construct(
        private MandateId $id,
        private AccountId $accountId,
        private StructureId $structureId,
        private MandateFunction $function,
        private MandateBasis $basis,
        private Label $designationReference,
        private Day $startsOn,
        private ?Day $endsOn,
        private bool $signingPower,
        private AccountId $recordedBy,
        private \DateTimeImmutable $recordedAt,
    ) {}

    /**
     * @throws InvalidMandateException when the term ends before it starts
     */
    public static function record(MandateId $id, AccountId $accountId, StructureId $structureId, MandateFunction $function, MandateBasis $basis, Label $designationReference, Day $startsOn, ?Day $endsOn, bool $signingPower, AccountId $recordedBy, \DateTimeImmutable $now): self
    {
        if (null !== $endsOn && $endsOn->isBefore($startsOn)) {
            throw InvalidMandateException::period();
        }

        return new self($id, $accountId, $structureId, $function, $basis, $designationReference, $startsOn, $endsOn, $signingPower, $recordedBy, $now);
    }

    /**
     * The end of the mandate before its term (resignation, revocation, replacement), from the
     * decision whose reference is kept.
     *
     * @throws InvalidMandateException when it has already ended
     */
    public function end(AccountId $by, Label $reference, \DateTimeImmutable $now): void
    {
        if (null !== $this->endedAt) {
            throw InvalidMandateException::alreadyEnded();
        }
        $this->endedAt = $now;
        $this->endedBy = $by;
        $this->endReference = $reference;
    }

    /**
     * In its term and not ended.
     */
    public function isInForceAt(\DateTimeImmutable $now): bool
    {
        $today = Day::of($now);

        return null === $this->endedAt && !$today->isBefore($this->startsOn) && (null === $this->endsOn || !$this->endsOn->isBefore($today));
    }

    /**
     * Whether the mandate gives the power today: in force, on the acts in force, and for a
     * function that holds it. A mandate prepared on the 2027 target texts gives none.
     */
    public function confers(Power $power, \DateTimeImmutable $now): bool
    {
        return MandateBasis::ActsInForce === $this->basis && $this->isInForceAt($now) && $power->isHeldBy($this->function);
    }

    /**
     * prepared (2027 target texts), ended, expired, upcoming or in_force.
     */
    public function statusAt(\DateTimeImmutable $now): string
    {
        if (null !== $this->endedAt) {
            return 'ended';
        }
        $today = Day::of($now);
        if (null !== $this->endsOn && $this->endsOn->isBefore($today)) {
            return 'expired';
        }
        if (MandateBasis::Target2027 === $this->basis) {
            return 'prepared';
        }

        return $today->isBefore($this->startsOn) ? 'upcoming' : 'in_force';
    }

    public function id(): MandateId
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

    public function function(): MandateFunction
    {
        return $this->function;
    }

    public function basis(): MandateBasis
    {
        return $this->basis;
    }

    public function designationReference(): Label
    {
        return $this->designationReference;
    }

    public function startsOn(): Day
    {
        return $this->startsOn;
    }

    public function endsOn(): ?Day
    {
        return $this->endsOn;
    }

    public function hasSigningPower(): bool
    {
        return $this->signingPower;
    }

    public function recordedBy(): AccountId
    {
        return $this->recordedBy;
    }

    public function recordedAt(): \DateTimeImmutable
    {
        return $this->recordedAt;
    }

    public function endedAt(): ?\DateTimeImmutable
    {
        return $this->endedAt;
    }

    public function endedBy(): ?AccountId
    {
        return $this->endedBy;
    }

    public function endReference(): ?Label
    {
        return $this->endReference;
    }
}
