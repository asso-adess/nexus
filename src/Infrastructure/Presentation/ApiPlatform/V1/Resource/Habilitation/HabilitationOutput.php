<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Habilitation;

use App\Domain\ReadModel\Habilitation\HabilitationDetails;

final readonly class HabilitationOutput
{
    public function __construct(
        public string $id,
        public string $accountId,
        public string $accountName,
        public string $structureId,
        public string $structureCode,
        public string $role,
        public string $grantedAt,
    ) {}

    public static function fromReadModel(HabilitationDetails $habilitation): self
    {
        return new self($habilitation->id, $habilitation->accountId, $habilitation->accountName, $habilitation->structureId, $habilitation->structureCode, $habilitation->role, $habilitation->grantedAt->format(\DATE_ATOM));
    }
}
