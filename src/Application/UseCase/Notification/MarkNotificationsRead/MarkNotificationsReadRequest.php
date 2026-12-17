<?php

declare(strict_types=1);

namespace App\Application\UseCase\Notification\MarkNotificationsRead;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class MarkNotificationsReadRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public ?string $notificationId = null,
    ) {}
}
