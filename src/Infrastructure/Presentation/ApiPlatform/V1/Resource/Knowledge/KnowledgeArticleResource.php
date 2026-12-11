<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Knowledge;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use ApiPlatform\OpenApi\Model\Operation;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Knowledge\ClassifyArticleProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Knowledge\DecideArticleUseProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Knowledge\QualifyArticleProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Knowledge\RewriteArticleProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Processor\Knowledge\WriteArticleProcessor;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Knowledge\GetArticleProvider;
use App\Infrastructure\Presentation\ApiPlatform\V1\State\Provider\Knowledge\SearchArticlesProvider;

#[ApiResource(
    shortName: 'KnowledgeArticle',
    operations: [
        new GetCollection(
            uriTemplate: '/knowledge-articles',
            openapi: new Operation(tags: self::TAGS, summary: 'Search the articles I may read (?q=, ?structureId=, ?theme=); anonymous visitors see public ones'),
            paginationEnabled: false,
            output: KnowledgeArticleOutput::class,
            provider: SearchArticlesProvider::class,
        ),
        new Post(
            uriTemplate: '/knowledge-articles',
            openapi: new Operation(tags: self::TAGS, summary: 'Write an article on behalf of one of my structures'),
            security: "is_granted('ROLE_USER')",
            input: WriteArticleInput::class,
            output: KnowledgeArticleOutput::class,
            processor: WriteArticleProcessor::class,
        ),
        new Get(
            uriTemplate: '/knowledge-articles/{id}',
            openapi: new Operation(tags: self::TAGS, summary: 'An article, when I may read it (404 otherwise)'),
            output: KnowledgeArticleOutput::class,
            provider: GetArticleProvider::class,
        ),
        new Put(
            uriTemplate: '/knowledge-articles/{id}',
            openapi: new Operation(tags: self::TAGS, summary: 'Rewrite a draft (its author or a coordinator)'),
            security: "is_granted('ROLE_USER')",
            input: RewriteArticleInput::class,
            output: KnowledgeArticleOutput::class,
            read: false,
            processor: RewriteArticleProcessor::class,
        ),
        new Post(
            uriTemplate: '/knowledge-articles/{id}/qualification',
            openapi: new Operation(tags: self::TAGS, summary: 'Submit, request changes, validate or archive an article'),
            status: 200,
            security: "is_granted('ROLE_USER')",
            input: QualifyArticleInput::class,
            output: KnowledgeArticleOutput::class,
            read: false,
            processor: QualifyArticleProcessor::class,
        ),
        new Post(
            uriTemplate: '/knowledge-articles/{id}/use-decisions',
            openapi: new Operation(tags: self::TAGS, summary: 'Authorise or withdraw the diffusion of a validated article outside its structure, allow or forbid its processing by an AI (administrators of its structure); every decision is kept'),
            status: 200,
            security: "is_granted('ROLE_USER')",
            input: DecideArticleUseInput::class,
            output: KnowledgeArticleOutput::class,
            read: false,
            processor: DecideArticleUseProcessor::class,
        ),
        new Post(
            uriTemplate: '/knowledge-articles/{id}/themes',
            openapi: new Operation(tags: self::TAGS, summary: 'Attach an article to themes of the master referential (its author or a coordinator)'),
            status: 200,
            security: "is_granted('ROLE_USER')",
            input: ClassifyArticleInput::class,
            output: KnowledgeArticleOutput::class,
            read: false,
            processor: ClassifyArticleProcessor::class,
        ),
    ],
    routePrefix: '/v1',
)]
final class KnowledgeArticleResource
{
    public const array TAGS = ['V1 - Knowledge'];
}
