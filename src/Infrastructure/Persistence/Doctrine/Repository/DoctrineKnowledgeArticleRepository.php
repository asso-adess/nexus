<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Entity\KnowledgeArticle;
use App\Domain\Exception\Knowledge\KnowledgeArticleNotFoundException;
use App\Domain\Port\Repository\KnowledgeArticleRepositoryInterface;
use App\Domain\ValueObject\Knowledge\KnowledgeArticleId;
use App\Domain\ValueObject\Shared\Slug;
use App\Domain\ValueObject\Structure\StructureId;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineKnowledgeArticleRepository implements KnowledgeArticleRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function save(KnowledgeArticle $article): void
    {
        $this->entityManager->persist($article);
        $this->entityManager->flush();
    }

    public function get(KnowledgeArticleId $id): KnowledgeArticle
    {
        return $this->entityManager->find(KnowledgeArticle::class, $id->value()) ?? throw KnowledgeArticleNotFoundException::withId($id->value());
    }

    public function search(?string $query = null, ?StructureId $structureId = null, ?Slug $theme = null, int $limit = 200): array
    {
        $builder = $this->entityManager->createQueryBuilder()
            ->select('a')
            ->from(KnowledgeArticle::class, 'a')
            ->orderBy('a.updatedAt', 'DESC')
            ->setMaxResults($limit);
        if (null !== $structureId) {
            $builder->andWhere('a.structureId = :structure')->setParameter('structure', $structureId->value());
        }
        if (null !== $theme) {
            $builder->andWhere("CONCAT(',', a.themes, ',') LIKE :theme")->setParameter('theme', '%,'.$theme->value().',%');
        }
        $words = null === $query ? [] : array_values(array_filter(preg_split('/\s+/u', mb_strtolower($query)) ?: [], static fn (string $word): bool => '' !== $word));
        foreach (\array_slice($words, 0, 8) as $index => $word) {
            $builder
                ->andWhere(\sprintf('(LOWER(a.title) LIKE :w%1$d OR LOWER(a.content) LIKE :w%1$d)', $index))
                ->setParameter('w'.$index, '%'.addcslashes($word, '%_\\').'%');
        }

        /** @var list<KnowledgeArticle> */
        return $builder->getQuery()->getResult();
    }
}
