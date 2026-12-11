<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Entity\Publication;
use App\Domain\Exception\Publication\PublicationNotFoundException;
use App\Domain\Entity\Structure;
use App\Domain\Exception\Publication\PublicationSlugAlreadyUsedException;
use App\Domain\Exception\Publication\PublicationTranslationAlreadyExistsException;
use App\Domain\Port\Repository\PublicationRepositoryInterface;
use App\Domain\ValueObject\Publication\PublicationFilter;
use App\Domain\ValueObject\Publication\PublicationId;
use App\Domain\ValueObject\Publication\PublicationStatus;
use App\Domain\ValueObject\Shared\CountryCode;
use App\Domain\ValueObject\Shared\LanguageCode;
use App\Domain\ValueObject\Shared\Slug;
use App\Domain\ValueObject\Structure\StructureId;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Query\Expr\Join;
use Doctrine\ORM\QueryBuilder;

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
        } catch (UniqueConstraintViolationException $exception) {
            if (str_contains($exception->getMessage(), 'uniq_publications_translation')) {
                throw PublicationTranslationAlreadyExistsException::inLanguage($publication->language()->value());
            }
            throw PublicationSlugAlreadyUsedException::create($publication->slug()->value());
        }
    }

    public function translations(Publication $publication, ?\DateTimeImmutable $onlineAt = null): array
    {
        $builder = null === $onlineAt
            ? $this->entityManager->createQueryBuilder()->select('p')->from(Publication::class, 'p')
            : $this->online($onlineAt);
        $builder
            ->andWhere('p.translationKey = :key AND p.id <> :self')
            ->setParameter('key', $publication->translationKey()->value())
            ->setParameter('self', $publication->id()->value())
            ->orderBy('p.language', 'ASC');

        /** @var list<Publication> */
        return $builder->getQuery()->getResult();
    }

    public function network(\DateTimeImmutable $now, ?CountryCode $country = null, ?LanguageCode $language = null, int $limit = 50): array
    {
        $builder = $this->online($now)->setMaxResults($limit);
        if (null !== $country) {
            $builder
                ->join(Structure::class, 's', Join::WITH, 's.id = p.structureId')
                ->andWhere('s.country = :country')
                ->setParameter('country', $country->value());
        }
        if (null !== $language) {
            $builder->andWhere('p.language = :language')->setParameter('language', $language->value());
        }

        /** @var list<Publication> */
        return $builder->getQuery()->getResult();
    }

    public function get(PublicationId $id): Publication
    {
        return $this->entityManager->find(Publication::class, $id->value()) ?? throw PublicationNotFoundException::withId($id->value());
    }

    public function ofStructure(StructureId $structureId): array
    {
        return $this->entityManager->getRepository(Publication::class)->findBy(['structureId' => $structureId], ['createdAt' => 'DESC']);
    }

    public function published(StructureId $structureId, LanguageCode $language, \DateTimeImmutable $now, ?PublicationFilter $filter = null, int $limit = 50, int $offset = 0): array
    {
        $builder = $this->filtered($this->onSite($structureId, $language, $now), $filter)
            ->setFirstResult($offset)
            ->setMaxResults($limit);

        /** @var list<Publication> */
        return $builder->getQuery()->getResult();
    }

    public function countPublished(StructureId $structureId, LanguageCode $language, \DateTimeImmutable $now, ?PublicationFilter $filter = null): int
    {
        return (int) $this->filtered($this->onSite($structureId, $language, $now), $filter)
            ->select('COUNT(p.id)')
            ->resetDQLPart('orderBy')
            ->getQuery()
            ->getSingleScalarResult();
    }

    private function filtered(QueryBuilder $builder, ?PublicationFilter $filter): QueryBuilder
    {
        $filter ??= PublicationFilter::none();
        if (null !== $filter->categoryId) {
            $builder->andWhere('p.categoryId = :category')->setParameter('category', $filter->categoryId->value());
        }
        if (null !== $filter->tag) {
            $builder->andWhere("CONCAT(',', p.tags, ',') LIKE :tag")->setParameter('tag', '%,'.$filter->tag->value().',%');
        }
        if (null !== $filter->authorId) {
            $builder->andWhere('p.authorId = :author')->setParameter('author', $filter->authorId->value());
        }
        // Normalised words contain only [a-z0-9]: no LIKE wildcard to escape.
        foreach ($filter->query?->words() ?? [] as $index => $word) {
            $builder->andWhere(\sprintf('p.searchText LIKE :word%d', $index))->setParameter('word'.$index, '%'.$word.'%');
        }

        return $builder;
    }

    public function related(Publication $publication, \DateTimeImmutable $now, int $limit = 3): array
    {
        $builder = $this->onSite($publication->structureId(), $publication->language(), $now)
            ->andWhere('p.id <> :self')
            ->setParameter('self', $publication->id()->value())
            ->setMaxResults($limit);
        $shared = [];
        if (null !== $publication->categoryId()) {
            $shared[] = 'p.categoryId = :category';
            $builder->setParameter('category', $publication->categoryId()->value());
        }
        foreach ($publication->tags()->values() as $index => $tag) {
            $shared[] = \sprintf("CONCAT(',', p.tags, ',') LIKE :tag%d", $index);
            $builder->setParameter('tag'.$index, '%,'.$tag.',%');
        }
        if ([] === $shared) {
            return [];
        }
        $builder->andWhere('('.implode(' OR ', $shared).')');

        /** @var list<Publication> */
        return $builder->getQuery()->getResult();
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

    public function getPublishedBySlug(StructureId $structureId, LanguageCode $language, Slug $slug, \DateTimeImmutable $now): Publication
    {
        $publication = $this->onSite($structureId, $language, $now)
            ->andWhere('p.slug = :slug')
            ->setParameter('slug', $slug->value())
            ->getQuery()
            ->getOneOrNullResult();

        return $publication instanceof Publication ? $publication : throw PublicationNotFoundException::withSlug($slug->value());
    }

    public function publishedOfStructure(StructureId $structureId, \DateTimeImmutable $now): array
    {
        /** @var list<Publication> */
        return $this->online($now)
            ->andWhere('p.structureId = :structure')
            ->setParameter('structure', $structureId->value())
            ->getQuery()
            ->getResult();
    }

    public function dueScheduled(\DateTimeImmutable $now): array
    {
        /** @var list<Publication> */
        return $this->entityManager->createQueryBuilder()
            ->select('p')
            ->from(Publication::class, 'p')
            ->where('p.status = :scheduled AND p.publishedAt <= :now')
            ->setParameter('scheduled', PublicationStatus::Scheduled->value)
            ->setParameter('now', $now, Types::DATETIME_IMMUTABLE)
            ->getQuery()
            ->getResult();
    }

    private function onSite(StructureId $structureId, LanguageCode $language, \DateTimeImmutable $now): QueryBuilder
    {
        return $this->online($now)
            ->andWhere('p.structureId = :structure AND p.language = :language')
            ->setParameter('structure', $structureId->value())
            ->setParameter('language', $language->value());
    }

    /**
     * Articles online at this date: published, or scheduled and due (before the scheduled job runs).
     */
    private function online(\DateTimeImmutable $now): QueryBuilder
    {
        return $this->entityManager->createQueryBuilder()
            ->select('p')
            ->from(Publication::class, 'p')
            ->where('(p.status = :published OR (p.status = :scheduled AND p.publishedAt <= :now))')
            ->setParameter('published', PublicationStatus::Published->value)
            ->setParameter('scheduled', PublicationStatus::Scheduled->value)
            ->setParameter('now', $now, Types::DATETIME_IMMUTABLE)
            ->orderBy('p.publishedAt', 'DESC')
            ->addOrderBy('p.id', 'DESC');
    }
}
