<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Mission;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Mission\ListProjectMissions\ListProjectMissionsRequest;
use App\Application\UseCase\Mission\ListProjectMissions\ListProjectMissionsUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Mission\MissionOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProviderInterface<MissionOutput>
 */
final readonly class ListProjectMissionsProvider implements ProviderInterface
{
    public function __construct(
        private ListProjectMissionsUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{projectId?: string} $uriVariables
     *
     * @return list<MissionOutput>
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): array
    {
        return array_map(MissionOutput::fromReadModel(...), $this->useCase->execute(new ListProjectMissionsRequest($this->currentUser->id(), $uriVariables['projectId'] ?? ''))->readModel->missions);
    }
}
