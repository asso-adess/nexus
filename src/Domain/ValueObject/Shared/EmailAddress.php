<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Shared;

use App\Domain\Exception\InvalidValueException;

/**
 * An email address, stored lower-cased so that uniqueness is case-insensitive.
 */
final readonly class EmailAddress implements \Stringable
{
    private string $value;

    /**
     * @throws InvalidValueException
     */
    public function __construct(string $value)
    {
        $value = mb_strtolower(trim($value));
        if (\strlen($value) > 254 || false === filter_var($value, \FILTER_VALIDATE_EMAIL)) {
            throw new InvalidValueException('The email address is not valid.');
        }
        $this->value = $value;
    }

    public function value(): string
    {
        return $this->value;
    }

    public function domain(): string
    {
        return substr($this->value, (int) strrpos($this->value, '@') + 1);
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
