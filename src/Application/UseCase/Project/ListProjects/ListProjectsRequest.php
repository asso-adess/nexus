<?php

declare(strict_types=1);

namespace App\Application\UseCase\Project\ListProjects;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class ListProjectsRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $structureId,
    ) {}
}
