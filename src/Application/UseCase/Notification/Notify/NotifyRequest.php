<?php

declare(strict_types=1);

namespace App\Application\UseCase\Notification\Notify;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class NotifyRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $accountId,
        public string $type,
        public string $subject,
    ) {}
}
