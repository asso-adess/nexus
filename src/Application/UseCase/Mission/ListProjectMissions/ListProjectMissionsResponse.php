<?php

declare(strict_types=1);

namespace App\Application\UseCase\Mission\ListProjectMissions;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Mission\ProjectMissions;

final readonly class ListProjectMissionsResponse implements UseCaseResponseInterface
{
    public function __construct(
        public ProjectMissions $readModel,
    ) {}
}
