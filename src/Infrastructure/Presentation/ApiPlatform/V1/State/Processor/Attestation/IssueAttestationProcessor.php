<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Attestation;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Attestation\IssueAttestation\IssueAttestationRequest;
use App\Application\UseCase\Attestation\IssueAttestation\IssueAttestationUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Attestation\AttestationOutput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Attestation\IssueAttestationInput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<IssueAttestationInput, AttestationOutput>
 */
final readonly class IssueAttestationProcessor implements ProcessorInterface
{
    public function __construct(
        private IssueAttestationUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{structureId?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): AttestationOutput
    {
        return AttestationOutput::fromReadModel($this->useCase->execute(new IssueAttestationRequest($this->currentUser->id(), $uriVariables['structureId'] ?? '', $data->accountId))->readModel);
    }
}
