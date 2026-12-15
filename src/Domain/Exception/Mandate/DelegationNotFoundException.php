<?php

declare(strict_types=1);

namespace App\Domain\Exception\Mandate;

use App\Domain\Exception\NotFoundException;

final class DelegationNotFoundException extends NotFoundException
{
    public static function withId(string $id): self
    {
        return new self(\sprintf('Delegation "%s" not found.', $id));
    }
}
