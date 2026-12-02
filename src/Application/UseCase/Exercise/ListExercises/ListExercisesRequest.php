<?php

declare(strict_types=1);

namespace App\Application\UseCase\Exercise\ListExercises;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class ListExercisesRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $structureId,
    ) {}
}
