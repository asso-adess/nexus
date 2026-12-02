<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\GetPublicSite;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class GetPublicSiteRequest implements UseCaseRequestInterface
{
    /**
     * At most one of category (slug), tag and author (account id) narrows the articles; the
     * searched words narrow them further. Articles come by pages of $perPage.
     */
    public function __construct(
        public string $structureCode,
        public string $language,
        public ?string $category = null,
        public ?string $tag = null,
        public ?string $author = null,
        public ?string $query = null,
        public int $page = 1,
        public int $perPage = 10,
    ) {}
}
