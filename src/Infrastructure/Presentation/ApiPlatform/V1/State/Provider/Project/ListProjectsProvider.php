<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Project;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Project\ListProjects\ListProjectsRequest;
use App\Application\UseCase\Project\ListProjects\ListProjectsUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Project\ProjectOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProviderInterface<ProjectOutput>
 */
final readonly class ListProjectsProvider implements ProviderInterface
{
    public function __construct(
        private ListProjectsUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{structureId?: string} $uriVariables
     *
     * @return list<ProjectOutput>
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): array
    {
        return array_map(ProjectOutput::fromReadModel(...), $this->useCase->execute(new ListProjectsRequest($this->currentUser->id(), $uriVariables['structureId'] ?? ''))->readModel->projects);
    }
}
