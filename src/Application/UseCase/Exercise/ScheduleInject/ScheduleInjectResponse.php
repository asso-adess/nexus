<?php

declare(strict_types=1);

namespace App\Application\UseCase\Exercise\ScheduleInject;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Exercise\ExerciseDetails;

final readonly class ScheduleInjectResponse implements UseCaseResponseInterface
{
    public function __construct(
        public ExerciseDetails $readModel,
    ) {}
}
