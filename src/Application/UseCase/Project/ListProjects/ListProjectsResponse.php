<?php

declare(strict_types=1);

namespace App\Application\UseCase\Project\ListProjects;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Project\ProjectBoard;

final readonly class ListProjectsResponse implements UseCaseResponseInterface
{
    public function __construct(
        public ProjectBoard $readModel,
    ) {}
}
