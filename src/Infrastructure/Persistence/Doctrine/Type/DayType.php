<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Shared\Day;

/**
 * @extends AbstractStringValueType<Day>
 */
final class DayType extends AbstractStringValueType
{
    protected function fromString(string $value): Day
    {
        return new Day($value);
    }

    protected function valueClass(): string
    {
        return Day::class;
    }
}
