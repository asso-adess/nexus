<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Notification;

final readonly class Inbox
{
    /**
     * @param list<NotificationDetails> $notifications
     */
    public function __construct(
        public int $unread,
        public array $notifications,
    ) {}
}
