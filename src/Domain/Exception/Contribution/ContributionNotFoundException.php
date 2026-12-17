<?php

declare(strict_types=1);

namespace App\Domain\Exception\Contribution;

use App\Domain\Exception\NotFoundException;

final class ContributionNotFoundException extends NotFoundException
{
    public static function withId(string $id): self
    {
        return new self(\sprintf('Contribution "%s" not found.', $id));
    }
}
