<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Mandate;

use App\Domain\ValueObject\IdentifierInterface;
use App\Domain\ValueObject\IdentifierTrait;

final readonly class DelegationId implements IdentifierInterface
{
    use IdentifierTrait;
}
