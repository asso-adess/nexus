<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Publication;

/**
 * A published article of a structure's public site.
 */
final readonly class PublicArticle
{
    /**
     * @param list<PublicationDetails> $related      articles of the same site sharing its category or a tag
     * @param list<TranslationView>    $translations the article online in the other languages of the site
     */
    public function __construct(
        public SiteHeader $site,
        public PublicationDetails $article,
        public array $related = [],
        public array $translations = [],
    ) {}
}
