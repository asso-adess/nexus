<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Project;

use App\Domain\Entity\Project;

final readonly class ProjectDetails
{
    /**
     * @param list<string> $requiredSkills
     */
    public function __construct(
        public string $id,
        public string $structureId,
        public string $name,
        public string $description,
        public array $requiredSkills,
        public \DateTimeImmutable $createdAt,
    ) {}

    public static function of(Project $project): self
    {
        return new self($project->id()->value(), $project->structureId()->value(), $project->name()->value(), $project->description()->value(), $project->requiredSkills()->values(), $project->createdAt());
    }
}
