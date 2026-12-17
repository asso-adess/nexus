<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Exercise;

/**
 * Places of the "exercise" workflow: planned, then conducted (running), then finished.
 */
enum ExerciseStatus: string
{
    case Planned = 'planned';
    case Running = 'running';
    case Finished = 'finished';
}
