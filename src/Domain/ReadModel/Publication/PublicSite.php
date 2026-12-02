<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Publication;

final readonly class PublicSite
{
    /**
     * @param list<string>             $languages    the other languages of the site
     * @param list<PublicationDetails> $publications published in $language, narrowed by the filter
     * @param list<BlogCategoryView>   $categories   categories of the blog, named in $language
     * @param ?string                  $filter       "category", "tag" or "author" when the list is narrowed
     * @param ?string                  $filterLabel  name of the category, tag or author
     */
    public function __construct(
        public string $structureCode,
        public string $structureName,
        public ?string $country,
        public string $language,
        public array $languages,
        public array $publications,
        public array $categories = [],
        public ?string $filter = null,
        public ?string $filterLabel = null,
    ) {}
}
