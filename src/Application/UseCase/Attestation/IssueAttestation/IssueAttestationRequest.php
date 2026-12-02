<?php

declare(strict_types=1);

namespace App\Application\UseCase\Attestation\IssueAttestation;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class IssueAttestationRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $structureId,
        public string $accountId,
    ) {}
}
