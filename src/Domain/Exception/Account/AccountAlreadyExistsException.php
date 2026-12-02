<?php

declare(strict_types=1);

namespace App\Domain\Exception\Account;

use App\Domain\Exception\AlreadyExistException;

final class AccountAlreadyExistsException extends AlreadyExistException
{
    public static function withEmail(): self
    {
        return new self('An account already uses this email address.');
    }
}
