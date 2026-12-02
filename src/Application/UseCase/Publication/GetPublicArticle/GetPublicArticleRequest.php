<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\GetPublicArticle;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class GetPublicArticleRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $structureCode,
        public string $language,
        public string $slug,
    ) {}
}
