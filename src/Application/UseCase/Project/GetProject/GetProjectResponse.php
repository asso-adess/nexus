<?php

declare(strict_types=1);

namespace App\Application\UseCase\Project\GetProject;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Project\ProjectDetails;

final readonly class GetProjectResponse implements UseCaseResponseInterface
{
    public function __construct(
        public ProjectDetails $readModel,
    ) {}
}
