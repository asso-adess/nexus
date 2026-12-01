<?php

declare(strict_types=1);

namespace App\Application\UseCase\Knowledge\WriteArticle;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class WriteArticleRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $actorId,
        public string $structureId,
        public string $title,
        public string $content,
        public string $level,
    ) {}
}
