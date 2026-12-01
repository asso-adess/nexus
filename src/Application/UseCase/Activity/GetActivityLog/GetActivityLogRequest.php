<?php

declare(strict_types=1);

namespace App\Application\UseCase\Activity\GetActivityLog;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class GetActivityLogRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
    ) {}
}
