<?php

declare(strict_types=1);

namespace App\Domain\Exception\Attestation;

use App\Domain\Exception\InvalidDataException;

final class NothingToAttestException extends InvalidDataException
{
    public static function noValidatedTime(): self
    {
        return new self('This member has no validated contribution in this structure yet.');
    }

    public static function notAMember(): self
    {
        return new self('Attestations are issued to members of the structure.');
    }
}
