<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Shared;

use App\Domain\Exception\InvalidValueException;

/**
 * An ISO 639-1 language code ("fr", "en"...), lower-cased.
 */
final readonly class LanguageCode implements \Stringable
{
    private string $value;

    /**
     * @throws InvalidValueException
     */
    public function __construct(string $value)
    {
        $value = strtolower(trim($value));
        if (1 !== preg_match('/^[a-z]{2}$/', $value)) {
            throw new InvalidValueException('A language code must be two letters (ISO 639-1).');
        }
        $this->value = $value;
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
