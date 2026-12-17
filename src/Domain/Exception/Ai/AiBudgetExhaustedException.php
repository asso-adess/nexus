<?php

declare(strict_types=1);

namespace App\Domain\Exception\Ai;

use App\Domain\Exception\InvalidDataException;

final class AiBudgetExhaustedException extends InvalidDataException
{
    public static function create(): self
    {
        return new self('The AI budget of this structure is spent for this month (or none was granted).');
    }

    /**
     * The text to send and a minimal answer would cost more than what is left: refused before sending.
     */
    public static function insufficientFor(int $estimatedUnits, int $remaining): self
    {
        return new self(\sprintf('The AI budget left this month (%d units) does not cover this request (about %d units for the text sent): nothing was sent.', $remaining, $estimatedUnits));
    }
}
