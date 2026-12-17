<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Exercise;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Exercise\ListExercises\ListExercisesRequest;
use App\Application\UseCase\Exercise\ListExercises\ListExercisesUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Exercise\ExerciseSummaryOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProviderInterface<ExerciseSummaryOutput>
 */
final readonly class ListExercisesProvider implements ProviderInterface
{
    public function __construct(
        private ListExercisesUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{structureId?: string} $uriVariables
     *
     * @return list<ExerciseSummaryOutput>
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): array
    {
        return array_map(ExerciseSummaryOutput::fromReadModel(...), $this->useCase->execute(new ListExercisesRequest($this->currentUser->id(), $uriVariables['structureId'] ?? ''))->readModel->exercises);
    }
}
