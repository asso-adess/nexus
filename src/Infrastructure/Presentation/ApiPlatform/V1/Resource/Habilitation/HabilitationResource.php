<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Habilitation;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\Operation;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Habilitation\GrantHabilitationProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Habilitation\RevokeHabilitationProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Habilitation\ListMyHabilitationsProvider;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Habilitation\ListStructureHabilitationsProvider;

#[ApiResource(
    shortName: 'Habilitation',
    operations: [
        new GetCollection(
            uriTemplate: '/structures/{structureId}/habilitations',
            openapi: new Operation(tags: self::TAGS, summary: 'Members of a structure and their roles (coordinators and administrators of the structure)'),
            paginationEnabled: false,
            security: "is_granted('ROLE_USER')",
            output: HabilitationOutput::class,
            provider: ListStructureHabilitationsProvider::class,
        ),
        new Post(
            uriTemplate: '/structures/{structureId}/habilitations',
            openapi: new Operation(tags: self::TAGS, summary: 'Give or change a role in the structure (administrators of the structure)'),
            security: "is_granted('ROLE_USER')",
            input: GrantHabilitationInput::class,
            output: HabilitationOutput::class,
            read: false,
            processor: GrantHabilitationProcessor::class,
        ),
        new Delete(
            uriTemplate: '/habilitations/{id}',
            openapi: new Operation(tags: self::TAGS, summary: 'Remove a role (administrators of the structure)'),
            security: "is_granted('ROLE_USER')",
            read: false,
            processor: RevokeHabilitationProcessor::class,
        ),
        new GetCollection(
            uriTemplate: '/me/habilitations',
            openapi: new Operation(tags: self::TAGS, summary: 'The structures of the signed-in account'),
            paginationEnabled: false,
            security: "is_granted('ROLE_USER')",
            output: HabilitationOutput::class,
            provider: ListMyHabilitationsProvider::class,
        ),
    ],
    routePrefix: '/v1',
)]
final class HabilitationResource
{
    public const array TAGS = ['V1 - Identity'];
}
