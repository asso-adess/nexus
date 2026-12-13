<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Document;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Document\GetDocument\GetDocumentRequest;
use App\Application\UseCase\Document\GetDocument\GetDocumentUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Document\DocumentOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProviderInterface<DocumentOutput>
 */
final readonly class GetDocumentProvider implements ProviderInterface
{
    public function __construct(
        private GetDocumentUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): DocumentOutput
    {
        return DocumentOutput::fromReadModel($this->useCase->execute(new GetDocumentRequest($this->currentUser->id(), $uriVariables['id'] ?? ''))->readModel);
    }
}
