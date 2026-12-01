<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Skill;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\Operation;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Skill\CreateSkillProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Skill\ListSkillsProvider;

#[ApiResource(
    shortName: 'Skill',
    operations: [
        new GetCollection(
            uriTemplate: '/skills',
            openapi: new Operation(tags: self::TAGS, summary: 'The skills referential'),
            paginationEnabled: false,
            security: "is_granted('ROLE_USER')",
            output: SkillOutput::class,
            provider: ListSkillsProvider::class,
        ),
        new Post(
            uriTemplate: '/skills',
            openapi: new Operation(tags: self::TAGS, summary: 'Add a skill to the referential (platform administrators)'),
            security: "is_granted('ROLE_USER')",
            input: CreateSkillInput::class,
            output: SkillOutput::class,
            processor: CreateSkillProcessor::class,
        ),
    ],
    routePrefix: '/v1',
)]
final class SkillResource
{
    public const array TAGS = ['V1 - Skills'];
}
