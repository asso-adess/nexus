<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Theme\ThemeId;

/**
 * @extends AbstractIdentifierType<ThemeId>
 */
final class ThemeIdType extends AbstractIdentifierType
{
    protected function create(string $value): ThemeId
    {
        return ThemeId::make($value);
    }
}
