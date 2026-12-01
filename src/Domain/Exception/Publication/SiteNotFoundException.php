<?php

declare(strict_types=1);

namespace App\Domain\Exception\Publication;

use App\Domain\Exception\NotFoundException;

final class SiteNotFoundException extends NotFoundException
{
    public static function create(string $code, string $language): self
    {
        return new self(\sprintf('No public site "%s" in language "%s".', $code, $language));
    }
}
