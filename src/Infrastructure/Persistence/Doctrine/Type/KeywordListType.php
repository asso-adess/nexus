<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Shared\KeywordList;

/**
 * Stores a KeywordList as comma-separated keywords.
 *
 * @extends AbstractStringValueType<KeywordList>
 */
final class KeywordListType extends AbstractStringValueType
{
    protected function fromString(string $value): KeywordList
    {
        return KeywordList::fromString($value);
    }

    protected function valueClass(): string
    {
        return KeywordList::class;
    }
}
