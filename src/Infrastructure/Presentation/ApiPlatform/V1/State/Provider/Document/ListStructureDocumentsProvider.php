<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Document;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Document\ListStructureDocuments\ListStructureDocumentsRequest;
use App\Application\UseCase\Document\ListStructureDocuments\ListStructureDocumentsUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Document\DocumentOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProviderInterface<DocumentOutput>
 */
final readonly class ListStructureDocumentsProvider implements ProviderInterface
{
    public function __construct(
        private ListStructureDocumentsUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{structureId?: string} $uriVariables
     *
     * @return list<DocumentOutput>
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): array
    {
        return array_map(DocumentOutput::fromReadModel(...), $this->useCase->execute(new ListStructureDocumentsRequest($this->currentUser->id(), $uriVariables['structureId'] ?? ''))->readModel);
    }
}
