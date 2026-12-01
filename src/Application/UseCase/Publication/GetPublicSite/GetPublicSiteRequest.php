<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\GetPublicSite;

use App\Application\UseCase\UseCaseRequestInterface;

final readonly class GetPublicSiteRequest implements UseCaseRequestInterface
{
    public function __construct(
        public string $structureCode,
        public string $language,
    ) {}
}
