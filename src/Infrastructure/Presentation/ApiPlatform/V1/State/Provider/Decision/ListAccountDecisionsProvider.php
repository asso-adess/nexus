<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Decision;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Decision\ListAccountDecisions\ListAccountDecisionsRequest;
use App\Application\UseCase\Decision\ListAccountDecisions\ListAccountDecisionsUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Decision\DecisionRecordOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProviderInterface<DecisionRecordOutput>
 */
final readonly class ListAccountDecisionsProvider implements ProviderInterface
{
    public function __construct(
        private ListAccountDecisionsUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{accountId?: string} $uriVariables
     *
     * @return list<DecisionRecordOutput>
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): array
    {
        return array_map(DecisionRecordOutput::fromReadModel(...), $this->useCase->execute(new ListAccountDecisionsRequest($this->currentUser->id(), $uriVariables['accountId'] ?? ''))->readModel);
    }
}
