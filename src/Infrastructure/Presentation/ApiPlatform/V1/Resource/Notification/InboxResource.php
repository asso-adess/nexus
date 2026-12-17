<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Notification;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\Operation;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Notification\MarkNotificationsReadProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Notification\InboxProvider;

#[ApiResource(
    shortName: 'Inbox',
    operations: [
        new Get(
            uriTemplate: '/me/notifications',
            openapi: new Operation(tags: self::TAGS, summary: 'My notifications and unread count'),
            security: "is_granted('ROLE_USER')",
            output: InboxOutput::class,
            provider: InboxProvider::class,
        ),
        new Post(
            uriTemplate: '/me/notifications/{id}/read',
            openapi: new Operation(tags: self::TAGS, summary: 'Mark one of my notifications as read'),
            status: 200,
            security: "is_granted('ROLE_USER')",
            input: false,
            output: InboxOutput::class,
            read: false,
            deserialize: false,
            processor: MarkNotificationsReadProcessor::class,
        ),
        new Post(
            uriTemplate: '/me/notifications/read-all',
            openapi: new Operation(tags: self::TAGS, summary: 'Mark all my notifications as read'),
            status: 200,
            security: "is_granted('ROLE_USER')",
            input: false,
            output: InboxOutput::class,
            read: false,
            deserialize: false,
            processor: MarkNotificationsReadProcessor::class,
        ),
    ],
    routePrefix: '/v1',
)]
final class InboxResource
{
    public const array TAGS = ['V1 - Notifications'];
}
