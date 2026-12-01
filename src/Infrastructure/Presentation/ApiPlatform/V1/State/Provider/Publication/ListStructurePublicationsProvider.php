<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Publication;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Publication\ListStructurePublications\ListStructurePublicationsRequest;
use App\Application\UseCase\Publication\ListStructurePublications\ListStructurePublicationsUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication\PublicationOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProviderInterface<PublicationOutput>
 */
final readonly class ListStructurePublicationsProvider implements ProviderInterface
{
    public function __construct(
        private ListStructurePublicationsUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{structureId?: string} $uriVariables
     *
     * @return list<PublicationOutput>
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): array
    {
        return array_map(PublicationOutput::fromReadModel(...), $this->useCase->execute(new ListStructurePublicationsRequest($this->currentUser->id(), $uriVariables['structureId'] ?? ''))->readModel->publications);
    }
}
