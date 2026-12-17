<?php

declare(strict_types=1);

namespace App\Application\UseCase\Exercise\RegisterToExercise;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Exercise\ExerciseDetails;

final readonly class RegisterToExerciseResponse implements UseCaseResponseInterface
{
    public function __construct(
        public ExerciseDetails $readModel,
    ) {}
}
