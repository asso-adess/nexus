<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\ExceptionalAccess;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\Operation;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\ExceptionalAccess\DecideExceptionalAccessProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\ExceptionalAccess\RequestExceptionalAccessProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\ExceptionalAccess\RevokeExceptionalAccessProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\ExceptionalAccess\ListExceptionalAccessesProvider;

/**
 * Exceptional access of a platform administrator to the content of a structure (issues #100 and #120).
 */
#[ApiResource(
    shortName: 'ExceptionalAccess',
    operations: [
        new GetCollection(
            uriTemplate: '/exceptional-accesses',
            openapi: new Operation(tags: self::TAGS, summary: 'The exceptional accesses, their decision and the trace of their uses (platform administrators: all; competent authority: those of its structures)'),
            paginationEnabled: false,
            security: "is_granted('ROLE_USER')",
            output: ExceptionalAccessOutput::class,
            provider: ListExceptionalAccessesProvider::class,
        ),
        new Post(
            uriTemplate: '/exceptional-accesses',
            openapi: new Operation(tags: self::TAGS, summary: 'Ask for a justified access to a structure, for at most 24 hours (platform administrators with a second factor)'),
            security: "is_granted('ROLE_USER')",
            input: RequestExceptionalAccessInput::class,
            output: ExceptionalAccessOutput::class,
            read: false,
            processor: RequestExceptionalAccessProcessor::class,
        ),
        new Post(
            uriTemplate: '/exceptional-accesses/{id}/decision',
            openapi: new Operation(tags: self::TAGS, summary: 'Approve or reject an exceptional access (the competent authority of the structure: its president or an express delegate, with a second factor)'),
            status: 200,
            security: "is_granted('ROLE_USER')",
            input: DecideExceptionalAccessInput::class,
            output: ExceptionalAccessOutput::class,
            read: false,
            processor: DecideExceptionalAccessProcessor::class,
        ),
        new Post(
            uriTemplate: '/exceptional-accesses/{id}/revocation',
            openapi: new Operation(tags: self::TAGS, summary: 'End an exceptional access before its end time (its beneficiary, a platform administrator or the competent authority of the structure)'),
            status: 200,
            security: "is_granted('ROLE_USER')",
            input: false,
            output: ExceptionalAccessOutput::class,
            read: false,
            deserialize: false,
            processor: RevokeExceptionalAccessProcessor::class,
        ),
    ],
    routePrefix: '/v1',
)]
final class ExceptionalAccessResource
{
    public const array TAGS = ['V1 - Identity'];
}
