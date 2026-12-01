<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Entity\Project;
use App\Domain\Exception\Project\ProjectNotFoundException;
use App\Domain\Port\Repository\ProjectRepositoryInterface;
use App\Domain\ValueObject\Project\ProjectId;
use App\Domain\ValueObject\Structure\StructureId;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineProjectRepository implements ProjectRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function save(Project $project): void
    {
        $this->entityManager->persist($project);
        $this->entityManager->flush();
    }

    public function get(ProjectId $id): Project
    {
        return $this->entityManager->find(Project::class, $id->value()) ?? throw ProjectNotFoundException::withId($id->value());
    }

    public function ofStructure(StructureId $structureId): array
    {
        return $this->entityManager->getRepository(Project::class)->findBy(['structureId' => $structureId], ['createdAt' => 'DESC']);
    }
}
