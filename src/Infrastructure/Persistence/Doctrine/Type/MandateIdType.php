<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Mandate\MandateId;

/**
 * @extends AbstractIdentifierType<MandateId>
 */
final class MandateIdType extends AbstractIdentifierType
{
    protected function create(string $value): MandateId
    {
        return MandateId::make($value);
    }
}
