<?php

declare(strict_types=1);

namespace App\Application\UseCase\Project\CreateProject;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Project\ProjectDetails;

final readonly class CreateProjectResponse implements UseCaseResponseInterface
{
    public function __construct(
        public ProjectDetails $readModel,
    ) {}
}
