<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Study;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Study\ListStudies\ListStudiesRequest;
use App\Application\UseCase\Study\ListStudies\ListStudiesUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Study\StudySummaryOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProviderInterface<StudySummaryOutput>
 */
final readonly class ListStudiesProvider implements ProviderInterface
{
    public function __construct(
        private ListStudiesUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{structureId?: string} $uriVariables
     *
     * @return list<StudySummaryOutput>
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): array
    {
        return array_map(StudySummaryOutput::fromReadModel(...), $this->useCase->execute(new ListStudiesRequest($this->currentUser->id(), $uriVariables['structureId'] ?? ''))->readModel->studies);
    }
}
