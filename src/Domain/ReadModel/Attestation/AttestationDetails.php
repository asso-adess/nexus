<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Attestation;

use App\Domain\Entity\Attestation;

/**
 * What an attestation certifies. It is also what the public verification shows: the holder's
 * name and nothing else about them (no email, no identifier).
 */
final readonly class AttestationDetails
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
        public \DateTimeImmutable $issuedAt,
    ) {}

    public static function of(Attestation $attestation): self
    {
        return new self($attestation->code()->value(), $attestation->holderName()->value(), $attestation->structureName()->value(), $attestation->validatedMinutes(), $attestation->verifiedSkills()->values(), $attestation->issuedAt());
    }
}
