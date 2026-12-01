<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Contribution;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Contribution\ListMyContributions\ListMyContributionsRequest;
use App\Application\UseCase\Contribution\ListMyContributions\ListMyContributionsUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Contribution\ContributionOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProviderInterface<ContributionOutput>
 */
final readonly class MyContributionsProvider implements ProviderInterface
{
    public function __construct(
        private ListMyContributionsUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @return list<ContributionOutput>
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): array
    {
        return array_map(ContributionOutput::fromReadModel(...), $this->useCase->execute(new ListMyContributionsRequest($this->currentUser->id()))->readModel->contributions);
    }
}
