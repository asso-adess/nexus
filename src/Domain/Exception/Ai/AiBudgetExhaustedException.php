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
}
