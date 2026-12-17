<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\StringType;

/**
 * Base of the types storing a string Value Object in a VARCHAR column (ADR 0015).
 *
 * @template T of \Stringable
 */
abstract class AbstractStringValueType extends StringType
{
    /**
     * @return T
     */
    abstract protected function fromString(string $value): \Stringable;

    /**
     * @return class-string<T>
     */
    abstract protected function valueClass(): string;

    public function convertToPHPValue(mixed $value, AbstractPlatform $platform): ?\Stringable
    {
        if (null === $value) {
            return null;
        }
        $class = $this->valueClass();
        if ($value instanceof $class) {
            return $value;
        }

        return $this->fromString(DatabaseValue::toString($value));
    }

    public function convertToDatabaseValue(mixed $value, AbstractPlatform $platform): ?string
    {
        if (null === $value) {
            return null;
        }

        return DatabaseValue::toString($value);
    }
}
