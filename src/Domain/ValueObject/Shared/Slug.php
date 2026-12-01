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
