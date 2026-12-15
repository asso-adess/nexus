<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Mandate\DelegationId;

/**
 * @extends AbstractIdentifierType<DelegationId>
 */
final class DelegationIdType extends AbstractIdentifierType
{
    protected function create(string $value): DelegationId
    {
        return DelegationId::make($value);
    }
}
