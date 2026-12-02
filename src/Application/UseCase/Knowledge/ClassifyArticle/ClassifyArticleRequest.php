<?php

declare(strict_types=1);

namespace App\Application\UseCase\Knowledge\ClassifyArticle;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class ClassifyArticleRequest implements UseCaseRequestInterface
{
    /**
     * @param list<string> $themes theme codes
     */
    public function __construct(
        public string $actorId,
        public string $articleId,
        public array $themes,
    ) {}
}
