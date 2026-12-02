<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Shared\CountryCode;

/**
 * @extends AbstractStringValueType<CountryCode>
 */
final class CountryCodeType extends AbstractStringValueType
{
    protected function fromString(string $value): CountryCode
    {
        return new CountryCode($value);
    }

    protected function valueClass(): string
    {
        return CountryCode::class;
    }
}
