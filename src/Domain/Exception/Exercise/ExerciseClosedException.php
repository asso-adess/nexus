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
}
