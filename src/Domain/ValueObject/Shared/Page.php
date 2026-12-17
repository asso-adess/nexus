<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Shared;

use App\Domain\Exception\InvalidValueException;

/**
 * A page of a list: its number (from 1) and how many items it shows.
 */
final readonly class Page
{
    /**
     * @throws InvalidValueException
     */
    public function __construct(
        public int $number = 1,
        public int $size = 10,
    ) {
        if ($number < 1 || $number > 10000) {
            throw new InvalidValueException('A page number is between 1 and 10000.');
        }
        if ($size < 1 || $size > 100) {
            throw new InvalidValueException('A page shows between 1 and 100 items.');
        }
    }

    public function offset(): int
    {
        return ($this->number - 1) * $this->size;
    }

    /**
     * Number of pages for this many items (at least one).
     */
    public function count(int $total): int
    {
        return max(1, (int) ceil($total / $this->size));
    }
}
