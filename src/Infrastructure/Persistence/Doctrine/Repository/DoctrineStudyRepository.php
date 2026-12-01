<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Entity\Study;
use App\Domain\Entity\StudyContributor;
use App\Domain\Exception\Study\AlreadyContributorException;
use App\Domain\Exception\Study\StudyNotFoundException;
use App\Domain\Port\Repository\StudyRepositoryInterface;
use App\Domain\ValueObject\Structure\StructureId;
use App\Domain\ValueObject\Study\StudyId;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineStudyRepository implements StudyRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function save(Study $study): void
    {
        $this->entityManager->persist($study);
        $this->entityManager->flush();
    }

    public function get(StudyId $id): Study
    {
        return $this->entityManager->find(Study::class, $id->value()) ?? throw StudyNotFoundException::withId($id->value());
    }

    public function ofStructure(StructureId $structureId): array
    {
        return $this->entityManager->getRepository(Study::class)->findBy(['structureId' => $structureId], ['updatedAt' => 'DESC']);
    }

    public function saveContributor(StudyContributor $contributor): void
    {
        try {
            $this->entityManager->persist($contributor);
            $this->entityManager->flush();
        } catch (UniqueConstraintViolationException) {
            throw AlreadyContributorException::create();
        }
    }

    public function contributorsOf(StudyId $studyId): array
    {
        return $this->entityManager->getRepository(StudyContributor::class)->findBy(['studyId' => $studyId], ['addedAt' => 'ASC']);
    }
}
