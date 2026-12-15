<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Mandate;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\Operation;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Mandate\GrantDelegationProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Mandate\RevokeDelegationProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Mandate\ListStructureDelegationsProvider;

/**
 * Express delegations of a power by the holder of a mandate (issue #119, LOT 01 step 3).
 */
#[ApiResource(
    shortName: 'Delegation',
    operations: [
        new GetCollection(
            uriTemplate: '/structures/{structureId}/delegations',
            openapi: new Operation(tags: MandateResource::TAGS, summary: 'The delegations given in a structure (administrators, and the people who hold a function or a delegation there)'),
            paginationEnabled: false,
            security: "is_granted('ROLE_USER')",
            output: DelegationOutput::class,
            provider: ListStructureDelegationsProvider::class,
        ),
        new Post(
            uriTemplate: '/structures/{structureId}/delegations',
            openapi: new Operation(tags: MandateResource::TAGS, summary: 'Delegate a power for a stated object and a limited time (the holder of a mandate that gives it)'),
            security: "is_granted('ROLE_USER')",
            input: GrantDelegationInput::class,
            output: DelegationOutput::class,
            read: false,
            processor: GrantDelegationProcessor::class,
        ),
        new Post(
            uriTemplate: '/delegations/{id}/revocation',
            openapi: new Operation(tags: MandateResource::TAGS, summary: 'Revoke a delegation (who gave it, who holds the power by mandate, or the delegate)'),
            status: 200,
            security: "is_granted('ROLE_USER')",
            input: false,
            output: DelegationOutput::class,
            read: false,
            deserialize: false,
            processor: RevokeDelegationProcessor::class,
        ),
    ],
    routePrefix: '/v1',
)]
final class DelegationResource {}
