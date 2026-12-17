<?php

declare(strict_types=1);

namespace App\Domain\Exception\Study;

use App\Domain\Exception\NotFoundException;

final class StudyNotFoundException extends NotFoundException
{
    public static function withId(string $id): self
    {
        return new self(\sprintf('Study "%s" not found.', $id));
    }
}
