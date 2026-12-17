<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Publication;

/**
 * Pages of a structure's public site for search engines: the home page of each language and every
 * published article.
 */
final readonly class Sitemap
{
    /**
     * @param list<string>       $languages
     * @param list<SitemapEntry> $articles
     */
    public function __construct(
        public string $structureCode,
        public array $languages,
        public array $articles,
    ) {}
}
