<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Project;

/**
 * The projects of a structure, and whether the reader may create some.
 */
final readonly class ProjectBoard
{
    /**
     * @param list<ProjectDetails> $projects
     */
    public function __construct(
        public string $structureId,
        public bool $canManage,
        public array $projects,
    ) {}
}
