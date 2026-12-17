<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Admin;

use App\Domain\ReadModel\Admin\AdminDashboard;

final readonly class DashboardOutput
{
    public function __construct(
        public int $pendingAccounts,
        public int $activeAccounts,
        public int $suspendedAccounts,
        public int $structures,
        public int $nationalAssociations,
        public int $skills,
    ) {}

    public static function fromReadModel(AdminDashboard $dashboard): self
    {
        return new self($dashboard->pendingAccounts, $dashboard->activeAccounts, $dashboard->suspendedAccounts, $dashboard->structures, $dashboard->nationalAssociations, $dashboard->skills);
    }
}
