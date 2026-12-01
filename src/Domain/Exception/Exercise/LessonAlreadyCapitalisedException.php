<?php

declare(strict_types=1);

namespace App\Domain\Exception\Exercise;

use App\Domain\Exception\AlreadyExistException;

final class LessonAlreadyCapitalisedException extends AlreadyExistException
{
    public static function create(): self
    {
        return new self('This lesson has already been capitalised into a knowledge article.');
    }
}
