<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Exercise;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\UseCase\Exercise\ConductExercise\ConductExerciseRequest;
use App\Application\UseCase\Exercise\ConductExercise\ConductExerciseUseCase;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Exercise\ConductExerciseInput;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Exercise\ExerciseOutput;
use App\Infrastructure\Security\Symfony\CurrentUser;

/**
 * @implements ProcessorInterface<ConductExerciseInput, ExerciseOutput>
 */
final readonly class ConductExerciseProcessor implements ProcessorInterface
{
    public function __construct(
        private ConductExerciseUseCase $useCase,
        private CurrentUser $currentUser,
    ) {}

    /**
     * @param array{id?: string} $uriVariables
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): ExerciseOutput
    {
        return ExerciseOutput::fromReadModel($this->useCase->execute(new ConductExerciseRequest($this->currentUser->id(), $uriVariables['id'] ?? '', $data->transition))->readModel);
    }
}
