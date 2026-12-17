<?php

declare(strict_types=1);

namespace App\Domain\Exception\Attestation;

use App\Domain\Exception\NotFoundException;

final class AttestationNotFoundException extends NotFoundException
{
    public static function withCode(): self
    {
        return new self('No attestation matches this verification code.');
    }
}
