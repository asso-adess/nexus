<?php

declare(strict_types=1);

namespace App\Domain\Exception\Mission;

use App\Domain\Exception\NotFoundException;

final class MissionNotFoundException extends NotFoundException
{
    public static function withId(string $id): self
    {
        return new self(\sprintf('Mission "%s" not found.', $id));
    }
}
