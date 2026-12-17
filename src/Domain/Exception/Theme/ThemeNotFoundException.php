<?php

declare(strict_types=1);

namespace App\Domain\Exception\Theme;

use App\Domain\Exception\NotFoundException;

final class ThemeNotFoundException extends NotFoundException
{
    public static function withCode(string $code): self
    {
        return new self(\sprintf('Theme "%s" not found.', $code));
    }
}
