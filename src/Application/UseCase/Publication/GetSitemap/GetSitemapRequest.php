<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\GetSitemap;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class GetSitemapRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $structureCode,
    ) {}
}
