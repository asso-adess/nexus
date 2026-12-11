<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Publication;

use App\Domain\Entity\Publication;
use App\Domain\ReadModel\Media\MediaView;
use App\Domain\ValueObject\Publication\ContentBlock;

final readonly class PublicationDetails
{
    /**
     * @param string          $body   the plain text of the content
     * @param list<string>    $tags
     * @param list<BlockView> $blocks the content, block by block
     * @param string          $excerpt introduction given, or start of the text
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
        public array $blocks = [],
        public string $excerpt = '',
        public ?MediaView $cover = null,
    ) {}

    /**
     * @param array<string, MediaView> $media media of the article by identifier
     */
    public static function of(Publication $publication, string $authorName, ?BlogCategoryView $category, array $media = []): self
    {
        $text = $publication->content()->plainText();
        $coverId = $publication->coverId()?->value();

        return new self(
            $publication->id()->value(),
            $publication->structureId()->value(),
            $publication->language()->value(),
            $publication->title()->value(),
            $publication->slug()->value(),
            $publication->metaTitle()?->value(),
            $publication->metaDescription()?->value(),
            $text,
            $publication->status()->value,
            $publication->publishedAt(),
            $publication->authorId()->value(),
            $authorName,
            $category,
            $publication->tags()->values(),
            $publication->updatedAt(),
            array_map(static fn (ContentBlock $block): BlockView => BlockView::of($block, $media), iterator_to_array($publication->content(), false)),
            $publication->excerpt()?->value() ?? self::excerptOf($text),
            null === $coverId ? null : $media[$coverId] ?? null,
        );
    }

    /**
     * The start of a text, cut on a word, for lists and descriptions.
     */
    public static function excerptOf(string $text, int $length = 220): string
    {
        $text = trim((string) preg_replace('/\s+/u', ' ', $text));
        if (mb_strlen($text) <= $length) {
            return $text;
        }
        $cut = mb_substr($text, 0, $length);
        $space = mb_strrpos($cut, ' ');

        return rtrim(false === $space ? $cut : mb_substr($cut, 0, $space), ' ,;:.').'…';
    }
}
