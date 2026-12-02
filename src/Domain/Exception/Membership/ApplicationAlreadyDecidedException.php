<?php

declare(strict_types=1);

namespace App\Domain\Exception\Membership;

use App\Domain\Exception\InvalidDataException;

final class ApplicationAlreadyDecidedException extends InvalidDataException
{
    public static function create(): self
    {
        return new self('This membership application has already been decided.');
    }
}
