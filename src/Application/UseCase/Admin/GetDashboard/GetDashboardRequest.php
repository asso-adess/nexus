<?php

declare(strict_types=1);

namespace App\Application\UseCase\Admin\GetDashboard;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class GetDashboardRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
    ) {}
}
