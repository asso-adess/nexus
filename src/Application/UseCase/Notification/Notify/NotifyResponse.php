<?php

declare(strict_types=1);

namespace App\Application\UseCase\Notification\Notify;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Notification\NotificationDetails;

final readonly class NotifyResponse implements UseCaseResponseInterface
{
    public function __construct(
        public NotificationDetails $readModel,
    ) {}
}
