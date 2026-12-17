<?php

declare(strict_types=1);

namespace App\Domain\Exception\Membership;

use App\Domain\Exception\AlreadyExistException;

final class MembershipApplicationAlreadyExistsException extends AlreadyExistException
{
    public static function pending(): self
    {
        return new self('A membership application to this structure is already pending.');
    }

    public static function alreadyMember(): self
    {
        return new self('You are already a member of this structure.');
    }
}
