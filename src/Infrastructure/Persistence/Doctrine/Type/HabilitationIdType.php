<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Habilitation\HabilitationId;

/**
 * @extends AbstractIdentifierType<HabilitationId>
 */
final class HabilitationIdType extends AbstractIdentifierType
{
    protected function create(string $value): HabilitationId
    {
        return HabilitationId::make($value);
    }
}
