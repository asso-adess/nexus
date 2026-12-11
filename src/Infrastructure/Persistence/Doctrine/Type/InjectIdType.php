<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Exercise\InjectId;

/**
 * @extends AbstractIdentifierType<InjectId>
 */
final class InjectIdType extends AbstractIdentifierType
{
    protected function create(string $value): InjectId
    {
        return InjectId::make($value);
    }
}
