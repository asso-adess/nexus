<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Mandate;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Mandate\ListStructureMandates\ListStructureMandatesRequest;
use App\Application\UseCase\Mandate\ListStructureMandates\ListStructureMandatesUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Mandate\DelegationOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProviderInterface<DelegationOutput>
 */
final readonly class ListStructureDelegationsProvider implements ProviderInterface
{
    public function __construct(
        private ListStructureMandatesUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{structureId?: string} $uriVariables
     *
     * @return list<DelegationOutput>
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): array
    {
        return array_map(DelegationOutput::fromReadModel(...), $this->useCase->execute(new ListStructureMandatesRequest($this->currentUser->id(), $uriVariables['structureId'] ?? ''))->readModel->delegations);
    }
}
