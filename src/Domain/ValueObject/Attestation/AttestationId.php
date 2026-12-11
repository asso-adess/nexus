<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Attestation;

use App\Domain\ValueObject\IdentifierInterface;
use App\Domain\ValueObject\IdentifierTrait;

final readonly class AttestationId implements IdentifierInterface
{
    use IdentifierTrait;
}
