<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Exercise;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\Exercise\GetExercise\GetExerciseRequest;
use App\Application\UseCase\Exercise\GetExercise\GetExerciseUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Exercise\ExerciseOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProviderInterface<ExerciseOutput>
 */
final readonly class GetExerciseProvider implements ProviderInterface
{
    public function __construct(
        private GetExerciseUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): ExerciseOutput
    {
        return ExerciseOutput::fromReadModel($this->useCase->execute(new GetExerciseRequest($this->currentUser->id(), $uriVariables['id'] ?? ''))->readModel);
    }
}
