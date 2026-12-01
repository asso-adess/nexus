<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Exercise;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Exercise\PlanExercise\PlanExerciseRequest;
use App\Application\UseCase\Exercise\PlanExercise\PlanExerciseUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Exercise\ExerciseOutput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Exercise\PlanExerciseInput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<PlanExerciseInput, ExerciseOutput>
 */
final readonly class PlanExerciseProcessor implements ProcessorInterface
{
    public function __construct(
        private PlanExerciseUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{structureId?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): ExerciseOutput
    {
        return ExerciseOutput::fromReadModel($this->useCase->execute(new PlanExerciseRequest($this->currentUser->id(), $uriVariables['structureId'] ?? '', $data->title, $data->scenario, $data->scheduledOn))->readModel);
    }
}
