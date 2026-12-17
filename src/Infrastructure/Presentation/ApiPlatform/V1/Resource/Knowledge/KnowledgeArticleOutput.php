<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Knowledge;

use App\Domain\ReadModel\Knowledge\ArticleDecisionDetails;
use App\Domain\ReadModel\Knowledge\KnowledgeArticleDetails;

final readonly class KnowledgeArticleOutput
{
    /**
     * @param list<string>                                                                                  $transitions
     * @param list<string>                                                                                  $themes
     * @param string|null                                                                                   $effectiveLevel  level at which the article is actually diffused, null while not validated
     * @param string|null                                                                                   $authorisedLevel diffusion outside its structure expressly authorised, null when none is
     * @param list<array{kind: string, scope: string, decidedBy: string, decidedByName: string, decidedAt: string}> $decisions       history of the decisions about its use (for those who manage it)
     */
    public function __construct(
        public string $id,
        public string $structureId,
        public string $title,
        public string $content,
        public string $level,
        public string $status,
        public string $updatedAt,
        public array $transitions,
        public array $themes,
        public ?string $effectiveLevel,
        public ?string $authorisedLevel,
        public bool $aiProcessingAllowed,
        public array $decisions,
    ) {}

    public static function fromReadModel(KnowledgeArticleDetails $article): self
    {
        return new self(
            $article->id,
            $article->structureId,
            $article->title,
            $article->content,
            $article->level,
            $article->status,
            $article->updatedAt->format(\DATE_ATOM),
            $article->transitions,
            $article->themes,
            $article->effectiveLevel,
            $article->authorisedLevel,
            $article->aiProcessingAllowed,
            array_map(static fn (ArticleDecisionDetails $decision): array => [
                'kind' => $decision->kind,
                'scope' => $decision->scope,
                'decidedBy' => $decision->decidedBy,
                'decidedByName' => $decision->decidedByName,
                'decidedAt' => $decision->decidedAt->format(\DATE_ATOM),
            ], $article->decisions),
        );
    }
}
