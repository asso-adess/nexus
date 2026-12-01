<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use Doctrine\DBAL\Types\ConversionException;

/**
 * Turns a raw column value or a Value Object into the string stored in the database.
 */
final class DatabaseValue
{
    public static function toString(mixed $value): string
    {
        if (\is_string($value)) {
            return $value;
        }
        if (\is_scalar($value) || $value instanceof \Stringable) {
            return (string) $value;
        }

        throw new ConversionException(\sprintf('Cannot convert a value of type "%s" to a string.', get_debug_type($value)));
    }
}
