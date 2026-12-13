<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Document;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\Operation;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Document\ChangeDocumentVersionStatusProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Document\CreateDocumentProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Document\PrepareDocumentVersionProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Document\RenameDocumentProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Document\ReviseDocumentVersionProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Document\GetDocumentProvider;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Document\ListStructureDocumentsProvider;

/**
 * Documents of the structures, their versions and their history (issue #114, LOT 01 step 6).
 */
#[ApiResource(
    shortName: 'Document',
    operations: [
        new GetCollection(
            uriTemplate: '/structures/{structureId}/documents',
            openapi: new Operation(tags: self::TAGS, summary: 'The documents of a structure: in force for its members, all of them for its coordinators and administrators'),
            paginationEnabled: false,
            security: "is_granted('ROLE_USER')",
            output: DocumentOutput::class,
            provider: ListStructureDocumentsProvider::class,
        ),
        new Post(
            uriTemplate: '/structures/{structureId}/documents',
            openapi: new Operation(tags: self::TAGS, summary: 'Register a document with the text of its first, preparatory version (coordinators)'),
            security: "is_granted('ROLE_USER')",
            input: CreateDocumentInput::class,
            output: DocumentOutput::class,
            read: false,
            processor: CreateDocumentProcessor::class,
        ),
        new Get(
            uriTemplate: '/documents/{id}',
            openapi: new Operation(tags: self::TAGS, summary: 'A document: its version in force, or every version and the history for its coordinators and administrators'),
            security: "is_granted('ROLE_USER')",
            output: DocumentOutput::class,
            provider: GetDocumentProvider::class,
        ),
        new Post(
            uriTemplate: '/documents/{id}/rename',
            openapi: new Operation(tags: self::TAGS, summary: 'Change the reference, title or classification of a document (coordinators)'),
            status: 200,
            security: "is_granted('ROLE_USER')",
            input: RenameDocumentInput::class,
            output: DocumentOutput::class,
            read: false,
            processor: RenameDocumentProcessor::class,
        ),
        new Post(
            uriTemplate: '/documents/{id}/versions',
            openapi: new Operation(tags: self::TAGS, summary: 'Prepare a new version of a document (coordinators)'),
            security: "is_granted('ROLE_USER')",
            input: DocumentVersionContentInput::class,
            output: DocumentOutput::class,
            read: false,
            processor: PrepareDocumentVersionProcessor::class,
        ),
        new Post(
            uriTemplate: '/document-versions/{id}/revision',
            openapi: new Operation(tags: self::TAGS, summary: 'Rewrite the text of a preparatory version (coordinators)'),
            status: 200,
            security: "is_granted('ROLE_USER')",
            input: DocumentVersionContentInput::class,
            output: DocumentOutput::class,
            read: false,
            processor: ReviseDocumentVersionProcessor::class,
        ),
        new Post(
            uriTemplate: '/document-versions/{id}/status',
            openapi: new Operation(tags: self::TAGS, summary: 'Approve (never one\'s own version), bring into force or archive a version (administrators of the structure)'),
            status: 200,
            security: "is_granted('ROLE_USER')",
            input: ChangeDocumentVersionStatusInput::class,
            output: DocumentOutput::class,
            read: false,
            processor: ChangeDocumentVersionStatusProcessor::class,
        ),
    ],
    routePrefix: '/v1',
)]
final class DocumentResource
{
    public const array TAGS = ['V1 - Documents'];
}
