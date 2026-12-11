<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Activity;

use App\Domain\ValueObject\IdentifierInterface;
use App\Domain\ValueObject\IdentifierTrait;

final readonly class ActivityLogEntryId implements IdentifierInterface
{
    use IdentifierTrait;
}
