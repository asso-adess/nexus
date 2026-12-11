<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Ai;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\OpenApi\Model\Operation;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Ai\DecideSuggestionProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Ai\SuggestSummaryProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Ai\ListArticleSuggestionsProvider;

#[ApiResource(
    shortName: 'AiSuggestion',
    operations: [
        new Post(
            uriTemplate: '/knowledge-articles/{id}/summary-suggestions',
            openapi: new Operation(tags: self::TAGS, summary: 'Ask the AI for a summary proposal (author or coordinator); 422 when AI is disabled'),
            security: "is_granted('ROLE_USER')",
            input: false,
            output: SuggestionOutput::class,
            read: false,
            deserialize: false,
            processor: SuggestSummaryProcessor::class,
        ),
        new GetCollection(
            uriTemplate: '/knowledge-articles/{id}/summary-suggestions',
            openapi: new Operation(tags: self::TAGS, summary: 'The AI proposals for an article (author or coordinator)'),
            paginationEnabled: false,
            security: "is_granted('ROLE_USER')",
            output: SuggestionOutput::class,
            provider: ListArticleSuggestionsProvider::class,
        ),
        new Post(
            uriTemplate: '/ai-suggestions/{id}/decision',
            openapi: new Operation(tags: self::TAGS, summary: 'Accept (into the draft) or reject an AI proposal'),
            status: 200,
            security: "is_granted('ROLE_USER')",
            input: DecideSuggestionInput::class,
            output: SuggestionOutput::class,
            read: false,
            processor: DecideSuggestionProcessor::class,
        ),
    ],
    routePrefix: '/v1',
)]
final class AiSuggestionResource
{
    public const array TAGS = ['V1 - AI'];
}
