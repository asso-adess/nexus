<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Account;

use App\Domain\Exception\InvalidValueException;

/**
 * The shared secret of a time-based one-time password (RFC 6238), in base32. It never leaves
 * the platform once the second factor is activated.
 */
final readonly class TotpSecret implements \Stringable
{
    /**
     * @throws InvalidValueException
     */
    public function __construct(
        private string $value,
    ) {
        if (1 !== preg_match('/^[A-Z2-7]{16,64}$/', $value)) {
            throw new InvalidValueException('A one-time password secret is 16 to 64 base32 characters.');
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
