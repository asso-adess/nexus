<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Ai;

use App\Domain\Exception\InvalidValueException;

/**
 * A quantity of AI usage units (tokens when the provider reports them).
 */
final readonly class UsageUnits
{
    public const int MAX = 100_000_000;

    /**
     * @throws InvalidValueException
     */
    public function __construct(
        private int $value,
    ) {
        if ($value < 0 || $value > self::MAX) {
            throw new InvalidValueException(\sprintf('Usage units range from 0 to %d.', self::MAX));
        }
    }

    public function value(): int
    {
        return $this->value;
    }
}
