<?php

declare(strict_types=1);

namespace App\Domain\Exception\Contribution;

use App\Domain\Exception\InvalidDataException;

final class InvalidContributionException extends InvalidDataException
{
    public static function notAssigned(): self
    {
        return new self('Only a volunteer assigned to the mission can declare a contribution to it.');
    }

    public static function alreadyReviewed(): self
    {
        return new self('This contribution has already been reviewed.');
    }

    public static function ownContribution(): self
    {
        return new self('Nobody reviews their own contribution.');
    }
}
