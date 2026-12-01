<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Mission;

enum ParticipationStatus: string
{
    /** The member applied, a coordinator has not assigned them yet. */
    case Applied = 'applied';
    /** A coordinator assigned the member to the mission. */
    case Assigned = 'assigned';
}
