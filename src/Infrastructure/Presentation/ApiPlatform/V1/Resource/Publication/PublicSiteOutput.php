<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication;

use App\Domain\ReadModel\Publication\PublicSite;

final readonly class PublicSiteOutput
{
    /**
     * @param list<string>            $languages
     * @param list<PublicationOutput>  $publications
     * @param list<BlogCategoryOutput> $categories
     */
    public function __construct(
        public string $code,
        public string $name,
        public ?string $country,
        public string $language,
        public array $languages,
        public array $publications,
        public array $categories,
        public ?string $filter,
        public ?string $filterLabel,
        public ?string $query = null,
        public int $page = 1,
        public int $pages = 1,
        public int $total = 0,
    ) {}

    public static function fromReadModel(PublicSite $site): self
    {
        return new self($site->structureCode, $site->structureName, $site->country, $site->language, $site->languages, array_map(PublicationOutput::fromReadModel(...), $site->publications), array_map(BlogCategoryOutput::fromReadModel(...), $site->categories), $site->filter, $site->filterLabel, $site->query, $site->page, $site->pages, $site->total);
    }
}
