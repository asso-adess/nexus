<?php

declare(strict_types=1);

namespace App\Application\UseCase\Attestation\VerifyAttestation;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Attestation\AttestationDetails;

final readonly class VerifyAttestationResponse implements UseCaseResponseInterface
{
    public function __construct(
        public AttestationDetails $readModel,
    ) {}
}
