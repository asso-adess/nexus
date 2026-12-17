<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Mission;

use App\Domain\ValueObject\IdentifierInterface;
use App\Domain\ValueObject\IdentifierTrait;

final readonly class ParticipationId implements IdentifierInterface
{
    use IdentifierTrait;
}
