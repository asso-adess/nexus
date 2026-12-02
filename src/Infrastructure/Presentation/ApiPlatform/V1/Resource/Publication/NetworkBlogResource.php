<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\OpenApi\Model\Operation;
use ApiPlatform\OpenApi\Model\Parameter;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Publication\GetNetworkBlogProvider;

#[ApiResource(
    shortName: 'NetworkBlog',
    operations: [
        new Get(
            uriTemplate: '/blog',
            openapi: new Operation(
                tags: PublicationResource::TAGS,
                summary: 'Articles of every structure\'s site, the most recent first (anyone)',
                parameters: [
                    new Parameter('country', 'query', 'ISO 3166 country code (BE, FR...)', false),
                    new Parameter('language', 'query', 'ISO 639 language code (fr, nl...)', false),
                ],
            ),
            output: NetworkBlogOutput::class,
            provider: GetNetworkBlogProvider::class,
        ),
    ],
    routePrefix: '/v1',
)]
final class NetworkBlogResource
{
}
