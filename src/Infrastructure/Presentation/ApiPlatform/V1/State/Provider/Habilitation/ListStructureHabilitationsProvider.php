<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Habilitation;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Habilitation\ListStructureHabilitations\ListStructureHabilitationsRequest;
use App\Application\UseCase\Habilitation\ListStructureHabilitations\ListStructureHabilitationsUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Habilitation\HabilitationOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProviderInterface<HabilitationOutput>
 */
final readonly class ListStructureHabilitationsProvider implements ProviderInterface
{
    public function __construct(
        private ListStructureHabilitationsUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{structureId?: string} $uriVariables
     *
     * @return list<HabilitationOutput>
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): array
    {
        return array_map(HabilitationOutput::fromReadModel(...), $this->useCase->execute(new ListStructureHabilitationsRequest($this->currentUser->id(), $uriVariables['structureId'] ?? ''))->readModel);
    }
}
