<?php

declare(strict_types=1);

namespace App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Publication;

use App\Domain\ReadModel\Publication\ManagedPublication;
use App\Infrastructure\Presentation\ApiPlatform\V1\Resource\Media\MediaOutput;
use App\Domain\ReadModel\Publication\PublicationDetails;

final readonly class PublicationOutput
{
    /**
     * @param list<string>      $tags
     * @param list<string>|null $transitions workflow transitions the reader may apply (management views only)
     * @param list<BlockOutput>  $blocks
     */
    public function __construct(
        public string $id,
        public string $language,
        public string $title,
        public string $slug,
        public ?string $metaTitle,
        public ?string $metaDescription,
        public string $body,
        public string $status,
        public ?string $publishedAt,
        public string $authorId,
        public string $authorName,
        public ?BlogCategoryOutput $category,
        public array $tags,
        public ?string $updatedAt = null,
        public ?array $transitions = null,
        public array $blocks = [],
        public string $excerpt = '',
        public ?MediaOutput $cover = null,
    ) {}

    /**
     * With the workflow transitions the reader may apply.
     */
    public static function fromManaged(ManagedPublication $managed): self
    {
        $output = self::fromReadModel($managed->publication);

        return new self($output->id, $output->language, $output->title, $output->slug, $output->metaTitle, $output->metaDescription, $output->body, $output->status, $output->publishedAt, $output->authorId, $output->authorName, $output->category, $output->tags, $output->updatedAt, $managed->transitions, $output->blocks, $output->excerpt, $output->cover);
    }

    public static function fromReadModel(PublicationDetails $publication): self
    {
        return new self(
            $publication->id, $publication->language, $publication->title, $publication->slug, $publication->metaTitle, $publication->metaDescription, $publication->body, $publication->status, $publication->publishedAt?->format(\DATE_ATOM),
            $publication->authorId,
            $publication->authorName,
            null === $publication->category ? null : BlogCategoryOutput::fromReadModel($publication->category),
            $publication->tags,
            $publication->updatedAt?->format(\DATE_ATOM),
            null,
            array_map(BlockOutput::fromReadModel(...), $publication->blocks),
            $publication->excerpt,
            null === $publication->cover ? null : MediaOutput::fromReadModel($publication->cover),
        );
    }
}
