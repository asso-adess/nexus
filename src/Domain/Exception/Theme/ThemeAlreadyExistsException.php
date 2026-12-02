<?php

declare(strict_types=1);

namespace App\Domain\Exception\Theme;

use App\Domain\Exception\AlreadyExistException;

final class ThemeAlreadyExistsException extends AlreadyExistException
{
    public static function create(): self
    {
        return new self('A theme with this code already exists.');
    }
}
