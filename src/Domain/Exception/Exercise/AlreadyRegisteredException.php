<?php

declare(strict_types=1);

namespace App\Domain\Exception\Exercise;

use App\Domain\Exception\AlreadyExistException;

final class AlreadyRegisteredException extends AlreadyExistException
{
    public static function create(): self
    {
        return new self('This member is already registered to this exercise.');
    }
}
