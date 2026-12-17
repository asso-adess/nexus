<?php

declare(strict_types=1);

namespace App\Domain\Exception\Account;

use App\Domain\Exception\InvalidDataException;

/**
 * A one-time password or recovery code that is wrong, expired or already used.
 */
final class InvalidSecondFactorException extends InvalidDataException
{
    public static function invalidCode(): self
    {
        return new self('The code is not valid, has expired or was already used.');
    }

    public static function notProposed(): self
    {
        return new self('Start the activation of the second factor first.');
    }

    public static function notActive(): self
    {
        return new self('The second factor is not active on this account.');
    }
}
