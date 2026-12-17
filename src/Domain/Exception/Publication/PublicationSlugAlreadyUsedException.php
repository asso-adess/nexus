<?php

declare(strict_types=1);

namespace App\Domain\Exception\Publication;

use App\Domain\Exception\AlreadyExistException;

final class PublicationSlugAlreadyUsedException extends AlreadyExistException
{
    public static function create(string $slug): self
    {
        return new self(\sprintf('The address "%s" is already used by another publication of this site.', $slug));
    }
}
