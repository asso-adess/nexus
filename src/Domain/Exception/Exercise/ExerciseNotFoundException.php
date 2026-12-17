<?php

declare(strict_types=1);

namespace App\Domain\Exception\Exercise;

use App\Domain\Exception\NotFoundException;

final class ExerciseNotFoundException extends NotFoundException
{
    public static function withId(string $id): self
    {
        return new self(\sprintf('Exercise "%s" not found.', $id));
    }
}
