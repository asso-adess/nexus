<?php

declare(strict_types=1);

namespace App\Application\UseCase\Project\CreateProject;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class CreateProjectRequest implements UseCaseRequestInterface
{
    /**
     * @param list<string> $requiredSkills
     */
    public function __construct(
        public string $actorId,
        public string $structureId,
        public string $name,
        public string $description,
        public array $requiredSkills = [],
    ) {}
}
