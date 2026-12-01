<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Publication;

use App\Domain\Exception\InvalidValueException;

/**
 * What a reader looks for in the articles: 1 to 8 words of at least 2 letters, every one of
 * which must appear in the title, the excerpt or the content (accents and case ignored).
 */
final readonly class SearchQuery
{
    public const int MAX_WORDS = 8;

    /** @var list<string> */
    private array $words;

    /**
     * @throws InvalidValueException
     */
    public function __construct(private string $text)
    {
        if (mb_strlen($text) > 100) {
            throw new InvalidValueException('A search contains at most 100 characters.');
        }
        $words = array_values(array_unique(array_filter(explode(' ', self::normalize($text)), static fn (string $word): bool => \strlen($word) >= 2)));
        if ([] === $words || \count($words) > self::MAX_WORDS) {
            throw new InvalidValueException(\sprintf('A search contains 1 to %d words of at least 2 letters.', self::MAX_WORDS));
        }
        $this->words = $words;
    }

    /**
     * A text as it is searched: lower-case ASCII words separated by single spaces.
     */
    public static function normalize(string $text): string
    {
        $ascii = transliterator_transliterate('Any-Latin; Latin-ASCII; Lower()', $text);

        return trim((string) preg_replace('/[^a-z0-9]+/', ' ', false === $ascii ? strtolower($text) : $ascii));
    }

    /**
     * @return list<string>
     */
    public function words(): array
    {
        return $this->words;
    }

    public function text(): string
    {
        return trim($this->text);
    }
}
