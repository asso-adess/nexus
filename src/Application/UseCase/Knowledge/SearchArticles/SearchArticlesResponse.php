<?php

declare(strict_types=1);

namespace App\Application\UseCase\Knowledge\SearchArticles;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Knowledge\KnowledgeArticleDetails;

final readonly class SearchArticlesResponse implements UseCaseResponseInterface
{
    /**
     * @param list<KnowledgeArticleDetails> $readModel
     */
    public function __construct(
        public array $readModel,
    ) {}
}
