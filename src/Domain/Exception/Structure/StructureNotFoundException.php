<?php

declare(strict_types=1);

namespace App\Domain\Exception\Structure;

use App\Domain\Exception\NotFoundException;

final class StructureNotFoundException extends NotFoundException
{
    public static function withId(string $id): self
    {
        return new self(\sprintf('Structure "%s" not found.', $id));
    }

    public static function withCode(string $code): self
    {
        return new self(\sprintf('Structure "%s" not found.', $code));
    }
}
