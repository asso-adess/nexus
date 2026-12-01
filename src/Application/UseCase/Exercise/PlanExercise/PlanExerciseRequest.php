<?php

declare(strict_types=1);

namespace App\Application\UseCase\Exercise\PlanExercise;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class PlanExerciseRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $structureId,
        public string $title,
        public string $scenario,
        public string $scheduledOn,
    ) {}
}
