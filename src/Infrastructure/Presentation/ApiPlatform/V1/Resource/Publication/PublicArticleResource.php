<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\OpenApi\Model\Operation;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Publication\GetPublicArticleProvider;

#[ApiResource(
    shortName: 'PublicArticle',
    operations: [
        new Get(
            uriTemplate: '/sites/{code}/{language}/articles/{slug}',
            openapi: new Operation(tags: PublicationResource::TAGS, summary: 'A published article of a structure\'s site, by its address'),
            output: PublicArticleOutput::class,
            provider: GetPublicArticleProvider::class,
        ),
    ],
    routePrefix: '/v1',
)]
final class PublicArticleResource
{
}
