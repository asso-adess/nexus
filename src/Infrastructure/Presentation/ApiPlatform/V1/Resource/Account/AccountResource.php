<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Account;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\Operation;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Account\RegisterAccountProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Account\MeProvider;

#[ApiResource(
    shortName: 'Account',
    operations: [
        new Post(
            uriTemplate: '/accounts',
            openapi: new Operation(tags: self::TAGS, summary: 'Register an account (pending until validated)'),
            input: RegisterAccountInput::class,
            output: AccountOutput::class,
            processor: RegisterAccountProcessor::class,
        ),
        new Get(
            uriTemplate: '/me',
            openapi: new Operation(tags: self::TAGS, summary: 'The signed-in account'),
            security: "is_granted('ROLE_USER')",
            output: AccountOutput::class,
            provider: MeProvider::class,
        ),
    ],
    routePrefix: '/v1',
)]
final class AccountResource
{
    public const array TAGS = ['V1 - Identity'];
}
