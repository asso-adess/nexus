<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Shared\SlugList;

/**
 * @extends AbstractStringValueType<SlugList>
 */
final class SlugListType extends AbstractStringValueType
{
    protected function fromString(string $value): SlugList
    {
        return SlugList::fromString($value);
    }

    protected function valueClass(): string
    {
        return SlugList::class;
    }
}
