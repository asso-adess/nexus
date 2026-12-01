<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Shared;

use App\Domain\Exception\InvalidValueException;

/**
 * An ISO 3166-1 alpha-2 country code ("FR", "BE"...), upper-cased.
 */
final readonly class CountryCode implements \Stringable
{
    private string $value;

    /**
     * @throws InvalidValueException
     */
    public function __construct(string $value)
    {
        $value = strtoupper(trim($value));
        if (1 !== preg_match('/^[A-Z]{2}$/', $value)) {
            throw new InvalidValueException('A country code must be two letters (ISO 3166-1 alpha-2).');
        }
        $this->value = $value;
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
