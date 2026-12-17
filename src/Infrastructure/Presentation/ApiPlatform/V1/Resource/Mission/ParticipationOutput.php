<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Mission;

use App\Domain\ReadModel\Mission\ParticipationDetails;

final readonly class ParticipationOutput
{
    public function __construct(
        public string $id,
        public string $missionId,
        public string $accountId,
        public string $status,
    ) {}

    public static function fromReadModel(ParticipationDetails $participation): self
    {
        return new self($participation->id, $participation->missionId, $participation->accountId, $participation->status);
    }
}
