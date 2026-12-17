<?php

declare(strict_types=1);

namespace App\Application\UseCase\Activity\GetActivityLog;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Activity\ActivityLog;

final readonly class GetActivityLogResponse implements UseCaseResponseInterface
{
    public function __construct(
        public ActivityLog $readModel,
    ) {}
}
