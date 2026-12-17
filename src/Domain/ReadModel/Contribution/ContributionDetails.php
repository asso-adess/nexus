<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Contribution;

use App\Domain\Entity\Account;
use App\Domain\Entity\Contribution;
use App\Domain\Entity\Mission;

final readonly class ContributionDetails
{
    public function __construct(
        public string $id,
        public string $missionId,
        public string $missionTitle,
        public string $accountId,
        public string $memberName,
        public int $minutes,
        public string $description,
        public string $status,
        public \DateTimeImmutable $declaredAt,
    ) {}

    public static function of(Contribution $contribution, Mission $mission, Account $member): self
    {
        return new self(
            $contribution->id()->value(),
            $mission->id()->value(),
            $mission->title()->value(),
            $member->id()->value(),
            $member->displayName()->value(),
            $contribution->duration()->minutes(),
            $contribution->description()->value(),
            $contribution->status()->value,
            $contribution->declaredAt(),
        );
    }
}
