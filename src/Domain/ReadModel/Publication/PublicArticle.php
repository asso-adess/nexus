<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Publication;

/**
 * A published article of a structure's public site.
 */
final readonly class PublicArticle
{
    public function __construct(
        public SiteHeader $site,
        public PublicationDetails $article,
    ) {}
}
