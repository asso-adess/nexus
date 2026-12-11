<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Contribution;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\Operation;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Project\ProjectResource;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Contribution\DeclareContributionProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Contribution\ReviewContributionProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Contribution\MyContributionsProvider;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Contribution\PendingContributionsProvider;

#[ApiResource(
    shortName: 'Contribution',
    operations: [
        new Post(
            uriTemplate: '/missions/{missionId}/contributions',
            openapi: new Operation(tags: ProjectResource::TAGS, summary: 'Declare time given to a mission (assigned volunteers)'),
            security: "is_granted('ROLE_USER')",
            input: DeclareContributionInput::class,
            output: ContributionOutput::class,
            read: false,
            processor: DeclareContributionProcessor::class,
        ),
        new GetCollection(
            uriTemplate: '/me/contributions',
            openapi: new Operation(tags: ProjectResource::TAGS, summary: 'My contributions'),
            paginationEnabled: false,
            security: "is_granted('ROLE_USER')",
            output: ContributionOutput::class,
            provider: MyContributionsProvider::class,
        ),
        new GetCollection(
            uriTemplate: '/structures/{structureId}/contributions',
            openapi: new Operation(tags: ProjectResource::TAGS, summary: 'Contributions waiting for review (coordinators)'),
            paginationEnabled: false,
            security: "is_granted('ROLE_USER')",
            output: ContributionOutput::class,
            provider: PendingContributionsProvider::class,
        ),
        new Post(
            uriTemplate: '/contributions/{id}/review',
            openapi: new Operation(tags: ProjectResource::TAGS, summary: 'Validate or reject a contribution (coordinators)'),
            status: 200,
            security: "is_granted('ROLE_USER')",
            input: ReviewContributionInput::class,
            output: ContributionOutput::class,
            read: false,
            processor: ReviewContributionProcessor::class,
        ),
    ],
    routePrefix: '/v1',
)]
final class ContributionResource
{
}
