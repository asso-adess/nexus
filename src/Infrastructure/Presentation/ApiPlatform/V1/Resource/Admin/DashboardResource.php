<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Admin;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\OpenApi\Model\Operation;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Admin\DashboardProvider;

#[ApiResource(
    shortName: 'AdminDashboard',
    operations: [
        new Get(
            uriTemplate: '/admin/dashboard',
            openapi: new Operation(tags: ['V1 - Back office'], summary: 'Key figures of the back office (platform administrators)'),
            security: "is_granted('ROLE_USER')",
            output: DashboardOutput::class,
            provider: DashboardProvider::class,
        ),
    ],
    routePrefix: '/v1',
)]
final class DashboardResource
{
}
