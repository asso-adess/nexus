<?php

declare(strict_types=1);

namespace App\Domain\Exception\Habilitation;

use App\Domain\Exception\InvalidDataException;

final class InvalidHabilitationException extends InvalidDataException
{
    public static function inactiveAccount(): self
    {
        return new self('Only an active account can be given an authorisation.');
    }

    public static function lastAdministrator(): self
    {
        return new self('The last administrator of a structure cannot be removed.');
    }
}
