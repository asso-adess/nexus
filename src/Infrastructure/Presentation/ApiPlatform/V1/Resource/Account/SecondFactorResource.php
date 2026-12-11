<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Account;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\Operation;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Account\ActivateSecondFactorProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Account\DeactivateSecondFactorProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Account\ProposeSecondFactorProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Account\ResetSecondFactorProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Account\VerifySecondFactorProcessor;

/**
 * Two-factor authentication (issue #95): time-based one-time passwords and recovery codes.
 */
#[ApiResource(
    shortName: 'SecondFactor',
    operations: [
        new Post(
            uriTemplate: '/auth/second-factor',
            openapi: new Operation(tags: AccountResource::TAGS, summary: 'Give the second factor after the password (when the sign-in answered secondFactorRequired)'),
            status: 200,
            security: "is_granted('ROLE_USER')",
            input: SecondFactorCodeInput::class,
            output: AccountOutput::class,
            read: false,
            processor: VerifySecondFactorProcessor::class,
        ),
        new Post(
            uriTemplate: '/me/second-factor/proposal',
            openapi: new Operation(tags: AccountResource::TAGS, summary: 'Propose a new second factor: a secret for an authenticator application'),
            status: 200,
            security: "is_granted('ROLE_USER')",
            input: false,
            output: SecondFactorEnrollmentOutput::class,
            read: false,
            deserialize: false,
            processor: ProposeSecondFactorProcessor::class,
        ),
        new Post(
            uriTemplate: '/me/second-factor/activation',
            openapi: new Operation(tags: AccountResource::TAGS, summary: 'Confirm the proposed second factor with a code; answers the recovery codes, shown once'),
            status: 200,
            security: "is_granted('ROLE_USER')",
            input: SecondFactorCodeInput::class,
            output: RecoveryCodesOutput::class,
            read: false,
            processor: ActivateSecondFactorProcessor::class,
        ),
        new Post(
            uriTemplate: '/me/second-factor/deactivation',
            openapi: new Operation(tags: AccountResource::TAGS, summary: 'Deactivate the second factor, with a valid code'),
            status: 200,
            security: "is_granted('ROLE_USER')",
            input: SecondFactorCodeInput::class,
            output: AccountOutput::class,
            read: false,
            processor: DeactivateSecondFactorProcessor::class,
        ),
        new Post(
            uriTemplate: '/accounts/{id}/second-factor/reset',
            openapi: new Operation(tags: AccountResource::TAGS, summary: 'Remove the second factor of an account and close its sessions (platform administrators)'),
            status: 200,
            security: "is_granted('ROLE_USER')",
            input: false,
            output: AccountOutput::class,
            read: false,
            deserialize: false,
            processor: ResetSecondFactorProcessor::class,
        ),
    ],
    routePrefix: '/v1',
)]
final class SecondFactorResource
{
}
