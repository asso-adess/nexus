<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\Operation;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Publication\PublishPublicationProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Publication\WritePublicationProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Publication\ListStructurePublicationsProvider;

#[ApiResource(
    shortName: 'Publication',
    operations: [
        new Post(
            uriTemplate: '/structures/{structureId}/publications',
            openapi: new Operation(tags: self::TAGS, summary: 'Write a news item in one of the structure\'s languages (coordinators)'),
            security: "is_granted('ROLE_USER')",
            input: WritePublicationInput::class,
            output: PublicationOutput::class,
            read: false,
            processor: WritePublicationProcessor::class,
        ),
        new GetCollection(
            uriTemplate: '/structures/{structureId}/publications',
            openapi: new Operation(tags: self::TAGS, summary: 'Drafts and published items of a structure (coordinators)'),
            paginationEnabled: false,
            security: "is_granted('ROLE_USER')",
            output: PublicationOutput::class,
            provider: ListStructurePublicationsProvider::class,
        ),
        new Post(
            uriTemplate: '/publications/{id}/publish',
            openapi: new Operation(tags: self::TAGS, summary: 'Publish a news item (administrators of the structure)'),
            status: 200,
            security: "is_granted('ROLE_USER')",
            input: false,
            output: PublicationOutput::class,
            read: false,
            deserialize: false,
            processor: PublishPublicationProcessor::class,
        ),
    ],
    routePrefix: '/v1',
)]
final class PublicationResource
{
    public const array TAGS = ['V1 - Sites'];
}
