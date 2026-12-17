<?php

declare(strict_types=1);

namespace App\Domain\Port\Repository;

use App\Domain\Entity\AiSuggestion;
use App\Domain\Exception\Ai\AiSuggestionNotFoundException;
use App\Domain\ValueObject\Ai\AiSuggestionId;
use App\Domain\ValueObject\Knowledge\KnowledgeArticleId;

interface AiSuggestionRepositoryInterface
{
    public function save(AiSuggestion $suggestion): void;

    /**
     * @throws AiSuggestionNotFoundException
     */
    public function get(AiSuggestionId $id): AiSuggestion;

    /**
     * Suggestions of an article, the most recent first.
     *
     * @return list<AiSuggestion>
     */
    public function ofArticle(KnowledgeArticleId $articleId): array;
}
