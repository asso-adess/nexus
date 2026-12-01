<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Entity\Publication;
use App\Domain\Exception\Publication\PublicationNotFoundException;
use App\Domain\Port\Repository\PublicationRepositoryInterface;
use App\Domain\ValueObject\Publication\PublicationId;
use App\Domain\ValueObject\Publication\PublicationStatus;
use App\Domain\ValueObject\Shared\LanguageCode;
use App\Domain\ValueObject\Structure\StructureId;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrinePublicationRepository implements PublicationRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function save(Publication $publication): void
    {
        $this->entityManager->persist($publication);
        $this->entityManager->flush();
    }

    public function get(PublicationId $id): Publication
    {
        return $this->entityManager->find(Publication::class, $id->value()) ?? throw PublicationNotFoundException::withId($id->value());
    }

    public function ofStructure(StructureId $structureId): array
    {
        return $this->entityManager->getRepository(Publication::class)->findBy(['structureId' => $structureId], ['createdAt' => 'DESC']);
    }

    public function published(StructureId $structureId, LanguageCode $language, int $limit = 50): array
    {
        return $this->entityManager->getRepository(Publication::class)->findBy(
            ['structureId' => $structureId, 'language' => $language, 'status' => PublicationStatus::Published],
            ['publishedAt' => 'DESC'],
            $limit,
        );
    }
}
