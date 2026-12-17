<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Preference\QuietHours;

/**
 * @extends AbstractStringValueType<QuietHours>
 */
final class QuietHoursType extends AbstractStringValueType
{
    protected function fromString(string $value): QuietHours
    {
        return QuietHours::fromString($value);
    }

    protected function valueClass(): string
    {
        return QuietHours::class;
    }
}
