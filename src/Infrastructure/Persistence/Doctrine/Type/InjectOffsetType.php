<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Exercise\InjectOffset;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\Type;

/**
 * Stores a InjectOffset as its number of minutes (INTEGER).
 */
final class InjectOffsetType extends Type
{
    public function getSQLDeclaration(array $column, AbstractPlatform $platform): string
    {
        return $platform->getIntegerTypeDeclarationSQL($column);
    }

    public function convertToPHPValue(mixed $value, AbstractPlatform $platform): ?InjectOffset
    {
        if (null === $value || $value instanceof InjectOffset) {
            return $value;
        }

        return new InjectOffset(is_numeric($value) ? (int) $value : 0);
    }

    public function convertToDatabaseValue(mixed $value, AbstractPlatform $platform): ?int
    {
        return $value instanceof InjectOffset ? $value->minutes() : null;
    }
}
