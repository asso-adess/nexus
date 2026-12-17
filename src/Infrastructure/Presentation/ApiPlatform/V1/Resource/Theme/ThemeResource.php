<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Theme;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use ApiPlatform\OpenApi\Model\Operation;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Theme\CreateThemeProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Theme\UpdateThemeProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Theme\ListThemesProvider;

#[ApiResource(
    shortName: 'Theme',
    operations: [
        new GetCollection(
            uriTemplate: '/themes',
            openapi: new Operation(tags: self::TAGS, summary: 'The master referential of themes'),
            paginationEnabled: false,
            output: ThemeOutput::class,
            provider: ListThemesProvider::class,
        ),
        new Post(
            uriTemplate: '/themes',
            openapi: new Operation(tags: self::TAGS, summary: 'Add a theme (platform administrators)'),
            security: "is_granted('ROLE_USER')",
            input: CreateThemeInput::class,
            output: ThemeOutput::class,
            processor: CreateThemeProcessor::class,
        ),
        new Put(
            uriTemplate: '/themes/{code}',
            openapi: new Operation(tags: self::TAGS, summary: 'Rename a theme or change its keywords (platform administrators)'),
            security: "is_granted('ROLE_USER')",
            input: UpdateThemeInput::class,
            output: ThemeOutput::class,
            read: false,
            processor: UpdateThemeProcessor::class,
        ),
    ],
    routePrefix: '/v1',
)]
final class ThemeResource
{
    public const array TAGS = ['V1 - Brain'];
}
