<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\OpenApi\Model\Operation;
use ApiPlatform\OpenApi\Model\Parameter;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Publication\GetPublicSiteProvider;

#[ApiResource(
    shortName: 'PublicSite',
    operations: [
        new Get(
            uriTemplate: '/sites/{code}/{language}',
            openapi: new Operation(
                tags: PublicationResource::TAGS,
                summary: 'Public site of a structure in one of its languages (404 for another language), 10 articles per page',
                parameters: [
                    new Parameter('category', 'query', 'Slug of a category of the blog', false),
                    new Parameter('tag', 'query', 'A tag', false),
                    new Parameter('author', 'query', 'Account id of an author', false),
                    new Parameter('q', 'query', 'Words searched in the title, excerpt and content (accents ignored)', false),
                    new Parameter('page', 'query', 'Page number, from 1', false),
                ],
            ),
            output: PublicSiteOutput::class,
            provider: GetPublicSiteProvider::class,
        ),
    ],
    routePrefix: '/v1',
)]
final class PublicSiteResource
{
}
