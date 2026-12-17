<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Project;

use App\Domain\ReadModel\Project\ProjectDetails;

final readonly class ProjectOutput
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
        public string $createdAt,
    ) {}

    public static function fromReadModel(ProjectDetails $project): self
    {
        return new self($project->id, $project->structureId, $project->name, $project->description, $project->requiredSkills, $project->createdAt->format(\DATE_ATOM));
    }
}
