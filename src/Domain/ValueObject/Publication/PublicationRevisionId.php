<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Publication;

use App\Domain\ValueObject\IdentifierInterface;
use App\Domain\ValueObject\IdentifierTrait;

final readonly class PublicationRevisionId implements IdentifierInterface
{
    use IdentifierTrait;
}
