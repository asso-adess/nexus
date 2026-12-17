<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Exercise;

use App\Domain\Exception\InvalidValueException;

/**
 * When an inject is played, in minutes after the start of the exercise ("T+15").
 */
final readonly class InjectOffset
{
    public const int MAX_MINUTES = 10080;

    /**
     * @throws InvalidValueException
     */
    public function __construct(
        private int $minutes,
    ) {
        if ($minutes < 0 || $minutes > self::MAX_MINUTES) {
            throw new InvalidValueException(\sprintf('An inject is played between T+0 and T+%d minutes.', self::MAX_MINUTES));
        }
    }

    public function minutes(): int
    {
        return $this->minutes;
    }

    public function label(): string
    {
        return \sprintf('T+%02d:%02d', intdiv($this->minutes, 60), $this->minutes % 60);
    }
}
