<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Decision\DecisionRecordId;

/**
 * @extends AbstractIdentifierType<DecisionRecordId>
 */
final class DecisionRecordIdType extends AbstractIdentifierType
{
    protected function create(string $value): DecisionRecordId
    {
        return DecisionRecordId::make($value);
    }
}
