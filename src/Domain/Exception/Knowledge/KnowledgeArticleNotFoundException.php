<?php

declare(strict_types=1);

namespace App\Domain\Exception\Knowledge;

use App\Domain\Exception\NotFoundException;

/**
 * Also raised when the reader may not read the article: its existence is not disclosed.
 */
final class KnowledgeArticleNotFoundException extends NotFoundException
{
    public static function withId(string $id): self
    {
        return new self(\sprintf('Knowledge article "%s" not found.', $id));
    }
}
