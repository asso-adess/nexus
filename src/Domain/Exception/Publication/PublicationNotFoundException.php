<?php

declare(strict_types=1);

namespace App\Domain\Exception\Publication;

use App\Domain\Exception\NotFoundException;

final class PublicationNotFoundException extends NotFoundException
{
    public static function withId(string $id): self
    {
        return new self(\sprintf('Publication "%s" not found.', $id));
    }

    public static function withSlug(string $slug): self
    {
        return new self(\sprintf('No published article "%s" on this site.', $slug));
    }
}
