<?php

declare(strict_types=1);

namespace App\Domain\Exception\Notification;

use App\Domain\Exception\NotFoundException;

final class NotificationNotFoundException extends NotFoundException
{
    public static function withId(string $id): self
    {
        return new self(\sprintf('Notification "%s" not found.', $id));
    }
}
