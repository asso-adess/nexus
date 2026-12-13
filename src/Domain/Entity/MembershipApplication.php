<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Exception\Membership\ApplicationAlreadyDecidedException;
use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Membership\ApplicationStatus;
use App\Domain\ValueObject\Membership\MembershipApplicationId;
use App\Domain\ValueObject\Shared\Text;
use App\Domain\ValueObject\Structure\StructureId;

/**
 * A request to join a national association, decided by one of its administrators.
 */
final class MembershipApplication
{
    /** Concurrency token: the persistence layer increments it on each write and refuses a write made on a stale copy (ADR 0024). */
    private int $version = 1;

    private ApplicationStatus $status = ApplicationStatus::Pending;
    private ?AccountId $decidedBy = null;
    private ?\DateTimeImmutable $decidedAt = null;

    public function __construct(
        private MembershipApplicationId $id,
        private AccountId $accountId,
        private StructureId $structureId,
        private Text $motivation,
        private \DateTimeImmutable $createdAt,
    ) {}

    /**
     * @throws ApplicationAlreadyDecidedException
     */
    public function accept(AccountId $decidedBy, \DateTimeImmutable $now): void
    {
        $this->decide(ApplicationStatus::Accepted, $decidedBy, $now);
    }

    /**
     * @throws ApplicationAlreadyDecidedException
     */
    public function reject(AccountId $decidedBy, \DateTimeImmutable $now): void
    {
        $this->decide(ApplicationStatus::Rejected, $decidedBy, $now);
    }

    /**
     * @throws ApplicationAlreadyDecidedException
     */
    private function decide(ApplicationStatus $status, AccountId $decidedBy, \DateTimeImmutable $now): void
    {
        if (ApplicationStatus::Pending !== $this->status) {
            throw ApplicationAlreadyDecidedException::create();
        }
        $this->status = $status;
        $this->decidedBy = $decidedBy;
        $this->decidedAt = $now;
    }

    public function id(): MembershipApplicationId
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

    public function motivation(): Text
    {
        return $this->motivation;
    }

    public function status(): ApplicationStatus
    {
        return $this->status;
    }

    public function decidedBy(): ?AccountId
    {
        return $this->decidedBy;
    }

    public function decidedAt(): ?\DateTimeImmutable
    {
        return $this->decidedAt;
    }

    public function createdAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }
}
