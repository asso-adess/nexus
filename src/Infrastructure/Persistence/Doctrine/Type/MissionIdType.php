<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Mission\MissionId;

/**
 * @extends AbstractIdentifierType<MissionId>
 */
final class MissionIdType extends AbstractIdentifierType
{
    protected function create(string $value): MissionId
    {
        return MissionId::make($value);
    }
}
