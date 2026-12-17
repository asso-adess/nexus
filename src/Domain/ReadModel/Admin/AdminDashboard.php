<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Admin;

/**
 * Key figures of the back office.
 */
final readonly class AdminDashboard
{
    public function __construct(
        public int $pendingAccounts,
        public int $activeAccounts,
        public int $suspendedAccounts,
        public int $structures,
        public int $nationalAssociations,
        public int $skills,
    ) {}
}
