<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Shared\LocalizedLabels;

/**
 * @extends AbstractStringValueType<LocalizedLabels>
 */
final class LocalizedLabelsType extends AbstractStringValueType
{
    protected function fromString(string $value): LocalizedLabels
    {
        return LocalizedLabels::fromString($value);
    }

    protected function valueClass(): string
    {
        return LocalizedLabels::class;
    }
}
