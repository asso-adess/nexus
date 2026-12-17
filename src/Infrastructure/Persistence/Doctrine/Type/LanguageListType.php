<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Shared\LanguageList;

/**
 * @extends AbstractStringValueType<LanguageList>
 */
final class LanguageListType extends AbstractStringValueType
{
    protected function fromString(string $value): LanguageList
    {
        return LanguageList::fromString($value);
    }

    protected function valueClass(): string
    {
        return LanguageList::class;
    }
}
