<?php

declare(strict_types=1);

namespace App\Domain\ReadModel\Publication;

use App\Domain\ReadModel\Media\MediaView;
use App\Domain\ValueObject\Publication\ContentBlock;

/**
 * A block of an article's content, ready to be shown (images resolved, videos embeddable).
 */
final readonly class BlockView
{
    public function __construct(
        public string $type,
        public ?string $text,
        public ?int $level,
        public ?string $caption,
        public ?string $author,
        public ?string $url,
        public ?string $embedUrl,
        public ?string $mediaId,
        public ?MediaView $image,
    ) {}

    /**
     * @param array<string, MediaView> $media by identifier
     */
    public static function of(ContentBlock $block, array $media): self
    {
        $mediaId = $block->mediaId?->value();

        return new self($block->type->value, $block->text, $block->level, $block->caption, $block->author, $block->url, $block->embedUrl(), $mediaId, null === $mediaId ? null : $media[$mediaId] ?? null);
    }
}
