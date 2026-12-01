<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Contribution;

use App\Domain\ValueObject\IdentifierInterface;
use App\Domain\ValueObject\IdentifierTrait;

final readonly class ContributionId implements IdentifierInterface
{
    use IdentifierTrait;
}
