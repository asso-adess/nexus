<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Membership;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Membership\ListApplications\ListApplicationsRequest;
use App\Application\UseCase\Membership\ListApplications\ListApplicationsUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Membership\MembershipApplicationOutput;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\QueryParameters;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProviderInterface<MembershipApplicationOutput>
 */
final readonly class ListApplicationsProvider implements ProviderInterface
{
    public function __construct(
        private ListApplicationsUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{structureId?: string} $uriVariables
     *
     * @return list<MembershipApplicationOutput>
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): array
    {
        return array_map(MembershipApplicationOutput::fromReadModel(...), $this->useCase->execute(new ListApplicationsRequest(
            $this->currentUser->id(),
            $uriVariables['structureId'] ?? '',
            QueryParameters::fromContext($context)->string('status'),
        ))->readModel);
    }
}
