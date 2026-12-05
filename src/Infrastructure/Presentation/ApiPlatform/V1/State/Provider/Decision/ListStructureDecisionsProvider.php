<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Decision;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Decision\ListStructureDecisions\ListStructureDecisionsRequest;
use App\Application\UseCase\Decision\ListStructureDecisions\ListStructureDecisionsUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Decision\DecisionRecordOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProviderInterface<DecisionRecordOutput>
 */
final readonly class ListStructureDecisionsProvider implements ProviderInterface
{
    public function __construct(
        private ListStructureDecisionsUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{structureId?: string} $uriVariables
     *
     * @return list<DecisionRecordOutput>
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): array
    {
        return array_map(DecisionRecordOutput::fromReadModel(...), $this->useCase->execute(new ListStructureDecisionsRequest($this->currentUser->id(), $uriVariables['structureId'] ?? ''))->readModel);
    }
}
