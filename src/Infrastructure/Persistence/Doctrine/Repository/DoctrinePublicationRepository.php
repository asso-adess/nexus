<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Entity\Publication;
use App\Domain\Exception\Publication\PublicationNotFoundException;
use App\Domain\Exception\Publication\PublicationSlugAlreadyUsedException;
use App\Domain\Port\Repository\PublicationRepositoryInterface;
use App\Domain\ValueObject\Publication\PublicationId;
use App\Domain\ValueObject\Publication\PublicationStatus;
use App\Domain\ValueObject\Shared\LanguageCode;
use App\Domain\ValueObject\Shared\Slug;
use App\Domain\ValueObject\Structure\StructureId;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrinePublicationRepository implements PublicationRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function save(Publication $publication): void
    {
        try {
            $this->entityManager->persist($publication);
            $this->entityManager->flush();
        } catch (UniqueConstraintViolationException) {
            throw PublicationSlugAlreadyUsedException::create($publication->slug()->value());
        }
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

    public function slugTaken(StructureId $structureId, LanguageCode $language, Slug $slug, ?PublicationId $except = null): bool
    {
        $builder = $this->entityManager->createQueryBuilder()
            ->select('COUNT(p.id)')
            ->from(Publication::class, 'p')
            ->where('p.structureId = :structure AND p.language = :language AND p.slug = :slug')
            ->setParameter('structure', $structureId->value())
            ->setParameter('language', $language->value())
            ->setParameter('slug', $slug->value());
        if (null !== $except) {
            $builder->andWhere('p.id <> :except')->setParameter('except', $except->value());
        }

        return (int) $builder->getQuery()->getSingleScalarResult() > 0;
    }

    public function getPublishedBySlug(StructureId $structureId, LanguageCode $language, Slug $slug): Publication
    {
        return $this->entityManager->getRepository(Publication::class)->findOneBy(
            ['structureId' => $structureId, 'language' => $language, 'slug' => $slug, 'status' => PublicationStatus::Published],
        ) ?? throw PublicationNotFoundException::withSlug($slug->value());
    }

    public function publishedOfStructure(StructureId $structureId): array
    {
        return $this->entityManager->getRepository(Publication::class)->findBy(
            ['structureId' => $structureId, 'status' => PublicationStatus::Published],
            ['publishedAt' => 'DESC'],
        );
    }
}
