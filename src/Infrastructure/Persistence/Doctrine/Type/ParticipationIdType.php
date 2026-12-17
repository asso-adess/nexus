<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Mission\ParticipationId;

/**
 * @extends AbstractIdentifierType<ParticipationId>
 */
final class ParticipationIdType extends AbstractIdentifierType
{
    protected function create(string $value): ParticipationId
    {
        return ParticipationId::make($value);
    }
}
