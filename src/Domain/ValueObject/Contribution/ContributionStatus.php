<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Contribution;

enum ContributionStatus: string
{
    case Declared = 'declared';
    case Validated = 'validated';
    case Rejected = 'rejected';
}
