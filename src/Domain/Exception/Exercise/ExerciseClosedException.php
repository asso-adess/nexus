<?php

declare(strict_types=1);

namespace App\Domain\Exception\Exercise;

use App\Domain\Exception\InvalidDataException;

final class ExerciseClosedException extends InvalidDataException
{
    public static function finished(): self
    {
        return new self('This exercise is finished.');
    }

    public static function notRunning(): self
    {
        return new self('Injects are released while the exercise is running.');
    }

    public static function notFinished(): self
    {
        return new self('Lessons are recorded once the exercise is finished.');
    }

    public static function alreadyReleased(): self
    {
        return new self('This inject has already been released.');
    }
}
