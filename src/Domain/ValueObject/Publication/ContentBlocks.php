<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Publication;

use App\Domain\Exception\InvalidValueException;
use App\Domain\ValueObject\Media\MediaId;

/**
 * The content of an article: 1 to 100 blocks, in reading order.
 *
 * @implements \IteratorAggregate<int, ContentBlock>
 */
final readonly class ContentBlocks implements \IteratorAggregate, \Countable, \Stringable
{
    public const int MAX = 100;

    /** @var list<ContentBlock> */
    private array $blocks;

    /**
     * @param list<ContentBlock> $blocks
     *
     * @throws InvalidValueException
     */
    public function __construct(array $blocks)
    {
        if ([] === $blocks || \count($blocks) > self::MAX) {
            throw new InvalidValueException(\sprintf('An article contains between 1 and %d blocks.', self::MAX));
        }
        $this->blocks = $blocks;
    }

    /**
     * Paragraphs separated by blank lines.
     *
     * @throws InvalidValueException
     */
    public static function fromPlainText(string $text): self
    {
        $paragraphs = preg_split('/\R\s*\R/u', trim($text)) ?: [];

        return new self(array_map(ContentBlock::paragraph(...), array_values(array_filter(array_map(trim(...), $paragraphs), static fn (string $paragraph): bool => '' !== $paragraph))));
    }

    /**
     * @param list<array<string, mixed>> $blocks
     *
     * @throws InvalidValueException
     */
    public static function fromArray(array $blocks): self
    {
        return new self(array_map(ContentBlock::fromArray(...), $blocks));
    }

    /**
     * @throws InvalidValueException
     */
    public static function fromString(string $json): self
    {
        $blocks = json_decode($json, true);
        if (!\is_array($blocks) || !array_is_list($blocks)) {
            throw new InvalidValueException('Malformed content.');
        }

        $arrays = [];
        foreach ($blocks as $block) {
            $fields = [];
            foreach (\is_array($block) ? $block : [] as $key => $value) {
                $fields[(string) $key] = $value;
            }
            $arrays[] = $fields;
        }

        return self::fromArray($arrays);
    }

    /**
     * The text of the article, for excerpts, search engines and feeds.
     */
    public function plainText(): string
    {
        return implode("\n\n", array_filter(array_map(static fn (ContentBlock $block): ?string => $block->text ?? $block->caption, $this->blocks)));
    }

    /**
     * Media of the library the content shows.
     *
     * @return list<MediaId>
     */
    public function mediaIds(): array
    {
        return array_values(array_filter(array_map(static fn (ContentBlock $block): ?MediaId => $block->mediaId, $this->blocks)));
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function toArray(): array
    {
        return array_map(static fn (ContentBlock $block): array => $block->toArray(), $this->blocks);
    }

    /**
     * @return \ArrayIterator<int, ContentBlock>
     */
    public function getIterator(): \ArrayIterator
    {
        return new \ArrayIterator($this->blocks);
    }

    public function count(): int
    {
        return \count($this->blocks);
    }

    public function __toString(): string
    {
        return json_encode($this->toArray(), \JSON_UNESCAPED_UNICODE | \JSON_UNESCAPED_SLASHES | \JSON_THROW_ON_ERROR);
    }
}
