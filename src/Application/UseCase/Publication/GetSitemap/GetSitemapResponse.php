<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\GetSitemap;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Publication\Sitemap;

final readonly class GetSitemapResponse implements UseCaseResponseInterface
{
    public function __construct(
        public Sitemap $readModel,
    ) {}
}
