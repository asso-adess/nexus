<?php

declare(strict_types=1);

namespace App\Domain\Port\Repository;

use App\Domain\Entity\Project;
use App\Domain\Exception\Project\ProjectNotFoundException;
use App\Domain\ValueObject\Project\ProjectId;
use App\Domain\ValueObject\Structure\StructureId;

interface ProjectRepositoryInterface
{
    public function save(Project $project): void;

    /**
     * @throws ProjectNotFoundException
     */
    public function get(ProjectId $id): Project;

    /**
     * @return list<Project>
     */
    public function ofStructure(StructureId $structureId): array;
}
