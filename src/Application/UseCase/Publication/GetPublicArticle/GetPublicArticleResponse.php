<?php

declare(strict_types=1);

namespace App\Application\UseCase\Publication\GetPublicArticle;

use App\Application\UseCase\UseCaseResponseInterface;
use App\Domain\ReadModel\Publication\PublicArticle;

final readonly class GetPublicArticleResponse implements UseCaseResponseInterface
{
    public function __construct(
        public PublicArticle $readModel,
    ) {}
}
