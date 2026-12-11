<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Ai;

use App\Domain\ValueObject\IdentifierInterface;
use App\Domain\ValueObject\IdentifierTrait;

final readonly class AiSuggestionId implements IdentifierInterface
{
    use IdentifierTrait;
}
