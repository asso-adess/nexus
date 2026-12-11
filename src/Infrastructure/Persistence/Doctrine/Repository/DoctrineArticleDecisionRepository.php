<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Entity\ArticleDecision;
use App\Domain\Port\Repository\ArticleDecisionRepositoryInterface;
use App\Domain\ValueObject\Knowledge\KnowledgeArticleId;
use Doctrine\ORM\EntityManagerInterface;

final readonly class DoctrineArticleDecisionRepository implements ArticleDecisionRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {}

    public function add(ArticleDecision $decision): void
    {
        $this->entityManager->persist($decision);
        $this->entityManager->flush();
    }

    public function ofArticle(KnowledgeArticleId $articleId): array
    {
        return $this->entityManager->getRepository(ArticleDecision::class)->findBy(['articleId' => $articleId], ['decidedAt' => 'DESC', 'id' => 'DESC']);
    }
}
