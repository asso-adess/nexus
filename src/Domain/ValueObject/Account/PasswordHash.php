<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Account;

use App\Domain\Exception\InvalidValueException;

/**
 * The hash of a password, produced by the PasswordHasherInterface port.
 */
final readonly class PasswordHash implements \Stringable
{
    /**
     * @throws InvalidValueException
     */
    public function __construct(
        private string $value,
    ) {
        if ('' === $value) {
            throw new InvalidValueException('A password hash cannot be empty.');
        }
    }

    public function value(): string
    {
        return $this->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
