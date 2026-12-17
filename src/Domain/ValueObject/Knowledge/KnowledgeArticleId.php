<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Knowledge;

use App\Domain\ValueObject\IdentifierInterface;
use App\Domain\ValueObject\IdentifierTrait;

final readonly class KnowledgeArticleId implements IdentifierInterface
{
    use IdentifierTrait;
}
