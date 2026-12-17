<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Media;

use App\Domain\ValueObject\IdentifierInterface;
use App\Domain\ValueObject\IdentifierTrait;

final readonly class MediaId implements IdentifierInterface
{
    use IdentifierTrait;
}
