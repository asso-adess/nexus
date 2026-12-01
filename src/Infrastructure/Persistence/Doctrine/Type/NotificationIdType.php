<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Notification\NotificationId;

/**
 * @extends AbstractIdentifierType<NotificationId>
 */
final class NotificationIdType extends AbstractIdentifierType
{
    protected function create(string $value): NotificationId
    {
        return NotificationId::make($value);
    }
}
