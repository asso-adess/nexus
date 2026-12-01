<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Ai\AiSuggestionId;

/**
 * @extends AbstractIdentifierType<AiSuggestionId>
 */
final class AiSuggestionIdType extends AbstractIdentifierType
{
    protected function create(string $value): AiSuggestionId
    {
        return AiSuggestionId::make($value);
    }
}
