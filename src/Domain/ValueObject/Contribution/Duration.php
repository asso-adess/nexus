<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Contribution;

use App\Domain\Exception\InvalidValueException;

/**
 * Time given to a mission, in minutes: between 1 minute and 24 hours per contribution.
 */
final readonly class Duration
{
    public const int MAX_MINUTES = 1440;

    /**
     * @throws InvalidValueException
     */
    public function __construct(
        private int $minutes,
    ) {
        if ($minutes < 1 || $minutes > self::MAX_MINUTES) {
            throw new InvalidValueException(\sprintf('A contribution lasts between 1 and %d minutes.', self::MAX_MINUTES));
        }
    }

    public function minutes(): int
    {
        return $this->minutes;
    }
}
