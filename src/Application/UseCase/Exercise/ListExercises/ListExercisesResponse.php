<?php

declare(strict_types=1);

namespace App\Application\UseCase\Exercise\ListExercises;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Exercise\ExerciseBoard;

final readonly class ListExercisesResponse implements UseCaseResponseInterface
{
    public function __construct(
        public ExerciseBoard $readModel,
    ) {}
}
