<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Membership;

enum ApplicationStatus: string
{
    case Pending = 'pending';
    case Accepted = 'accepted';
    case Rejected = 'rejected';
}
