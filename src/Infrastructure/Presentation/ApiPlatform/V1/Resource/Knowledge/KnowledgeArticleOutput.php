<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Knowledge;

use App\Domain\ReadModel\Knowledge\KnowledgeArticleDetails;

final readonly class KnowledgeArticleOutput
{
    /**
     * @param list<string> $transitions
     * @param list<string> $themes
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
    ) {}

    public static function fromReadModel(KnowledgeArticleDetails $article): self
    {
        return new self($article->id, $article->structureId, $article->title, $article->content, $article->level, $article->status, $article->updatedAt->format(\DATE_ATOM), $article->transitions, $article->themes);
    }
}
