<?php

declare(strict_types=1);

namespace App\Domain\Port\Repository;

use App\Domain\Entity\ArticleDecision;
use App\Domain\ValueObject\Knowledge\KnowledgeArticleId;

/**
 * The decisions about the use of articles: added, never changed nor removed.
 */
interface ArticleDecisionRepositoryInterface
{
    public function add(ArticleDecision $decision): void;

    /**
     * The decisions about an article, most recent first.
     *
     * @return list<ArticleDecision>
     */
    public function ofArticle(KnowledgeArticleId $articleId): array;
}
