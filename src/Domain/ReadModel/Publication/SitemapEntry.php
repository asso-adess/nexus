<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Publication;

final readonly class SitemapEntry
{
    public function __construct(
        public string $language,
        public string $slug,
        public \DateTimeImmutable $lastModified,
    ) {}
}
