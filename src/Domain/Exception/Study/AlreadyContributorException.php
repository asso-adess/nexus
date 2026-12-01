<?php

declare(strict_types=1);

namespace App\Domain\Exception\Study;

use App\Domain\Exception\AlreadyExistException;

final class AlreadyContributorException extends AlreadyExistException
{
    public static function create(): self
    {
        return new self('This member already contributes to the study.');
    }
}
