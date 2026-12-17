<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Contribution;

use App\Domain\ReadModel\Contribution\ContributionDetails;

final readonly class ContributionOutput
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
        public string $declaredAt,
    ) {}

    public static function fromReadModel(ContributionDetails $contribution): self
    {
        return new self($contribution->id, $contribution->missionId, $contribution->missionTitle, $contribution->accountId, $contribution->memberName, $contribution->minutes, $contribution->description, $contribution->status, $contribution->declaredAt->format(\DATE_ATOM));
    }
}
