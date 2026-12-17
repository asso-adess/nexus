<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Study;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use ApiPlatform\OpenApi\Model\Operation;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Study\AddStudyContributorProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Study\MoveStudyProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Study\OpenStudyProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Study\PublishStudyProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Study\WriteStudyAnalysisProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Study\GetStudyProvider;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Study\ListStudiesProvider;

#[ApiResource(
    shortName: 'Study',
    operations: [
        new Post(
            uriTemplate: '/structures/{structureId}/studies',
            openapi: new Operation(tags: self::TAGS, summary: 'Open a study of the structure and lead it (coordinators)'),
            security: "is_granted('ROLE_USER')",
            input: OpenStudyInput::class,
            output: StudyOutput::class,
            read: false,
            processor: OpenStudyProcessor::class,
        ),
        new GetCollection(
            uriTemplate: '/structures/{structureId}/studies',
            openapi: new Operation(tags: self::TAGS, summary: 'Studies of a structure (its members)'),
            paginationEnabled: false,
            security: "is_granted('ROLE_USER')",
            output: StudySummaryOutput::class,
            provider: ListStudiesProvider::class,
        ),
        new Get(
            uriTemplate: '/studies/{id}',
            openapi: new Operation(tags: self::TAGS, summary: 'A study (members of its structure)'),
            security: "is_granted('ROLE_USER')",
            output: StudyOutput::class,
            provider: GetStudyProvider::class,
        ),
        new Post(
            uriTemplate: '/studies/{id}/contributors',
            openapi: new Operation(tags: self::TAGS, summary: 'Invite a member of the structure to contribute (lead or administrators)'),
            status: 200,
            security: "is_granted('ROLE_USER')",
            input: AddStudyContributorInput::class,
            output: StudyOutput::class,
            read: false,
            processor: AddStudyContributorProcessor::class,
        ),
        new Put(
            uriTemplate: '/studies/{id}/analysis',
            openapi: new Operation(tags: self::TAGS, summary: 'Write the analysis of a draft study (lead and contributors)'),
            security: "is_granted('ROLE_USER')",
            input: WriteStudyAnalysisInput::class,
            output: StudyOutput::class,
            read: false,
            processor: WriteStudyAnalysisProcessor::class,
        ),
        new Post(
            uriTemplate: '/studies/{id}/transitions',
            openapi: new Operation(tags: self::TAGS, summary: 'Submit a study, or review it: validate / request_changes (a coordinator other than the lead)'),
            status: 200,
            security: "is_granted('ROLE_USER')",
            input: MoveStudyInput::class,
            output: StudyOutput::class,
            read: false,
            processor: MoveStudyProcessor::class,
        ),
        new Post(
            uriTemplate: '/studies/{id}/publication',
            openapi: new Operation(tags: self::TAGS, summary: 'Publish a validated study as a knowledge article (coordinators)'),
            status: 200,
            security: "is_granted('ROLE_USER')",
            input: PublishStudyInput::class,
            output: StudyOutput::class,
            read: false,
            processor: PublishStudyProcessor::class,
        ),
    ],
    routePrefix: '/v1',
)]
final class StudyResource
{
    public const array TAGS = ['V1 - Studies'];
}
