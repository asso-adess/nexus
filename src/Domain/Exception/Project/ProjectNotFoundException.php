<?php

declare(strict_types=1);

namespace App\Domain\Exception\Project;

use App\Domain\Exception\NotFoundException;

final class ProjectNotFoundException extends NotFoundException
{
    public static function withId(string $id): self
    {
        return new self(\sprintf('Project "%s" not found.', $id));
    }
}
