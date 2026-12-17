<?php

declare(strict_types=1);

namespace App\Domain\Exception\Mission;

use App\Domain\Exception\InvalidDataException;

final class InvalidAssignmentException extends InvalidDataException
{
    public static function notAMember(): self
    {
        return new self('Only a member of the structure can be assigned to its missions.');
    }

    public static function pastDueDate(): self
    {
        return new self('The due date of a mission cannot be in the past.');
    }
}
