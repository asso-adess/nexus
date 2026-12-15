<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Mandate;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\Operation;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Mandate\EndMandateProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Mandate\RecordMandateProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Mandate\ListStructureMandatesProvider;

/**
 * Functions and mandates held in the structures (issue #119, LOT 01 step 3).
 */
#[ApiResource(
    shortName: 'Mandate',
    operations: [
        new GetCollection(
            uriTemplate: '/structures/{structureId}/mandates',
            openapi: new Operation(tags: self::TAGS, summary: 'The functions held in a structure, with their proofs (administrators, and the people who hold a function or a delegation there)'),
            paginationEnabled: false,
            security: "is_granted('ROLE_USER')",
            output: MandateOutput::class,
            provider: ListStructureMandatesProvider::class,
        ),
        new Post(
            uriTemplate: '/structures/{structureId}/mandates',
            openapi: new Operation(tags: self::TAGS, summary: 'Record that a person holds a function, from the proof of their designation (administrators, never for themselves)'),
            security: "is_granted('ROLE_USER')",
            input: RecordMandateInput::class,
            output: MandateOutput::class,
            read: false,
            processor: RecordMandateProcessor::class,
        ),
        new Post(
            uriTemplate: '/mandates/{id}/end',
            openapi: new Operation(tags: self::TAGS, summary: 'Record the end of a mandate before its term, from the decision that ends it (administrators)'),
            status: 200,
            security: "is_granted('ROLE_USER')",
            input: EndMandateInput::class,
            output: MandateOutput::class,
            read: false,
            processor: EndMandateProcessor::class,
        ),
    ],
    routePrefix: '/v1',
)]
final class MandateResource
{
    public const array TAGS = ['V1 - Identity'];
}
