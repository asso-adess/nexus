<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Project;

use App\Domain\ValueObject\IdentifierInterface;
use App\Domain\ValueObject\IdentifierTrait;

final readonly class ProjectId implements IdentifierInterface
{
    use IdentifierTrait;
}
