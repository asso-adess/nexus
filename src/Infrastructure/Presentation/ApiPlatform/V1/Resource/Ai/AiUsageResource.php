<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Ai;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\Put;
use ApiPlatform\OpenApi\Model\Operation;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Ai\SetAiBudgetProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Ai\SwitchAiProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Ai\GetAiUsageProvider;

#[ApiResource(
    shortName: 'AiUsage',
    operations: [
        new Get(
            uriTemplate: '/structures/{structureId}/ai-usage',
            openapi: new Operation(tags: AiSuggestionResource::TAGS, summary: 'Monthly AI budget and usage log of a structure (its coordinators)'),
            security: "is_granted('ROLE_USER')",
            output: AiUsageOutput::class,
            provider: GetAiUsageProvider::class,
        ),
        new Put(
            uriTemplate: '/structures/{structureId}/ai-budget',
            openapi: new Operation(tags: AiSuggestionResource::TAGS, summary: 'Set the monthly AI budget of a structure, in usage units (platform administrators)'),
            security: "is_granted('ROLE_USER')",
            input: SetAiBudgetInput::class,
            output: AiUsageOutput::class,
            read: false,
            processor: SetAiBudgetProcessor::class,
        ),
        new Put(
            uriTemplate: '/structures/{structureId}/ai-activation',
            openapi: new Operation(tags: AiSuggestionResource::TAGS, summary: 'Expressly activate or deactivate AI processing for a structure (platform administrators)'),
            security: "is_granted('ROLE_USER')",
            input: SwitchAiInput::class,
            output: AiUsageOutput::class,
            read: false,
            processor: SwitchAiProcessor::class,
        ),
    ],
    routePrefix: '/v1',
)]
final class AiUsageResource
{
}
