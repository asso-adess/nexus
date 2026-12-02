<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Media;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\Operation;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication\PublicationResource;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Media\UploadMediaProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Media\ListMediaProvider;

#[ApiResource(
    shortName: 'Media',
    operations: [
        new Post(
            uriTemplate: '/structures/{structureId}/media',
            openapi: new Operation(tags: PublicationResource::TAGS, summary: 'Add an image (JPEG, PNG, WebP, GIF, at most 5 MB, base64) to the structure\'s media library (coordinators)'),
            security: "is_granted('ROLE_USER')",
            input: UploadMediaInput::class,
            output: MediaOutput::class,
            read: false,
            processor: UploadMediaProcessor::class,
        ),
        new GetCollection(
            uriTemplate: '/structures/{structureId}/media',
            openapi: new Operation(tags: PublicationResource::TAGS, summary: 'The structure\'s media library (coordinators)'),
            paginationEnabled: false,
            security: "is_granted('ROLE_USER')",
            output: MediaOutput::class,
            provider: ListMediaProvider::class,
        ),
    ],
    routePrefix: '/v1',
)]
final class MediaResource
{
}
