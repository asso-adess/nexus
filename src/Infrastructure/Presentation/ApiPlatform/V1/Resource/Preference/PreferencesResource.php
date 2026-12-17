<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Preference;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\Put;
use ApiPlatform\OpenApi\Model\Operation;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Notification\InboxResource;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Preference\UpdatePreferencesProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Preference\PreferencesProvider;

#[ApiResource(
    shortName: 'Preferences',
    operations: [
        new Get(
            uriTemplate: '/me/preferences',
            openapi: new Operation(tags: InboxResource::TAGS, summary: 'My digest frequency, quiet hours and availability'),
            security: "is_granted('ROLE_USER')",
            output: PreferencesOutput::class,
            provider: PreferencesProvider::class,
        ),
        new Put(
            uriTemplate: '/me/preferences',
            openapi: new Operation(tags: InboxResource::TAGS, summary: 'Update my preferences'),
            security: "is_granted('ROLE_USER')",
            input: PreferencesInput::class,
            output: PreferencesOutput::class,
            read: false,
            processor: UpdatePreferencesProcessor::class,
        ),
    ],
    routePrefix: '/v1',
)]
final class PreferencesResource
{
}
