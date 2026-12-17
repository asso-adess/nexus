<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Exercise;

use App\Domain\ValueObject\IdentifierInterface;
use App\Domain\ValueObject\IdentifierTrait;

final readonly class InjectId implements IdentifierInterface
{
    use IdentifierTrait;
}
