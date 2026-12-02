<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\IdentifierInterface;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\GuidType;

/**
 * Base of the identifier types: a UUID column holding an IdentifierInterface (ADR 0015).
 *
 * @template T of IdentifierInterface
 */
abstract class AbstractIdentifierType extends GuidType
{
    /**
     * @return T
     */
    abstract protected function create(string $value): IdentifierInterface;

    public function convertToPHPValue(mixed $value, AbstractPlatform $platform): ?IdentifierInterface
    {
        if (null === $value || $value instanceof IdentifierInterface) {
            return $value;
        }

        return $this->create(DatabaseValue::toString($value));
    }

    public function convertToDatabaseValue(mixed $value, AbstractPlatform $platform): ?string
    {
        if (null === $value) {
            return null;
        }

        return $value instanceof IdentifierInterface ? $value->value() : DatabaseValue::toString($value);
    }
}
