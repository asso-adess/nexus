<?php

declare(strict_types=1);

namespace App\Domain\Exception\Media;

use App\Domain\Exception\NotFoundException;

final class MediaNotFoundException extends NotFoundException
{
    public static function withId(string $id): self
    {
        return new self(\sprintf('Media "%s" not found in this library.', $id));
    }
}
