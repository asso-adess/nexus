<?php

declare(strict_types=1);

namespace App\Application\UseCase\Mission\RemindDueMissions;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class RemindDueMissionsRequest implements UseCaseRequestInterface
{
    public function __construct(
        public int $withinDays = 2,
    ) {}
}
