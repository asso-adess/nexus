<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\ValueObject\Account\AccountId;
use App\Domain\ValueObject\Study\StudyContributorId;
use App\Domain\ValueObject\Study\StudyId;

/**
 * A member of the structure who writes the analysis of a study with its lead.
 */
final readonly class StudyContributor
{
    public function __construct(
        private StudyContributorId $id,
        private StudyId $studyId,
        private AccountId $accountId,
        private \DateTimeImmutable $addedAt,
    ) {}

    public function id(): StudyContributorId
    {
        return $this->id;
    }

    public function studyId(): StudyId
    {
        return $this->studyId;
    }

    public function accountId(): AccountId
    {
        return $this->accountId;
    }

    public function addedAt(): \DateTimeImmutable
    {
        return $this->addedAt;
    }
}
