<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Attestation;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Attestation\VerifyAttestation\VerifyAttestationRequest;
use App\Application\UseCase\Attestation\VerifyAttestation\VerifyAttestationUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Attestation\AttestationOutput;

/**
 * @implements ProviderInterface<AttestationOutput>
 */
final readonly class VerifyAttestationProvider implements ProviderInterface
{
    public function __construct(
        private VerifyAttestationUseCase $useCase,
    ) {}

    /**
     * @param array{code?: string} $uriVariables
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): AttestationOutput
    {
        return AttestationOutput::fromReadModel($this->useCase->execute(new VerifyAttestationRequest($uriVariables['code'] ?? ''))->readModel);
    }
}
