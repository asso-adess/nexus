<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Study;

use App\Domain\ValueObject\IdentifierInterface;
use App\Domain\ValueObject\IdentifierTrait;

final readonly class StudyContributorId implements IdentifierInterface
{
    use IdentifierTrait;
}
