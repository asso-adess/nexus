<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Brain;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\Operation;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Brain\AssistProcessor;

#[ApiResource(
    shortName: 'Assistance',
    operations: [
        new Post(
            uriTemplate: '/assistance',
            openapi: new Operation(tags: self::TAGS, summary: 'Explained recommendations of articles and members for a need, by deterministic rules (coordinators)'),
            status: 200,
            security: "is_granted('ROLE_USER')",
            input: AssistInput::class,
            output: AssistanceOutput::class,
            processor: AssistProcessor::class,
        ),
    ],
    routePrefix: '/v1',
)]
final class AssistanceResource
{
    public const array TAGS = ['V1 - Brain'];
}
