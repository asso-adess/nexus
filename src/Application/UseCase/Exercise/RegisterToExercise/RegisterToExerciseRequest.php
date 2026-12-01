<?php

declare(strict_types=1);

namespace App\Application\UseCase\Exercise\RegisterToExercise;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class RegisterToExerciseRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $exerciseId,
    ) {}
}
