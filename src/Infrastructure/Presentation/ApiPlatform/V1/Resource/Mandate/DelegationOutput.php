<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Mandate;

use App\Domain\ReadModel\Mandate\DelegationDetails;

final readonly class DelegationOutput
{
    public function __construct(
        public string $id,
        public string $structureId,
        public string $structureName,
        public string $mandateId,
        public string $delegatorId,
        public string $delegatorName,
        public string $delegateId,
        public string $delegateName,
        public string $power,
        public string $object,
        public string $reference,
        public string $startsOn,
        public string $endsOn,
        public string $status,
        public string $grantedAt,
        public ?string $revokedAt,
    ) {}

    public static function fromReadModel(DelegationDetails $delegation): self
    {
        return new self(
            $delegation->id,
            $delegation->structureId,
            $delegation->structureName,
            $delegation->mandateId,
            $delegation->delegatorId,
            $delegation->delegatorName,
            $delegation->delegateId,
            $delegation->delegateName,
            $delegation->power,
            $delegation->object,
            $delegation->reference,
            $delegation->startsOn,
            $delegation->endsOn,
            $delegation->status,
            $delegation->grantedAt->format(\DATE_ATOM),
            $delegation->revokedAt?->format(\DATE_ATOM),
        );
    }
}
