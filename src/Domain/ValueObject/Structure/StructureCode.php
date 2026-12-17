<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Structure;

use App\Domain\Exception\InvalidValueException;

/**
 * Short public code of a structure ("ADESS-INT", "ADESS-FR"), used in URLs and
 * documents: 2 to 20 upper-case letters, digits or dashes, starting with a letter.
 */
final readonly class StructureCode implements \Stringable
{
    private string $value;

    /**
     * @throws InvalidValueException
     */
    public function __construct(string $value)
    {
        $value = strtoupper(trim($value));
        if (1 !== preg_match('/^[A-Z][A-Z0-9-]{1,19}$/', $value)) {
            throw new InvalidValueException('A structure code must contain 2 to 20 letters, digits or dashes and start with a letter.');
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
