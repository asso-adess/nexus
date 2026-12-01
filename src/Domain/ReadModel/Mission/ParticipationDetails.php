<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Mission;

use App\Domain\Entity\Participation;

final readonly class ParticipationDetails
{
    public function __construct(
        public string $id,
        public string $missionId,
        public string $accountId,
        public string $status,
    ) {}

    public static function of(Participation $participation): self
    {
        return new self($participation->id()->value(), $participation->missionId()->value(), $participation->accountId()->value(), $participation->status()->value);
    }
}
