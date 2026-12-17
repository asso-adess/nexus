<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Mandate;

use App\Domain\ValueObject\IdentifierInterface;
use App\Domain\ValueObject\IdentifierTrait;

final readonly class MandateId implements IdentifierInterface
{
    use IdentifierTrait;
}
