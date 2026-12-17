<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Preference;

use App\Domain\Exception\InvalidValueException;

/**
 * Hours of the day (UTC) during which a member does not want to be solicited, from $from
 * included to $until excluded; the range may span midnight ("22-07").
 */
final readonly class QuietHours implements \Stringable
{
    /**
     * @throws InvalidValueException
     */
    public function __construct(
        public int $from,
        public int $until,
    ) {
        if ($from < 0 || $from > 23 || $until < 0 || $until > 23 || $from === $until) {
            throw new InvalidValueException('Quiet hours are two different hours between 0 and 23.');
        }
    }

    /**
     * @throws InvalidValueException
     */
    public static function fromString(string $value): self
    {
        if (1 !== preg_match('/^(\d{1,2})-(\d{1,2})$/', $value, $match)) {
            throw new InvalidValueException('Quiet hours are written "from-until", e.g. "22-7".');
        }

        return new self((int) $match[1], (int) $match[2]);
    }

    public function contains(int $hour): bool
    {
        return $this->from < $this->until
            ? $hour >= $this->from && $hour < $this->until
            : $hour >= $this->from || $hour < $this->until;
    }

    public function __toString(): string
    {
        return $this->from.'-'.$this->until;
    }
}
