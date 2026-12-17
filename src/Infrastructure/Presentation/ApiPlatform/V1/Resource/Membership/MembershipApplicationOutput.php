<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Membership;

use App\Domain\ReadModel\Membership\MembershipApplicationDetails;

final readonly class MembershipApplicationOutput
{
    public function __construct(
        public string $id,
        public string $accountId,
        public string $applicantName,
        public string $structureId,
        public string $motivation,
        public string $status,
        public string $createdAt,
        public ?string $decidedAt,
    ) {}

    public static function fromReadModel(MembershipApplicationDetails $application): self
    {
        return new self($application->id, $application->accountId, $application->applicantName, $application->structureId, $application->motivation, $application->status, $application->createdAt->format(\DATE_ATOM), $application->decidedAt?->format(\DATE_ATOM));
    }
}
