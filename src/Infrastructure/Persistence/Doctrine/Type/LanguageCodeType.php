<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Shared\LanguageCode;

/**
 * @extends AbstractStringValueType<LanguageCode>
 */
final class LanguageCodeType extends AbstractStringValueType
{
    protected function fromString(string $value): LanguageCode
    {
        return new LanguageCode($value);
    }

    protected function valueClass(): string
    {
        return LanguageCode::class;
    }
}
