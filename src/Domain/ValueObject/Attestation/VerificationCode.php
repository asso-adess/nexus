<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Attestation;

use App\Domain\Exception\InvalidValueException;

/**
 * The public code printed on an attestation: three groups of four characters among
 * upper-case letters and digits without the ambiguous ones (0, 1, I, O), e.g. "K7QX-2MPA-9TRZ".
 */
final readonly class VerificationCode implements \Stringable
{
    public const string ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    private string $value;

    /**
     * @throws InvalidValueException
     */
    public function __construct(string $value)
    {
        $value = strtoupper(trim($value));
        if (1 !== preg_match('/^[A-HJ-NP-Z2-9]{4}-[A-HJ-NP-Z2-9]{4}-[A-HJ-NP-Z2-9]{4}$/', $value)) {
            throw new InvalidValueException('A verification code is made of three groups of four characters.');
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
