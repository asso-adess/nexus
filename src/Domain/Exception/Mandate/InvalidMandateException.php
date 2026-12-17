<?php

declare(strict_types=1);

namespace App\Domain\Exception\Mandate;

use App\Domain\Exception\InvalidDataException;

final class InvalidMandateException extends InvalidDataException
{
    public static function period(): self
    {
        return new self('The period is not valid: it ends before it starts, or it is already over.');
    }

    public static function alreadyEnded(): self
    {
        return new self('This mandate has already ended.');
    }

    public static function unknownFunction(): self
    {
        return new self('Unknown function: it is not in the reference list.');
    }

    public static function functionNotInThisStructure(): self
    {
        return new self('This function does not exist in this type of structure.');
    }

    public static function unknownBasis(): self
    {
        return new self('The basis must be acts_in_force or target_2027.');
    }

    public static function inactiveAccount(): self
    {
        return new self('Only an active account can be recorded as holding a function or a delegation.');
    }

    public static function unknownPower(): self
    {
        return new self('Unknown power: it is not in the list of the powers that can be delegated.');
    }

    public static function powerNotHeld(): self
    {
        return new self('Only the holder of a mandate in force that gives this power can delegate it: a delegate does not delegate in turn.');
    }

    public static function beyondTheMandate(): self
    {
        return new self('A delegation does not last longer than the mandate it comes from.');
    }

    public static function delegationAlreadyRevoked(): self
    {
        return new self('This delegation is already revoked.');
    }
}
