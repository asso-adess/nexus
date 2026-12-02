<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Project;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\Operation;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Project\CreateProjectProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Project\GetProjectProvider;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Project\ListProjectsProvider;

#[ApiResource(
    shortName: 'Project',
    operations: [
        new Post(
            uriTemplate: '/structures/{structureId}/projects',
            openapi: new Operation(tags: self::TAGS, summary: 'Create a project in a structure (coordinators)'),
            security: "is_granted('ROLE_USER')",
            input: CreateProjectInput::class,
            output: ProjectOutput::class,
            read: false,
            processor: CreateProjectProcessor::class,
        ),
        new GetCollection(
            uriTemplate: '/structures/{structureId}/projects',
            openapi: new Operation(tags: self::TAGS, summary: 'Projects of a structure (its members)'),
            paginationEnabled: false,
            security: "is_granted('ROLE_USER')",
            output: ProjectOutput::class,
            provider: ListProjectsProvider::class,
        ),
        new Get(
            uriTemplate: '/projects/{id}',
            openapi: new Operation(tags: self::TAGS, summary: 'A project (members of its structure)'),
            security: "is_granted('ROLE_USER')",
            output: ProjectOutput::class,
            provider: GetProjectProvider::class,
        ),
    ],
    routePrefix: '/v1',
)]
final class ProjectResource
{
    public const array TAGS = ['V1 - Connect'];
}
