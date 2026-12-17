<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Skill;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\Operation;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Skill\DeclareSkillProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Skill\VerifySkillProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Skill\ListMemberSkillsProvider;

#[ApiResource(
    shortName: 'MemberSkill',
    operations: [
        new Post(
            uriTemplate: '/me/skills',
            openapi: new Operation(tags: SkillResource::TAGS, summary: 'Declare one of my skills'),
            security: "is_granted('ROLE_USER')",
            input: DeclareSkillInput::class,
            output: MemberSkillOutput::class,
            processor: DeclareSkillProcessor::class,
        ),
        new GetCollection(
            uriTemplate: '/accounts/{accountId}/skills',
            openapi: new Operation(tags: SkillResource::TAGS, summary: 'Skills of a member (the member and the coordinators of their structures)'),
            paginationEnabled: false,
            security: "is_granted('ROLE_USER')",
            output: MemberSkillOutput::class,
            provider: ListMemberSkillsProvider::class,
        ),
        new Post(
            uriTemplate: '/member-skills/{id}/verify',
            openapi: new Operation(tags: SkillResource::TAGS, summary: 'Verify a declared skill (coordinators of a structure of the member)'),
            status: 200,
            security: "is_granted('ROLE_USER')",
            input: false,
            output: MemberSkillOutput::class,
            read: false,
            deserialize: false,
            processor: VerifySkillProcessor::class,
        ),
    ],
    routePrefix: '/v1',
)]
final class MemberSkillResource
{
}
