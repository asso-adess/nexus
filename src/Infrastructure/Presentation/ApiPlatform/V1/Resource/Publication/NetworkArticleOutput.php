<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication;

use App\Domain\ReadModel\Publication\NetworkArticle;

final readonly class NetworkArticleOutput
{
    public function __construct(
        public string $structureCode,
        public string $structureName,
        public ?string $country,
        public PublicationOutput $article,
    ) {}

    public static function fromReadModel(NetworkArticle $article): self
    {
        return new self($article->site->structureCode, $article->site->structureName, $article->site->country, PublicationOutput::fromReadModel($article->article));
    }
}
