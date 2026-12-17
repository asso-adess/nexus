<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Attestation;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Attestation\ListMyAttestations\ListMyAttestationsRequest;
use App\Application\UseCase\Attestation\ListMyAttestations\ListMyAttestationsUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Attestation\AttestationOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProviderInterface<AttestationOutput>
 */
final readonly class MyAttestationsProvider implements ProviderInterface
{
    public function __construct(
        private ListMyAttestationsUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @return list<AttestationOutput>
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): array
    {
        return array_map(AttestationOutput::fromReadModel(...), $this->useCase->execute(new ListMyAttestationsRequest($this->currentUser->id()))->readModel);
    }
}
