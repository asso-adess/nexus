<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Publication;

/**
 * An article of the network blog, with the site that publishes it.
 */
final readonly class NetworkArticle
{
    public function __construct(
        public SiteHeader $site,
        public PublicationDetails $article,
    ) {}
}
