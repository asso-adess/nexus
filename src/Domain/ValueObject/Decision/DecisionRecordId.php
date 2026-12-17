<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Decision;

use App\Domain\ValueObject\IdentifierInterface;
use App\Domain\ValueObject\IdentifierTrait;

final readonly class DecisionRecordId implements IdentifierInterface
{
    use IdentifierTrait;
}
