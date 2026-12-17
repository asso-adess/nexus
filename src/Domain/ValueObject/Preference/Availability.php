<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Preference;

enum Availability: string
{
    case Available = 'available';
    case Limited = 'limited';
    case Unavailable = 'unavailable';
}
