<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use ApiPlatform\OpenApi\Model\Operation;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Publication\EditPublicationProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Publication\MovePublicationProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Publication\PublishPublicationProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Publication\RestorePublicationRevisionProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Publication\TranslatePublicationProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Publication\WritePublicationProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Publication\GetPublicationProvider;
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
        new Get(
            uriTemplate: '/publications/{id}',
            openapi: new Operation(tags: self::TAGS, summary: 'A publication with its versions and the transitions the reader may apply (coordinators)'),
            security: "is_granted('ROLE_USER')",
            output: PublicationEditorOutput::class,
            provider: GetPublicationProvider::class,
        ),
        new Put(
            uriTemplate: '/publications/{id}',
            openapi: new Operation(tags: self::TAGS, summary: 'Revise a publication; the new version is kept (coordinators)'),
            security: "is_granted('ROLE_USER')",
            input: EditPublicationInput::class,
            output: PublicationOutput::class,
            read: false,
            processor: EditPublicationProcessor::class,
        ),
        new Post(
            uriTemplate: '/publications/{id}/transitions',
            openapi: new Operation(tags: self::TAGS, summary: 'Editorial workflow: submit (coordinators); request_changes, publish, schedule (with publishAt), unschedule, unpublish (administrators)'),
            status: 200,
            security: "is_granted('ROLE_USER')",
            input: MovePublicationInput::class,
            output: PublicationOutput::class,
            read: false,
            processor: MovePublicationProcessor::class,
        ),
        new Post(
            uriTemplate: '/publications/{id}/revisions/{number}/restore',
            openapi: new Operation(tags: self::TAGS, summary: 'Bring back the title and text of an earlier version, as a new version (coordinators)'),
            status: 200,
            security: "is_granted('ROLE_USER')",
            input: false,
            output: PublicationOutput::class,
            read: false,
            deserialize: false,
            processor: RestorePublicationRevisionProcessor::class,
        ),
        new Post(
            uriTemplate: '/publications/{id}/translations',
            openapi: new Operation(tags: self::TAGS, summary: 'Start the translation of an article in another language of the structure: a linked draft with its content (coordinators)'),
            security: "is_granted('ROLE_USER')",
            input: TranslatePublicationInput::class,
            output: PublicationOutput::class,
            read: false,
            processor: TranslatePublicationProcessor::class,
        ),
    ],
    routePrefix: '/v1',
)]
final class PublicationResource
{
    public const array TAGS = ['V1 - Sites'];
}
