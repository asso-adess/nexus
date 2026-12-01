<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\GetPublicSite;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Publication\PublicSite;

final readonly class GetPublicSiteResponse implements UseCaseResponseInterface
{
    public function __construct(
        public PublicSite $readModel,
    ) {}
}
