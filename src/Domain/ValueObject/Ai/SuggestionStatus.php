<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Ai;

enum SuggestionStatus: string
{
    case Proposed = 'proposed';
    case Accepted = 'accepted';
    case Rejected = 'rejected';
}
