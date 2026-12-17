<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Activity\ActivityLogEntryId;

/**
 * @extends AbstractIdentifierType<ActivityLogEntryId>
 */
final class ActivityLogEntryIdType extends AbstractIdentifierType
{
    protected function create(string $value): ActivityLogEntryId
    {
        return ActivityLogEntryId::make($value);
    }
}
