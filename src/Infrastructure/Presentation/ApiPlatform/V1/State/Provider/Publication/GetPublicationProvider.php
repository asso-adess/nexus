<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Publication;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Publication\GetPublication\GetPublicationRequest;
use App\Application\UseCase\Publication\GetPublication\GetPublicationUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication\PublicationEditorOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProviderInterface<PublicationEditorOutput>
 */
final readonly class GetPublicationProvider implements ProviderInterface
{
    public function __construct(
        private GetPublicationUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): PublicationEditorOutput
    {
        return PublicationEditorOutput::fromReadModel($this->useCase->execute(new GetPublicationRequest($this->currentUser->id(), $uriVariables['id'] ?? ''))->readModel);
    }
}
