<?php

declare(strict_types=1);

namespace App\Application\UseCase\Exercise\GetExercise;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Exercise\ExerciseDetails;

final readonly class GetExerciseResponse implements UseCaseResponseInterface
{
    public function __construct(
        public ExerciseDetails $readModel,
    ) {}
}
