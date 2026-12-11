<?php

declare(strict_types=1);

namespace App\Domain\Exception\Exercise;

use App\Domain\Exception\NotFoundException;

final class LessonNotFoundException extends NotFoundException
{
    public static function withId(string $id): self
    {
        return new self(\sprintf('Lesson "%s" not found.', $id));
    }
}
