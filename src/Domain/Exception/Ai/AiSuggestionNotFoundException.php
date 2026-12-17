<?php

declare(strict_types=1);

namespace App\Domain\Exception\Ai;

use App\Domain\Exception\NotFoundException;

final class AiSuggestionNotFoundException extends NotFoundException
{
    public static function withId(string $id): self
    {
        return new self(\sprintf('AI suggestion "%s" not found.', $id));
    }
}
