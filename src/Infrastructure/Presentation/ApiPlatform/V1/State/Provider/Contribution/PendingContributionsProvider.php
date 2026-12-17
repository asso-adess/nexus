<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Contribution;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Contribution\ListPendingContributions\ListPendingContributionsRequest;
use App\Application\UseCase\Contribution\ListPendingContributions\ListPendingContributionsUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Contribution\ContributionOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProviderInterface<ContributionOutput>
 */
final readonly class PendingContributionsProvider implements ProviderInterface
{
    public function __construct(
        private ListPendingContributionsUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{structureId?: string} $uriVariables
     *
     * @return list<ContributionOutput>
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): array
    {
        return array_map(ContributionOutput::fromReadModel(...), $this->useCase->execute(new ListPendingContributionsRequest($this->currentUser->id(), $uriVariables['structureId'] ?? ''))->readModel);
    }
}
