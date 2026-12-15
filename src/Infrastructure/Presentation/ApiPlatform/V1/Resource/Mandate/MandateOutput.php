<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Mandate;

use App\Domain\ReadModel\Mandate\MandateDetails;

final readonly class MandateOutput
{
    public function __construct(
        public string $id,
        public string $accountId,
        public string $accountName,
        public bool $accountActive,
        public string $structureId,
        public string $structureName,
        public string $function,
        public bool $statutory,
        public string $basis,
        public string $designationReference,
        public string $startsOn,
        public ?string $endsOn,
        public bool $signingPower,
        public string $status,
        public ?string $endReference,
        public string $recordedAt,
        public ?string $endedAt,
    ) {}

    public static function fromReadModel(MandateDetails $mandate): self
    {
        return new self(
            $mandate->id,
            $mandate->accountId,
            $mandate->accountName,
            $mandate->accountActive,
            $mandate->structureId,
            $mandate->structureName,
            $mandate->function,
            $mandate->statutory,
            $mandate->basis,
            $mandate->designationReference,
            $mandate->startsOn,
            $mandate->endsOn,
            $mandate->signingPower,
            $mandate->status,
            $mandate->endReference,
            $mandate->recordedAt->format(\DATE_ATOM),
            $mandate->endedAt?->format(\DATE_ATOM),
        );
    }
}
