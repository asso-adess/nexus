<?php

declare(strict_types=1);

namespace App\Application\UseCase\Notification\GetInbox;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class GetInboxRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
    ) {}
}
