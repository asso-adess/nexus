<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Activity;

enum ActivitySource: string
{
    /** Recorded automatically when a coordinator validated a contribution. */
    case ValidatedContribution = 'validated_contribution';
    /** Written by the member themselves: not counted in the validated hours. */
    case Personal = 'personal';
}
