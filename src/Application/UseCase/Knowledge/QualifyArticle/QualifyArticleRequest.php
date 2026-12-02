<?php

declare(strict_types=1);

namespace App\Application\UseCase\Knowledge\QualifyArticle;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class QualifyArticleRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $articleId,
        public string $transition,
    ) {}
}
