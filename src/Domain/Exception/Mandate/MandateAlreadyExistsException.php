<?php

declare(strict_types=1);

namespace App\Domain\Exception\Mandate;

use App\Domain\Exception\AlreadyExistException;

final class MandateAlreadyExistsException extends AlreadyExistException
{
    public static function sameHolder(): self
    {
        return new self('This person already holds this function in the structure: end the current mandate first.');
    }

    public static function functionAlreadyHeld(): self
    {
        return new self('This function is held by one person at a time, and someone holds it in the structure: end the current mandate first.');
    }

    public static function sameDelegation(): self
    {
        return new self('This person already holds a delegation of this power in the structure: revoke it first.');
    }
}
