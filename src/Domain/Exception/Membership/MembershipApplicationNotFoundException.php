<?php

declare(strict_types=1);

namespace App\Domain\Exception\Membership;

use App\Domain\Exception\NotFoundException;

final class MembershipApplicationNotFoundException extends NotFoundException
{
    public static function withId(string $id): self
    {
        return new self(\sprintf('Membership application "%s" not found.', $id));
    }
}
