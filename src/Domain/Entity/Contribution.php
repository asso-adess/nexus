<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Exception\Contribution\InvalidContributionException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Contribution\ContributionId;
use App\Domain\ValueObject\Contribution\ContributionStatus;
use App\Domain\ValueObject\Contribution\Duration;
use App\Domain\ValueObject\Mission\MissionId;
use App\Domain\ValueObject\Shared\Text;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * Time a volunteer declares having given to a mission, validated or rejected once by a coordinator.
 */
final class Contribution
{
    /** Concurrency token: the persistence layer increments it on each write and refuses a write made on a stale copy (ADR 0024). */
    private int $version = 1;

    private ContributionStatus $status = ContributionStatus::Declared;
    private ?AccountId $reviewedBy = null;
    private ?\DateTimeImmutable $reviewedAt = null;

    public function __construct(
        private ContributionId $id,
        private MissionId $missionId,
        private StructureId $structureId,
        private AccountId $accountId,
        private Duration $duration,
        private Text $description,
        private \DateTimeImmutable $declaredAt,
    ) {}

    /**
     * @throws InvalidContributionException
     */
    public function validate(AccountId $reviewer, \DateTimeImmutable $now): void
    {
        $this->review(ContributionStatus::Validated, $reviewer, $now);
    }

    /**
     * @throws InvalidContributionException
     */
    public function reject(AccountId $reviewer, \DateTimeImmutable $now): void
    {
        $this->review(ContributionStatus::Rejected, $reviewer, $now);
    }

    /**
     * @throws InvalidContributionException
     */
    private function review(ContributionStatus $status, AccountId $reviewer, \DateTimeImmutable $now): void
    {
        if ($reviewer->equals($this->accountId)) {
            throw InvalidContributionException::ownContribution();
        }
        if (ContributionStatus::Declared !== $this->status) {
            throw InvalidContributionException::alreadyReviewed();
        }
        $this->status = $status;
        $this->reviewedBy = $reviewer;
        $this->reviewedAt = $now;
    }

    public function id(): ContributionId
    {
        return $this->id;
    }

    public function missionId(): MissionId
    {
        return $this->missionId;
    }

    public function structureId(): StructureId
    {
        return $this->structureId;
    }

    public function accountId(): AccountId
    {
        return $this->accountId;
    }

    public function duration(): Duration
    {
        return $this->duration;
    }

    public function description(): Text
    {
        return $this->description;
    }

    public function status(): ContributionStatus
    {
        return $this->status;
    }

    public function reviewedBy(): ?AccountId
    {
        return $this->reviewedBy;
    }

    public function reviewedAt(): ?\DateTimeImmutable
    {
        return $this->reviewedAt;
    }

    public function declaredAt(): \DateTimeImmutable
    {
        return $this->declaredAt;
    }
}
