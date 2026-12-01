<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Attestation;

use App\Domain\ReadModel\Attestation\AttestationDetails;

final readonly class AttestationOutput
{
    /**
     * @param list<string> $verifiedSkills
     */
    public function __construct(
        public string $code,
        public string $holderName,
        public string $structureName,
        public int $validatedMinutes,
        public array $verifiedSkills,
        public string $issuedOn,
    ) {}

    public static function fromReadModel(AttestationDetails $attestation): self
    {
        return new self($attestation->code, $attestation->holderName, $attestation->structureName, $attestation->validatedMinutes, $attestation->verifiedSkills, $attestation->issuedAt->format('Y-m-d'));
    }
}
