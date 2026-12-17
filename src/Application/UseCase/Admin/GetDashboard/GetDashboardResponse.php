<?php

declare(strict_types=1);

namespace App\Application\UseCase\Admin\GetDashboard;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Admin\AdminDashboard;

final readonly class GetDashboardResponse implements UseCaseResponseInterface
{
    public function __construct(
        public AdminDashboard $readModel,
    ) {}
}
