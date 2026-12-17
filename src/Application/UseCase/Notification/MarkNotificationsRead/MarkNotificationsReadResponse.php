<?php

declare(strict_types=1);

namespace App\Application\UseCase\Notification\MarkNotificationsRead;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Notification\Inbox;

final readonly class MarkNotificationsReadResponse implements UseCaseResponseInterface
{
    public function __construct(
        public Inbox $readModel,
    ) {}
}
