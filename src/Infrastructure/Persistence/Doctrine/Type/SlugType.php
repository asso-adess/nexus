<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Shared\Slug;

/**
 * @extends AbstractStringValueType<Slug>
 */
final class SlugType extends AbstractStringValueType
{
    protected function fromString(string $value): Slug
    {
        return new Slug($value);
    }

    protected function valueClass(): string
    {
        return Slug::class;
    }
}
