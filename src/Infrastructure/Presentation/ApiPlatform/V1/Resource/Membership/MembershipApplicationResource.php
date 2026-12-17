<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Membership;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\Operation;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Membership\ApplyForMembershipProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Membership\DecideApplicationProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Membership\ListApplicationsProvider;

#[ApiResource(
    shortName: 'MembershipApplication',
    operations: [
        new Post(
            uriTemplate: '/structures/{structureId}/applications',
            openapi: new Operation(tags: self::TAGS, summary: 'Apply to join a structure'),
            security: "is_granted('ROLE_USER')",
            input: ApplyForMembershipInput::class,
            output: MembershipApplicationOutput::class,
            read: false,
            processor: ApplyForMembershipProcessor::class,
        ),
        new GetCollection(
            uriTemplate: '/structures/{structureId}/applications',
            openapi: new Operation(tags: self::TAGS, summary: 'Applications to a structure, ?status= (administrators of the structure)'),
            paginationEnabled: false,
            security: "is_granted('ROLE_USER')",
            output: MembershipApplicationOutput::class,
            provider: ListApplicationsProvider::class,
        ),
        new Post(
            uriTemplate: '/applications/{id}/decision',
            openapi: new Operation(tags: self::TAGS, summary: 'Accept or reject an application (administrators of the structure)'),
            status: 200,
            security: "is_granted('ROLE_USER')",
            input: DecideApplicationInput::class,
            output: MembershipApplicationOutput::class,
            read: false,
            processor: DecideApplicationProcessor::class,
        ),
    ],
    routePrefix: '/v1',
)]
final class MembershipApplicationResource
{
    public const array TAGS = ['V1 - Back office'];
}
