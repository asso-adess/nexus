<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Publication;

use App\Domain\Exception\InvalidValueException;
use App\Domain\ValueObject\Media\MediaId;

/**
 * A block of an article's content: a paragraph, a heading (level 2 or 3), an image of the media
 * library with its caption, a quote with its author, or a YouTube / Vimeo video.
 */
final readonly class ContentBlock
{
    public const int MAX_TEXT = 10000;

    private const string VIDEO = '#^https://(?:www\.)?(?:youtube\.com/watch\?v=|youtu\.be/|vimeo\.com/)([A-Za-z0-9_-]{6,20})(?:[?&].*)?$#';

    private function __construct(
        public BlockType $type,
        public ?string $text = null,
        public ?int $level = null,
        public ?MediaId $mediaId = null,
        public ?string $caption = null,
        public ?string $url = null,
        public ?string $author = null,
    ) {}

    /**
     * @throws InvalidValueException
     */
    public static function paragraph(string $text): self
    {
        return new self(BlockType::Paragraph, self::text($text, self::MAX_TEXT));
    }

    /**
     * @throws InvalidValueException
     */
    public static function heading(string $text, int $level = 2): self
    {
        if (!\in_array($level, [2, 3], true)) {
            throw new InvalidValueException('A heading is of level 2 or 3.');
        }

        return new self(BlockType::Heading, self::text($text, 160), $level);
    }

    /**
     * @throws InvalidValueException
     */
    public static function image(MediaId $mediaId, ?string $caption = null): self
    {
        return new self(BlockType::Image, mediaId: $mediaId, caption: self::optional($caption, 300));
    }

    /**
     * @throws InvalidValueException
     */
    public static function quote(string $text, ?string $author = null): self
    {
        return new self(BlockType::Quote, self::text($text, 1000), author: self::optional($author, 120));
    }

    /**
     * @throws InvalidValueException when the address is not a YouTube or Vimeo video
     */
    public static function video(string $url, ?string $caption = null): self
    {
        $url = trim($url);
        if (1 !== preg_match(self::VIDEO, $url)) {
            throw new InvalidValueException('A video must be a YouTube or Vimeo address.');
        }

        return new self(BlockType::Video, url: $url, caption: self::optional($caption, 300));
    }

    /**
     * A block from its array form ({"type": "paragraph", "text": "..."}).
     *
     * @param array<string, mixed> $block
     *
     * @throws InvalidValueException
     */
    public static function fromArray(array $block): self
    {
        $string = static fn (string $key): ?string => isset($block[$key]) && \is_scalar($block[$key]) ? (string) $block[$key] : null;

        return match (BlockType::tryFrom($string('type') ?? '')) {
            BlockType::Paragraph => self::paragraph($string('text') ?? ''),
            BlockType::Heading => self::heading($string('text') ?? '', (int) ($string('level') ?? 2)),
            BlockType::Image => self::image(MediaId::make($string('mediaId') ?? ''), $string('caption')),
            BlockType::Quote => self::quote($string('text') ?? '', $string('author')),
            BlockType::Video => self::video($string('url') ?? '', $string('caption')),
            null => throw new InvalidValueException('Unknown content block type.'),
        };
    }

    /**
     * @return array{type: string, text?: string, level?: int, mediaId?: string, caption?: string, url?: string, author?: string}
     */
    public function toArray(): array
    {
        return array_filter([
            'type' => $this->type->value,
            'text' => $this->text,
            'level' => $this->level,
            'mediaId' => $this->mediaId?->value(),
            'caption' => $this->caption,
            'url' => $this->url,
            'author' => $this->author,
        ], static fn (mixed $value): bool => null !== $value);
    }

    /**
     * The address of the video player to embed (videos only).
     */
    public function embedUrl(): ?string
    {
        if (null === $this->url || 1 !== preg_match(self::VIDEO, $this->url, $matches)) {
            return null;
        }

        return str_contains($this->url, 'vimeo.com') ? 'https://player.vimeo.com/video/'.$matches[1] : 'https://www.youtube-nocookie.com/embed/'.$matches[1];
    }

    /**
     * @throws InvalidValueException
     */
    private static function text(string $text, int $max): string
    {
        $text = trim($text);
        if ('' === $text || mb_strlen($text) > $max) {
            throw new InvalidValueException(\sprintf('A block text must contain between 1 and %d characters.', $max));
        }

        return $text;
    }

    /**
     * @throws InvalidValueException
     */
    private static function optional(?string $text, int $max): ?string
    {
        return null === $text || '' === trim($text) ? null : self::text($text, $max);
    }
}
