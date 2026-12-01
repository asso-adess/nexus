<?php

declare(strict_types=1);

namespace App\Application\UseCase\Mission\ListProjectMissions;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class ListProjectMissionsRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $projectId,
    ) {}
}
