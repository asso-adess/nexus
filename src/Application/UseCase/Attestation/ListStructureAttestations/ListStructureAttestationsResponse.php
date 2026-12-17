<?php

declare(strict_types=1);

namespace App\Application\UseCase\Attestation\ListStructureAttestations;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Attestation\StructureAttestations;

final readonly class ListStructureAttestationsResponse implements UseCaseResponseInterface
{
    public function __construct(
        public StructureAttestations $readModel,
    ) {}
}
