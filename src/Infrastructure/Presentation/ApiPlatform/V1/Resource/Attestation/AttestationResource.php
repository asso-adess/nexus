<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Attestation;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\Operation;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Activity\ActivityLogResource;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Attestation\IssueAttestationProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Attestation\MyAttestationsProvider;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Attestation\VerifyAttestationProvider;

#[ApiResource(
    shortName: 'Attestation',
    operations: [
        new Post(
            uriTemplate: '/structures/{structureId}/attestations',
            openapi: new Operation(tags: ActivityLogResource::TAGS, summary: 'Issue an attestation to a member (administrators of the structure)'),
            security: "is_granted('ROLE_USER')",
            input: IssueAttestationInput::class,
            output: AttestationOutput::class,
            read: false,
            processor: IssueAttestationProcessor::class,
        ),
        new GetCollection(
            uriTemplate: '/me/attestations',
            openapi: new Operation(tags: ActivityLogResource::TAGS, summary: 'My attestations'),
            paginationEnabled: false,
            security: "is_granted('ROLE_USER')",
            output: AttestationOutput::class,
            provider: MyAttestationsProvider::class,
        ),
        new Get(
            uriTemplate: '/attestations/{code}',
            openapi: new Operation(tags: ActivityLogResource::TAGS, summary: 'Public verification of an attestation by its code'),
            output: AttestationOutput::class,
            provider: VerifyAttestationProvider::class,
        ),
    ],
    routePrefix: '/v1',
)]
final class AttestationResource
{
}
