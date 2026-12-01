<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Membership;

use App\Domain\Entity\Account;
use App\Domain\Entity\MembershipApplication;

final readonly class MembershipApplicationDetails
{
    public function __construct(
        public string $id,
        public string $accountId,
        public string $applicantName,
        public string $structureId,
        public string $motivation,
        public string $status,
        public \DateTimeImmutable $createdAt,
        public ?\DateTimeImmutable $decidedAt,
    ) {}

    public static function of(MembershipApplication $application, Account $applicant): self
    {
        return new self(
            $application->id()->value(),
            $applicant->id()->value(),
            $applicant->displayName()->value(),
            $application->structureId()->value(),
            $application->motivation()->value(),
            $application->status()->value,
            $application->createdAt(),
            $application->decidedAt(),
        );
    }
}
