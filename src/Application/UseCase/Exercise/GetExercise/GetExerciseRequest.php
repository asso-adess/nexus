<?php

declare(strict_types=1);

namespace App\Application\UseCase\Exercise\GetExercise;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class GetExerciseRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $exerciseId,
    ) {}
}
