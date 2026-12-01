<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\OpenApi\Model\Operation;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Publication\GetPublicSiteProvider;

#[ApiResource(
    shortName: 'PublicSite',
    operations: [
        new Get(
            uriTemplate: '/sites/{code}/{language}',
            openapi: new Operation(tags: PublicationResource::TAGS, summary: 'Public site of a structure in one of its languages (404 for another language)'),
            output: PublicSiteOutput::class,
            provider: GetPublicSiteProvider::class,
        ),
    ],
    routePrefix: '/v1',
)]
final class PublicSiteResource
{
}
