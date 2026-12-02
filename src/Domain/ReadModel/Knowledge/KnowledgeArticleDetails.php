<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Knowledge;

use App\Domain\Entity\KnowledgeArticle;

final readonly class KnowledgeArticleDetails
{
    /**
     * @param list<string> $transitions what the reader may do next in the qualification workflow
     * @param list<string> $themes      codes of the themes of the master referential
     */
    public function __construct(
        public string $id,
        public string $structureId,
        public string $authorId,
        public string $title,
        public string $content,
        public string $level,
        public string $status,
        public \DateTimeImmutable $updatedAt,
        public array $transitions = [],
        public array $themes = [],
        public bool $canEdit = false,
    ) {}

    /**
     * @param list<string> $transitions
     */
    public static function of(KnowledgeArticle $article, array $transitions = [], bool $canEdit = false): self
    {
        return new self(
            $article->id()->value(),
            $article->structureId()->value(),
            $article->authorId()->value(),
            $article->title()->value(),
            $article->content()->value(),
            $article->level()->value,
            $article->status()->value,
            $article->updatedAt(),
            $transitions,
            $article->themes()->values(),
            $canEdit,
        );
    }
}
