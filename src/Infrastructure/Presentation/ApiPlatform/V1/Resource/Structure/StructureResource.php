<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Structure;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\Operation;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Structure\CreateStructureProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Structure\GetStructureProvider;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Structure\ListStructuresProvider;

#[ApiResource(
    shortName: 'Structure',
    operations: [
        new GetCollection(
            uriTemplate: '/structures',
            openapi: new Operation(tags: self::TAGS, summary: 'List the structures of the network'),
            paginationEnabled: false,
            output: StructureOutput::class,
            provider: ListStructuresProvider::class,
        ),
        new Get(
            uriTemplate: '/structures/{id}',
            openapi: new Operation(tags: self::TAGS, summary: 'Get a structure'),
            output: StructureOutput::class,
            provider: GetStructureProvider::class,
        ),
        new Post(
            uriTemplate: '/structures',
            openapi: new Operation(tags: self::TAGS, summary: 'Register ADESS International or a national association (platform administrators)'),
            security: "is_granted('ROLE_PLATFORM_ADMIN')",
            input: CreateStructureInput::class,
            output: StructureOutput::class,
            processor: CreateStructureProcessor::class,
        ),
    ],
    routePrefix: '/v1',
)]
final class StructureResource
{
    public const array TAGS = ['V1 - Organisation'];
}
