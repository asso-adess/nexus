<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Decision;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\OpenApi\Model\Operation;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Decision\ListAccountDecisionsProvider;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Decision\ListStructureDecisionsProvider;

#[ApiResource(
    shortName: 'Decision',
    operations: [
        new GetCollection(
            uriTemplate: '/structures/{structureId}/decisions',
            openapi: new Operation(tags: self::TAGS, summary: 'History of the membership and habilitation decisions of a structure (administrators of the structure)'),
            paginationEnabled: false,
            security: "is_granted('ROLE_USER')",
            output: DecisionRecordOutput::class,
            provider: ListStructureDecisionsProvider::class,
        ),
        new GetCollection(
            uriTemplate: '/accounts/{accountId}/decisions',
            openapi: new Operation(tags: self::TAGS, summary: 'History of the decisions about an account (the person concerned and platform administrators)'),
            paginationEnabled: false,
            security: "is_granted('ROLE_USER')",
            output: DecisionRecordOutput::class,
            provider: ListAccountDecisionsProvider::class,
        ),
    ],
    routePrefix: '/v1',
)]
final class DecisionRecordResource
{
    public const array TAGS = ['V1 - Identity'];
}
