<?php

declare(strict_types=1);

namespace App\Domain\Exception\Mission;

use App\Domain\Exception\AlreadyExistException;

final class AlreadyParticipatingException extends AlreadyExistException
{
    public static function create(): self
    {
        return new self('This member already applied or is already assigned to this mission.');
    }
}
