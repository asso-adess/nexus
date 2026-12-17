<?php

declare(strict_types=1);

namespace App\Domain\Exception\Exercise;

use App\Domain\Exception\NotFoundException;

final class InjectNotFoundException extends NotFoundException
{
    public static function withId(string $id): self
    {
        return new self(\sprintf('Inject "%s" not found.', $id));
    }
}
