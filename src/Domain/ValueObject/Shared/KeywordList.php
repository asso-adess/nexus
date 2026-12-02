<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Shared;

use App\Domain\Exception\InvalidValueException;

/**
 * Lower-case keywords (letters of any language, digits, hyphens), without duplicates.
 */
final readonly class KeywordList implements \Countable, \Stringable
{
    public const int MAX = 30;

    /** @var list<string> */
    private array $keywords;

    /**
     * @param list<string> $values
     *
     * @throws InvalidValueException
     */
    public function __construct(array $values)
    {
        $keywords = [];
        foreach ($values as $value) {
            $keyword = mb_strtolower(trim($value));
            if ('' === $keyword) {
                continue;
            }
            if (1 !== preg_match('/^[\p{L}\p{N}][\p{L}\p{N}-]{1,39}$/u', $keyword)) {
                throw new InvalidValueException('A keyword is a single word of 2 to 40 letters, digits or hyphens.');
            }
            $keywords[$keyword] = $keyword;
        }
        if (\count($keywords) > self::MAX) {
            throw new InvalidValueException(\sprintf('At most %d keywords.', self::MAX));
        }
        $this->keywords = array_values($keywords);
    }

    /**
     * Keywords separated by commas or spaces.
     *
     * @throws InvalidValueException
     */
    public static function fromString(string $value): self
    {
        return new self(preg_split('/[\s,;]+/u', $value, -1, \PREG_SPLIT_NO_EMPTY) ?: []);
    }

    /**
     * @return list<string>
     */
    public function values(): array
    {
        return $this->keywords;
    }

    /**
     * Keywords found as whole words in the text (case insensitive).
     *
     * @return list<string>
     */
    public function foundIn(string $text): array
    {
        $words = preg_split('/[^\p{L}\p{N}-]+/u', mb_strtolower($text), -1, \PREG_SPLIT_NO_EMPTY) ?: [];

        return array_values(array_intersect($this->keywords, $words));
    }

    public function count(): int
    {
        return \count($this->keywords);
    }

    public function __toString(): string
    {
        return implode(',', $this->keywords);
    }
}
