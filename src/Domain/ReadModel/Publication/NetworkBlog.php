<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Publication;

/**
 * The articles of every structure's site, filterable by country and language.
 */
final readonly class NetworkBlog
{
    /**
     * @param list<string>         $countries countries with a public site (ISO codes), to filter on
     * @param list<string>         $languages languages the sites publish in
     * @param list<NetworkArticle> $articles  the most recent first
     */
    public function __construct(
        public ?string $country,
        public ?string $language,
        public array $countries,
        public array $languages,
        public array $articles,
    ) {}
}
