<?php

declare(strict_types=1);

namespace App\Application\UseCase\Attestation\ListMyAttestations;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Attestation\AttestationDetails;

final readonly class ListMyAttestationsResponse implements UseCaseResponseInterface
{
    /**
     * @param list<AttestationDetails> $readModel
     */
    public function __construct(
        public array $readModel,
    ) {}
}
