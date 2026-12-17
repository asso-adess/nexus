<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Activity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\Operation;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Activity\AddActivityEntryProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Activity\ActivityLogProvider;

#[ApiResource(
    shortName: 'ActivityLog',
    operations: [
        new Get(
            uriTemplate: '/me/activity-log',
            openapi: new Operation(tags: self::TAGS, summary: 'My activity log and validated time'),
            security: "is_granted('ROLE_USER')",
            output: ActivityLogOutput::class,
            provider: ActivityLogProvider::class,
        ),
        new Post(
            uriTemplate: '/me/activity-log/entries',
            openapi: new Operation(tags: self::TAGS, summary: 'Add a personal entry to my activity log'),
            security: "is_granted('ROLE_USER')",
            input: AddActivityEntryInput::class,
            output: ActivityLogEntryOutput::class,
            processor: AddActivityEntryProcessor::class,
        ),
    ],
    routePrefix: '/v1',
)]
final class ActivityLogResource
{
    public const array TAGS = ['V1 - Volunteering'];
}
