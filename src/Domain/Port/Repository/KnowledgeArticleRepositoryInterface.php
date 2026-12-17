<?php

declare(strict_types=1);

namespace App\Domain\Port\Repository;

use App\Domain\Entity\KnowledgeArticle;
use App\Domain\Exception\Knowledge\KnowledgeArticleNotFoundException;
use App\Domain\ValueObject\Knowledge\KnowledgeArticleId;
use App\Domain\ValueObject\Shared\Slug;
use App\Domain\ValueObject\Structure\StructureId;

interface KnowledgeArticleRepositoryInterface
{
    public function save(KnowledgeArticle $article): void;

    /**
     * @throws KnowledgeArticleNotFoundException
     */
    public function get(KnowledgeArticleId $id): KnowledgeArticle;

    /**
     * Articles whose title or content contains every word of $query (case insensitive),
     * optionally attached to a theme, most recently updated first. The caller filters what the
     * reader may read.
     *
     * @return list<KnowledgeArticle>
     */
    public function search(?string $query = null, ?StructureId $structureId = null, ?Slug $theme = null, int $limit = 200): array;
}
