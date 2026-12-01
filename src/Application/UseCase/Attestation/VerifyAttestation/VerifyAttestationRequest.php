<?php

declare(strict_types=1);

namespace App\Application\UseCase\Attestation\VerifyAttestation;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class VerifyAttestationRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $code,
    ) {}
}
