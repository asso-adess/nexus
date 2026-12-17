<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Project;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Project\GetProject\GetProjectRequest;
use App\Application\UseCase\Project\GetProject\GetProjectUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Project\ProjectOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProviderInterface<ProjectOutput>
 */
final readonly class GetProjectProvider implements ProviderInterface
{
    public function __construct(
        private GetProjectUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): ProjectOutput
    {
        return ProjectOutput::fromReadModel($this->useCase->execute(new GetProjectRequest($this->currentUser->id(), $uriVariables['id'] ?? ''))->readModel);
    }
}
