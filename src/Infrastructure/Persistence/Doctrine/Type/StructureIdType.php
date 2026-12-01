<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Structure\StructureId;

/**
 * @extends AbstractIdentifierType<StructureId>
 */
final class StructureIdType extends AbstractIdentifierType
{
    protected function create(string $value): StructureId
    {
        return StructureId::make($value);
    }
}
