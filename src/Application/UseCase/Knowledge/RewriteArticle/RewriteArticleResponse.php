<?php

declare(strict_types=1);

namespace App\Application\UseCase\Knowledge\RewriteArticle;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Knowledge\KnowledgeArticleDetails;

final readonly class RewriteArticleResponse implements UseCaseResponseInterface
{
    public function __construct(
        public KnowledgeArticleDetails $readModel,
    ) {}
}
