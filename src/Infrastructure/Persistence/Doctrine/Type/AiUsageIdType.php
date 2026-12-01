<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Ai\AiUsageId;

/**
 * @extends AbstractIdentifierType<AiUsageId>
 */
final class AiUsageIdType extends AbstractIdentifierType
{
    protected function create(string $value): AiUsageId
    {
        return AiUsageId::make($value);
    }
}
