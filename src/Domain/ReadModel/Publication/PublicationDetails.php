<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Publication;

use App\Domain\Entity\Publication;

final readonly class PublicationDetails
{
    /**
     * @param list<string> $tags
     */
    public function __construct(
        public string $id,
        public string $structureId,
        public string $language,
        public string $title,
        public string $slug,
        public ?string $metaTitle,
        public ?string $metaDescription,
        public string $body,
        public string $status,
        public ?\DateTimeImmutable $publishedAt,
        public string $authorId,
        public string $authorName,
        public ?BlogCategoryView $category,
        public array $tags,
        public ?\DateTimeImmutable $updatedAt = null,
    ) {}

    public static function of(Publication $publication, string $authorName, ?BlogCategoryView $category): self
    {
        return new self(
            $publication->id()->value(),
            $publication->structureId()->value(),
            $publication->language()->value(),
            $publication->title()->value(),
            $publication->slug()->value(),
            $publication->metaTitle()?->value(),
            $publication->metaDescription()?->value(),
            $publication->body()->value(),
            $publication->status()->value,
            $publication->publishedAt(),
            $publication->authorId()->value(),
            $authorName,
            $category,
            $publication->tags()->values(),
            $publication->updatedAt(),
        );
    }
}
