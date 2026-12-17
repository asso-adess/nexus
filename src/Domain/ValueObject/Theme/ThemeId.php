<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Theme;

use App\Domain\ValueObject\IdentifierInterface;
use App\Domain\ValueObject\IdentifierTrait;

final readonly class ThemeId implements IdentifierInterface
{
    use IdentifierTrait;
}
