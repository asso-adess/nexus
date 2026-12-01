<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Account;

use App\Domain\Exception\InvalidValueException;

/**
 * A password chosen by a member, before hashing: 12 to 4096 characters. Never
 * stored, never logged, never put in an exception message.
 */
final readonly class PlainPassword
{
    public const int MIN_LENGTH = 12;

    private string $value;

    /**
     * @throws InvalidValueException
     */
    public function __construct(#[\SensitiveParameter] string $value)
    {
        $length = mb_strlen($value);
        if ($length < self::MIN_LENGTH || $length > 4096) {
            throw new InvalidValueException(\sprintf('A password must contain at least %d characters.', self::MIN_LENGTH));
        }
        $this->value = $value;
    }

    public function value(): string
    {
        return $this->value;
    }
}
