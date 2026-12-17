<?php

declare(strict_types=1);

namespace App\Domain\Exception\Account;

use App\Domain\Exception\AlreadyExistException;

final class SecondFactorAlreadyActiveException extends AlreadyExistException
{
    public static function create(): self
    {
        return new self('The second factor is already active on this account: deactivate it first.');
    }
}
