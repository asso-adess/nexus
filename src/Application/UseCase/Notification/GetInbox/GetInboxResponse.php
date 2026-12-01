<?php

declare(strict_types=1);

namespace App\Application\UseCase\Notification\GetInbox;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Notification\Inbox;

final readonly class GetInboxResponse implements UseCaseResponseInterface
{
    public function __construct(
        public Inbox $readModel,
    ) {}
}
