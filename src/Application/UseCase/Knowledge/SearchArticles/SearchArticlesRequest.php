<?php

declare(strict_types=1);

namespace App\Application\UseCase\Knowledge\SearchArticles;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class SearchArticlesRequest implements UseCaseRequestInterface
{
    public function __construct(
        public ?string $actorId,
        public ?string $query = null,
        public ?string $structureId = null,
        public ?string $theme = null,
    ) {}
}
