<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Ai\UsageUnits;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\Type;

/**
 * Stores UsageUnits as an INTEGER.
 */
final class UsageUnitsType extends Type
{
    public function getSQLDeclaration(array $column, AbstractPlatform $platform): string
    {
        return $platform->getIntegerTypeDeclarationSQL($column);
    }

    public function convertToPHPValue(mixed $value, AbstractPlatform $platform): ?UsageUnits
    {
        if (null === $value || $value instanceof UsageUnits) {
            return $value;
        }

        return new UsageUnits(is_numeric($value) ? (int) $value : 0);
    }

    public function convertToDatabaseValue(mixed $value, AbstractPlatform $platform): ?int
    {
        return $value instanceof UsageUnits ? $value->value() : null;
    }
}
