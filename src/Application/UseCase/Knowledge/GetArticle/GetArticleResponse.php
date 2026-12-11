<?php

declare(strict_types=1);

namespace App\Application\UseCase\Knowledge\GetArticle;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Knowledge\KnowledgeArticleDetails;

final readonly class GetArticleResponse implements UseCaseResponseInterface
{
    public function __construct(
        public KnowledgeArticleDetails $readModel,
    ) {}
}
