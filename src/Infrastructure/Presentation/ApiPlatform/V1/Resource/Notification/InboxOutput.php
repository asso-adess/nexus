<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Notification;

use App\Domain\ReadModel\Notification\Inbox;
use App\Domain\ReadModel\Notification\NotificationDetails;

final readonly class InboxOutput
{
    /**
     * @param list<array{id: string, type: string, subject: string, read: bool, createdAt: string}> $notifications
     */
    public function __construct(
        public int $unread,
        public array $notifications,
    ) {}

    public static function fromReadModel(Inbox $inbox): self
    {
        return new self($inbox->unread, array_map(
            static fn (NotificationDetails $notification): array => ['id' => $notification->id, 'type' => $notification->type, 'subject' => $notification->subject, 'read' => $notification->read, 'createdAt' => $notification->createdAt->format(\DATE_ATOM)],
            $inbox->notifications,
        ));
    }
}
