<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Shared\Label;

/**
 * @extends AbstractStringValueType<Label>
 */
final class LabelType extends AbstractStringValueType
{
    protected function fromString(string $value): Label
    {
        return new Label($value);
    }

    protected function valueClass(): string
    {
        return Label::class;
    }
}
