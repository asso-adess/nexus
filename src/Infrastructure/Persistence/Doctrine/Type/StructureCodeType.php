<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Structure\StructureCode;

/**
 * @extends AbstractStringValueType<StructureCode>
 */
final class StructureCodeType extends AbstractStringValueType
{
    protected function fromString(string $value): StructureCode
    {
        return new StructureCode($value);
    }

    protected function valueClass(): string
    {
        return StructureCode::class;
    }
}
