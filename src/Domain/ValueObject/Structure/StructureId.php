<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Structure;

use App\Domain\ValueObject\IdentifierInterface;
use App\Domain\ValueObject\IdentifierTrait;

final readonly class StructureId implements IdentifierInterface
{
    use IdentifierTrait;
}
