<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Mission;

final readonly class ProjectMissions
{
    /**
     * @param list<MissionDetails> $missions
     */
    public function __construct(
        public string $projectId,
        public bool $canManage,
        public array $missions,
    ) {}
}
