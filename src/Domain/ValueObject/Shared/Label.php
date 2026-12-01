<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Shared;

use App\Domain\Exception\InvalidValueException;

/**
 * A short business label (structure name, project title...): 1 to 200 characters.
 */
final readonly class Label implements \Stringable
{
    private string $value;

    /**
     * @throws InvalidValueException
     */
    public function __construct(string $value, int $maxLength = 200)
    {
        $value = trim((string) preg_replace('/\s+/u', ' ', $value));
        if ('' === $value || mb_strlen($value) > $maxLength) {
            throw new InvalidValueException(\sprintf('A label must contain between 1 and %d characters.', $maxLength));
        }
        $this->value = $value;
    }

    public function value(): string
    {
        return $this->value;
    }

    public function equals(self $other): bool
    {
        return mb_strtolower($this->value) === mb_strtolower($other->value);
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
