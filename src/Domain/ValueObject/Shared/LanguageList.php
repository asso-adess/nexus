<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Shared;

use App\Domain\Exception\InvalidValueException;

/**
 * The languages offered by a structure, in order of preference: never empty,
 * without duplicates, the first one being the default language.
 *
 * @implements \IteratorAggregate<int, LanguageCode>
 */
final readonly class LanguageList implements \IteratorAggregate, \Countable, \Stringable
{
    /** @var non-empty-list<LanguageCode> */
    private array $languages;

    /**
     * @param list<string> $codes
     *
     * @throws InvalidValueException
     */
    public function __construct(array $codes)
    {
        $languages = [];
        foreach ($codes as $code) {
            $language = new LanguageCode($code);
            $languages[$language->value()] = $language;
        }
        if ([] === $languages) {
            throw new InvalidValueException('At least one language is required.');
        }
        $this->languages = array_values($languages);
    }

    /**
     * @throws InvalidValueException
     */
    public static function fromString(string $value): self
    {
        return new self(array_values(array_filter(explode(',', $value), static fn (string $code): bool => '' !== trim($code))));
    }

    public function default(): LanguageCode
    {
        return $this->languages[0];
    }

    public function contains(LanguageCode $language): bool
    {
        foreach ($this->languages as $candidate) {
            if ($candidate->equals($language)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return non-empty-list<string>
     */
    public function codes(): array
    {
        return array_map(static fn (LanguageCode $language): string => $language->value(), $this->languages);
    }

    /**
     * @return \ArrayIterator<int, LanguageCode>
     */
    public function getIterator(): \ArrayIterator
    {
        return new \ArrayIterator($this->languages);
    }

    public function count(): int
    {
        return \count($this->languages);
    }

    public function __toString(): string
    {
        return implode(',', $this->codes());
    }
}
