<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Shared;

use App\Domain\Exception\InvalidValueException;

/**
 * A stable code of a master referential entry ("crisis-management", "first-aid"):
 * 2 to 60 lower-case letters, digits or dashes.
 */
final readonly class Slug implements \Stringable
{
    private string $value;

    /**
     * @throws InvalidValueException
     */
    public function __construct(string $value)
    {
        $value = strtolower(trim($value));
        if (1 !== preg_match('/^[a-z0-9][a-z0-9-]{1,59}$/', $value)) {
            throw new InvalidValueException('A code must contain 2 to 60 lower-case letters, digits or dashes.');
        }
        $this->value = $value;
    }

    /**
     * The slug of a free text (a title...): accents removed, lower-cased, words joined by dashes,
     * cut at 60 characters; "item" when nothing usable remains.
     */
    public static function fromText(string $text): self
    {
        $ascii = transliterator_transliterate('Any-Latin; Latin-ASCII; Lower()', $text);
        $slug = trim((string) preg_replace('/[^a-z0-9]+/', '-', false === $ascii ? strtolower($text) : $ascii), '-');
        $slug = rtrim(substr($slug, 0, 60), '-');

        try {
            return new self(\strlen($slug) >= 2 ? $slug : 'item');
        } catch (InvalidValueException $exception) {
            throw new \LogicException('A normalised slug is always valid.', 0, $exception);
        }
    }

    /**
     * The same slug with a numeric suffix ("title-2"), kept within 60 characters.
     */
    public function withSuffix(int $number): self
    {
        $suffix = '-'.$number;

        try {
            return new self(rtrim(substr($this->value, 0, 60 - \strlen($suffix)), '-').$suffix);
        } catch (InvalidValueException $exception) {
            throw new \LogicException('A suffixed slug is always valid.', 0, $exception);
        }
    }

    public function value(): string
    {
        return $this->value;
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
