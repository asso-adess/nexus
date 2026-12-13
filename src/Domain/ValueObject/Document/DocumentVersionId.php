<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Document;

use App\Domain\ValueObject\IdentifierInterface;
use App\Domain\ValueObject\IdentifierTrait;

final readonly class DocumentVersionId implements IdentifierInterface
{
    use IdentifierTrait;
}
